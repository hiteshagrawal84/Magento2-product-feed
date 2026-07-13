<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Generator;

use CreateswowTech\ProductFeed\Api\Data\FeedInterface;
use CreateswowTech\ProductFeed\Api\FeedGeneratorInterface;
use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\Config;
use CreateswowTech\ProductFeed\Model\Config\Source\Status;
use CreateswowTech\ProductFeed\Model\Filter\ProductFilter;
use CreateswowTech\ProductFeed\Model\Generator\Format\WriterPool;
use CreateswowTech\ProductFeed\Model\Mapping\AttributeMapper;
use CreateswowTech\ProductFeed\Model\Template\ChannelFieldRegistry;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\GroupedProduct\Model\Product\Type\Grouped;
use Magento\Bundle\Model\Product\Type as BundleType;
use Magento\Store\Model\App\Emulation;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Generates product feed files.
 */
class FeedGenerator implements FeedGeneratorInterface
{
    private const FEED_SUBDIR = 'createswowtech/productfeed';

    /**
     * @param FeedRepositoryInterface $feedRepository
     * @param ProductCollectionFactory $productCollectionFactory
     * @param ProductFilter $productFilter
     * @param AttributeMapper $attributeMapper
     * @param WriterPool $writerPool
     * @param ChannelFieldRegistry $channelFieldRegistry
     * @param Config $config
     * @param \Magento\Framework\Filesystem\DirectoryList $directoryList
     * @param ResourceConnection $resourceConnection
     * @param DateTime $dateTime
     * @param StoreManagerInterface $storeManager
     * @param Emulation $emulation
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly ProductCollectionFactory $productCollectionFactory,
        private readonly ProductFilter $productFilter,
        private readonly AttributeMapper $attributeMapper,
        private readonly WriterPool $writerPool,
        private readonly ChannelFieldRegistry $channelFieldRegistry,
        private readonly Config $config,
        private readonly \Magento\Framework\Filesystem\DirectoryList $directoryList,
        private readonly ResourceConnection $resourceConnection,
        private readonly DateTime $dateTime,
        private readonly StoreManagerInterface $storeManager,
        private readonly Emulation $emulation,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @inheritDoc
     */
    public function generate(FeedInterface $feed): FeedInterface
    {
        $feedId = (int)$feed->getFeedId();
        $storeId = (int)$feed->getStoreId();
        $batchSize = $this->config->getBatchSize($storeId);

        $feed->setStatus(Status::GENERATING);
        $feed->setLastError(null);
        $this->feedRepository->save($feed);

        $analytics = [
            'total_products' => 0,
            'approved' => 0,
            'rejected' => 0,
            'missing_gtin' => 0,
            'missing_image' => 0,
            'missing_price' => 0,
            'missing_brand' => 0,
        ];
        $errorCount = 0;

        $this->emulation->startEnvironmentEmulation($storeId, \Magento\Framework\App\Area::AREA_FRONTEND, true);

        try {
            $mappings = $this->resolveMappings($feed);
            $filters = $this->decodeJson($feed->getFilters());
            $headers = array_values(array_unique(array_column($mappings, 'channel_field')));

            $relativePath = self::FEED_SUBDIR . '/' . ltrim((string)$feed->getFilename(), '/');
            $absolutePath = $this->directoryList->getPath(DirectoryList::VAR_DIR) . '/' . $relativePath;

            $writer = $this->writerPool->get((string)$feed->getFormat());
            $store = $this->storeManager->getStore($storeId);
            $writer->open($absolutePath, $headers, [
                'title' => (string)$feed->getName(),
                'link' => $store->getBaseUrl(),
                'description' => sprintf('Feed: %s (%s)', $feed->getName(), $feed->getChannel()),
                'channel' => $feed->getChannel(),
                'generated_at' => $this->dateTime->gmtDate('c'),
            ]);

            $page = 1;
            do {
                $collection = $this->productCollectionFactory->create();
                $collection->setStoreId($storeId);
                $collection->addStoreFilter($storeId);
                $collection->addAttributeToSelect('*');
                $collection->addUrlRewrite();
                $collection->addMediaGalleryData();
                $this->productFilter->apply($collection, $filters);
                $collection->setPageSize($batchSize);
                $collection->setCurPage($page);
                $collection->load();

                $items = $collection->getItems();
                if (!$items) {
                    break;
                }

                foreach ($items as $product) {
                    /** @var Product $product */
                    try {
                        $rows = $this->expandProduct($product, (bool)$feed->getIncludeVariations());
                        foreach ($rows as $row) {
                            /** @var Product $rowProduct */
                            [$rowProduct, $contextExtras] = $row;
                            $context = array_merge([
                                'store_id' => $storeId,
                                'currency_code' => $feed->getCurrencyCode() ?: $store->getCurrentCurrencyCode(),
                                'exchange_rate' => $feed->getExchangeRate(),
                            ], $contextExtras);

                            $mapped = $this->attributeMapper->map($rowProduct, $mappings, $context);
                            $this->collectAnalytics($mapped, $analytics);

                            if ($this->isRejected($mapped, $mappings)) {
                                $analytics['rejected']++;
                                continue;
                            }

                            $writer->writeItem($mapped);
                            $analytics['approved']++;
                            $analytics['total_products']++;
                        }
                    } catch (\Throwable $e) {
                        $errorCount++;
                        $this->logFeedError($feedId, $e->getMessage(), [
                            'sku' => $product->getSku(),
                            'product_id' => $product->getId(),
                        ]);
                    }
                }

                $page++;
                $collection->clear();
            } while (count($items) >= $batchSize);

            $writer->close();

            $feed->setStatus(Status::ACTIVE);
            $feed->setProductCount($analytics['total_products']);
            $feed->setErrorCount($errorCount);
            $feed->setFilePath($relativePath);
            $feed->setLastGeneratedAt($this->dateTime->gmtDate());
            $feed->setLastError($errorCount > 0 ? __('Generated with %1 errors.', $errorCount)->render() : null);
            $this->feedRepository->save($feed);
            $this->saveAnalytics($feedId, $analytics);
            $this->logFeedInfo($feedId, (string)__('Feed generated successfully with %1 products.', $analytics['total_products']));
        } catch (\Throwable $e) {
            if (isset($writer)) {
                try {
                    $writer->close();
                } catch (\Throwable) {
                    // ignore close errors during failure handling
                }
            }

            $this->logger->error('Product feed generation failed: ' . $e->getMessage(), ['feed_id' => $feedId]);
            $this->logFeedError($feedId, $e->getMessage());

            $feed->setStatus(Status::ERROR);
            $feed->setLastError($e->getMessage());
            $feed->setErrorCount($errorCount + 1);
            $this->feedRepository->save($feed);

            throw new LocalizedException(__('Feed generation failed: %1', $e->getMessage()), $e);
        } finally {
            $this->emulation->stopEnvironmentEmulation();
        }

        return $feed;
    }

