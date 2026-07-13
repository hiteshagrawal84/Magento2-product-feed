<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Setup\Patch\Data;

use CreateswowTech\ProductFeed\Api\Data\FeedInterfaceFactory;
use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\Config\Source\AccessMode;
use CreateswowTech\ProductFeed\Model\Config\Source\Channel;
use CreateswowTech\ProductFeed\Model\Config\Source\Format;
use CreateswowTech\ProductFeed\Model\Config\Source\Schedule;
use CreateswowTech\ProductFeed\Model\Config\Source\Status;
use CreateswowTech\ProductFeed\Model\Template\ChannelFieldRegistry;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Install two inactive demo feeds (Google XML + Facebook CSV).
 */
class InstallDemoFeeds implements DataPatchInterface
{
    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param FeedInterfaceFactory $feedFactory
     * @param FeedRepositoryInterface $feedRepository
     * @param ChannelFieldRegistry $channelFieldRegistry
     * @param Json $json
     */
    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup,
        private readonly FeedInterfaceFactory $feedFactory,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly ChannelFieldRegistry $channelFieldRegistry,
        private readonly Json $json
    ) {
    }

    /**
     * @inheritDoc
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        $demos = [
            [
                'name' => 'Demo Google Merchant Feed',
                'channel' => Channel::GOOGLE_MERCHANT,
                'format' => Format::XML,
                'filename' => 'demo_google_merchant.xml',
                'filters' => [
                    'category_ids' => [],
                    'stock_status' => 'in_stock',
                    'price_from' => null,
                    'price_to' => null,
                ],
            ],
            [
                'name' => 'Demo Facebook Catalog Feed',
                'channel' => Channel::META_FACEBOOK,
                'format' => Format::CSV,
                'filename' => 'demo_facebook_catalog.csv',
                'filters' => [
                    'category_ids' => [],
                    'stock_status' => 'all',
                    'price_from' => null,
                    'price_to' => null,
                ],
            ],
        ];

        foreach ($demos as $demo) {
            try {
                $this->feedRepository->getByFilename($demo['filename']);
                continue;
            } catch (NoSuchEntityException) {
                // Create new demo feed.
            }

            $feed = $this->feedFactory->create();
            $feed->setName($demo['name']);
            $feed->setChannel($demo['channel']);
            $feed->setFormat($demo['format']);
            $feed->setStatus(Status::INACTIVE);
            $feed->setStoreId(0);
            $feed->setFilename($demo['filename']);
            $feed->setAccessMode(AccessMode::MODE_PUBLIC);
            $feed->setAccessToken(null);
            $feed->setSchedule(Schedule::MANUAL);
            $feed->setFilters($this->json->serialize($demo['filters']));
            $feed->setMappings(
                $this->json->serialize($this->channelFieldRegistry->getDefaultMappings($demo['channel']))
            );
            $feed->setIncludeVariations(true);
            $feed->setIsAiOptimized(false);
            $feed->setExchangeRate(1.0);

            $this->feedRepository->save($feed);
        }

        $this->moduleDataSetup->getConnection()->endSetup();

        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases(): array
    {
        return [];
    }
}