    /**
     * Expand configurable/grouped/bundle parents into child rows when enabled.
     *
     * @param Product $product
     * @param bool $includeVariations
     * @return array<int, array{0: Product, 1: array}>
     */
    private function expandProduct(Product $product, bool $includeVariations): array
    {
        $typeId = $product->getTypeId();

        if (!$includeVariations) {
            return [[$product, ['unique_id' => $product->getSku(), 'item_group_id' => $product->getSku()]]];
        }

        if ($typeId === Configurable::TYPE_CODE) {
            /** @var Configurable $typeInstance */
            $typeInstance = $product->getTypeInstance();
            $children = $typeInstance->getUsedProducts($product);
            $rows = [];
            foreach ($children as $child) {
                /** @var Product $child */
                $rows[] = [
                    $child,
                    [
                        'unique_id' => $child->getSku(),
                        'item_group_id' => $product->getSku(),
                        'parent_sku' => $product->getSku(),
                    ],
                ];
            }
            return $rows ?: [[$product, ['unique_id' => $product->getSku(), 'item_group_id' => $product->getSku()]]];
        }

        if ($typeId === Grouped::TYPE_CODE) {
            /** @var Grouped $typeInstance */
            $typeInstance = $product->getTypeInstance();
            $associated = $typeInstance->getAssociatedProducts($product);
            $rows = [];
            foreach ($associated as $child) {
                /** @var Product $child */
                $rows[] = [
                    $child,
                    [
                        'unique_id' => $child->getSku(),
                        'item_group_id' => $product->getSku(),
                        'parent_sku' => $product->getSku(),
                    ],
                ];
            }
            return $rows ?: [[$product, ['unique_id' => $product->getSku(), 'item_group_id' => $product->getSku()]]];
        }

        if ($typeId === BundleType::TYPE_CODE) {
            return [[$product, ['unique_id' => $product->getSku(), 'item_group_id' => $product->getSku()]]];
        }

        return [[$product, ['unique_id' => $product->getSku(), 'item_group_id' => $product->getSku()]]];
    }

    /**
     * @param FeedInterface $feed
     * @return array
     */
    private function resolveMappings(FeedInterface $feed): array
    {
        $mappings = $this->decodeJson($feed->getMappings());
        if ($mappings) {
            return $mappings;
        }

        return $this->channelFieldRegistry->getDefaultMappings((string)$feed->getChannel());
    }

    /**
     * @param string|null $json
     * @return array
     */
    private function decodeJson(?string $json): array
    {
        if ($json === null || trim($json) === '') {
            return [];
        }

        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array $mapped
     * @param array $analytics
     * @return void
     */
    private function collectAnalytics(array $mapped, array &$analytics): void
    {
        $gtin = $mapped['gtin'] ?? $mapped['gtin13'] ?? $mapped['external_product_id'] ?? null;
        $image = $mapped['image_link'] ?? $mapped['image'] ?? $mapped['main_image_url'] ?? null;
        $price = $mapped['price'] ?? $mapped['standard_price'] ?? $mapped['offers.price'] ?? null;
        $brand = $mapped['brand'] ?? $mapped['brand_name'] ?? null;

        if ($gtin === null || $gtin === '') {
            $analytics['missing_gtin']++;
        }
        if ($image === null || $image === '') {
            $analytics['missing_image']++;
        }
        if ($price === null || $price === '' || $price === 0 || $price === 0.0) {
            $analytics['missing_price']++;
        }
        if ($brand === null || $brand === '') {
            $analytics['missing_brand']++;
        }
    }

    /**
     * Reject items missing required mapped fields.
     *
     * @param array $mapped
     * @param array $mappings
     * @return bool
     */
    private function isRejected(array $mapped, array $mappings): bool
    {
        foreach ($mappings as $mapping) {
            if (empty($mapping['is_required'])) {
                continue;
            }
            $field = (string)($mapping['channel_field'] ?? '');
            if ($field === '') {
                continue;
            }
            if (!isset($mapped[$field]) || $mapped[$field] === null || $mapped[$field] === '') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param int $feedId
     * @param array $analytics
     * @return void
     */
    private function saveAnalytics(int $feedId, array $analytics): void
    {
        $connection = $this->resourceConnection->getConnection();
        $table = $this->resourceConnection->getTableName('createswowtech_productfeed_analytics');
        $connection->insert($table, [
            'feed_id' => $feedId,
            'total_products' => $analytics['total_products'],
            'approved' => $analytics['approved'],
            'rejected' => $analytics['rejected'],
            'missing_gtin' => $analytics['missing_gtin'],
            'missing_image' => $analytics['missing_image'],
            'missing_price' => $analytics['missing_price'],
            'missing_brand' => $analytics['missing_brand'],
            'generated_at' => $this->dateTime->gmtDate(),
        ]);
    }

    /**
     * @param int $feedId
     * @param string $message
     * @param array $context
     * @return void
     */
    private function logFeedError(int $feedId, string $message, array $context = []): void
    {
        $this->writeLog($feedId, 'error', $message, $context);
    }

    /**
     * @param int $feedId
     * @param string $message
     * @param array $context
     * @return void
     */
    private function logFeedInfo(int $feedId, string $message, array $context = []): void
    {
        $this->writeLog($feedId, 'info', $message, $context);
    }

    /**
     * @param int $feedId
     * @param string $level
     * @param string $message
     * @param array $context
     * @return void
     */
    private function writeLog(int $feedId, string $level, string $message, array $context = []): void
    {
        $connection = $this->resourceConnection->getConnection();
        $table = $this->resourceConnection->getTableName('createswowtech_productfeed_log');
        $connection->insert($table, [
            'feed_id' => $feedId,
            'level' => $level,
            'message' => $message,
            'context' => $context ? json_encode($context) : null,
            'created_at' => $this->dateTime->gmtDate(),
        ]);
    }
}
