<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model;

use CreateswowTech\ProductFeed\Api\Data\FeedInterface;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed as FeedResource;
use Magento\Framework\Model\AbstractModel;

/**
 * Product feed model.
 */
class Feed extends AbstractModel implements FeedInterface
{
    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(FeedResource::class);
    }

    /**
     * @inheritDoc
     */
    public function getFeedId(): ?int
    {
        $value = $this->getData(self::KEY_FEED_ID);
        return $value !== null ? (int)$value : null;
    }

    /**
     * @inheritDoc
     */
    public function setFeedId(int $feedId): FeedInterface
    {
        return $this->setData(self::KEY_FEED_ID, $feedId);
    }

    /**
     * @inheritDoc
     */
    public function getName(): ?string
    {
        return $this->getData(self::KEY_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setName(string $name): FeedInterface
    {
        return $this->setData(self::KEY_NAME, $name);
    }

    /**
     * @inheritDoc
     */
    public function getChannel(): ?string
    {
        return $this->getData(self::KEY_CHANNEL);
    }

    /**
     * @inheritDoc
     */
    public function setChannel(string $channel): FeedInterface
    {
        return $this->setData(self::KEY_CHANNEL, $channel);
    }

    /**
     * @inheritDoc
     */
    public function getFormat(): ?string
    {
        return $this->getData(self::KEY_FORMAT);
    }

    /**
     * @inheritDoc
     */
    public function setFormat(string $format): FeedInterface
    {
        return $this->setData(self::KEY_FORMAT, $format);
    }

    /**
     * @inheritDoc
     */
    public function getStatus(): ?string
    {
        return $this->getData(self::KEY_STATUS);
    }

    /**
     * @inheritDoc
     */
    public function setStatus(string $status): FeedInterface
    {
        return $this->setData(self::KEY_STATUS, $status);
    }

    /**
     * @inheritDoc
     */
    public function getStoreId(): ?int
    {
        $value = $this->getData(self::KEY_STORE_ID);
        return $value !== null ? (int)$value : null;
    }

    /**
     * @inheritDoc
     */
    public function setStoreId(int $storeId): FeedInterface
    {
        return $this->setData(self::KEY_STORE_ID, $storeId);
    }

    /**
     * @inheritDoc
     */
    public function getFilename(): ?string
    {
        return $this->getData(self::KEY_FILENAME);
    }

    /**
     * @inheritDoc
     */
    public function setFilename(string $filename): FeedInterface
    {
        return $this->setData(self::KEY_FILENAME, $filename);
    }

    /**
     * @inheritDoc
     */
    public function getAccessMode(): ?string
    {
        return $this->getData(self::KEY_ACCESS_MODE);
    }

    /**
     * @inheritDoc
     */
    public function setAccessMode(string $accessMode): FeedInterface
    {
        return $this->setData(self::KEY_ACCESS_MODE, $accessMode);
    }

    /**
     * @inheritDoc
     */
    public function getAccessToken(): ?string
    {
        return $this->getData(self::KEY_ACCESS_TOKEN);
    }

    /**
     * @inheritDoc
     */
    public function setAccessToken(?string $accessToken): FeedInterface
    {
        return $this->setData(self::KEY_ACCESS_TOKEN, $accessToken);
    }

    /**
     * @inheritDoc
     */
    public function getSchedule(): ?string
    {
        return $this->getData(self::KEY_SCHEDULE);
    }

    /**
     * @inheritDoc
     */
    public function setSchedule(string $schedule): FeedInterface
    {
        return $this->setData(self::KEY_SCHEDULE, $schedule);
    }

    /**
     * @inheritDoc
     */
    public function getFilters(): ?string
    {
        return $this->getData(self::KEY_FILTERS);
    }

    /**
     * @inheritDoc
     */
    public function setFilters(?string $filters): FeedInterface
    {
        return $this->setData(self::KEY_FILTERS, $filters);
    }

    /**
     * @inheritDoc
     */
    public function getMappings(): ?string
    {
        return $this->getData(self::KEY_MAPPINGS);
    }

    /**
     * @inheritDoc
     */
    public function setMappings(?string $mappings): FeedInterface
    {
        return $this->setData(self::KEY_MAPPINGS, $mappings);
    }

    /**
     * @inheritDoc
     */
    public function getCustomTemplate(): ?string
    {
        return $this->getData(self::KEY_CUSTOM_TEMPLATE);
    }

    /**
     * @inheritDoc
     */
    public function setCustomTemplate(?string $customTemplate): FeedInterface
    {
        return $this->setData(self::KEY_CUSTOM_TEMPLATE, $customTemplate);
    }

    /**
     * @inheritDoc
     */
    public function getCurrencyCode(): ?string
    {
        return $this->getData(self::KEY_CURRENCY_CODE);
    }

    /**
     * @inheritDoc
     */
    public function setCurrencyCode(?string $currencyCode): FeedInterface
    {
        return $this->setData(self::KEY_CURRENCY_CODE, $currencyCode);
    }

    /**
     * @inheritDoc
     */
    public function getExchangeRate(): ?float
    {
        $value = $this->getData(self::KEY_EXCHANGE_RATE);
        return $value !== null ? (float)$value : null;
    }

    /**
     * @inheritDoc
     */
    public function setExchangeRate(?float $exchangeRate): FeedInterface
    {
        return $this->setData(self::KEY_EXCHANGE_RATE, $exchangeRate);
    }

    /**
     * @inheritDoc
     */
    public function getIncludeVariations(): bool
    {
        return (bool)$this->getData(self::KEY_INCLUDE_VARIATIONS);
    }

    /**
     * @inheritDoc
     */
    public function setIncludeVariations(bool $includeVariations): FeedInterface
    {
        return $this->setData(self::KEY_INCLUDE_VARIATIONS, (int)$includeVariations);
    }

    /**
     * @inheritDoc
     */
    public function getProductCount(): int
    {
        return (int)$this->getData(self::KEY_PRODUCT_COUNT);
    }

    /**
     * @inheritDoc
     */
    public function setProductCount(int $productCount): FeedInterface
    {
        return $this->setData(self::KEY_PRODUCT_COUNT, $productCount);
    }

    /**
     * @inheritDoc
     */
    public function getViewCount(): int
    {
        return (int)$this->getData(self::KEY_VIEW_COUNT);
    }

    /**
     * @inheritDoc
     */
    public function setViewCount(int $viewCount): FeedInterface
    {
        return $this->setData(self::KEY_VIEW_COUNT, $viewCount);
    }

    /**
     * @inheritDoc
     */
    public function getErrorCount(): int
    {
        return (int)$this->getData(self::KEY_ERROR_COUNT);
    }

    /**
     * @inheritDoc
     */
    public function setErrorCount(int $errorCount): FeedInterface
    {
        return $this->setData(self::KEY_ERROR_COUNT, $errorCount);
    }

    /**
     * @inheritDoc
     */
    public function getLastGeneratedAt(): ?string
    {
        return $this->getData(self::KEY_LAST_GENERATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setLastGeneratedAt(?string $lastGeneratedAt): FeedInterface
    {
        return $this->setData(self::KEY_LAST_GENERATED_AT, $lastGeneratedAt);
    }

    /**
     * @inheritDoc
     */
    public function getLastError(): ?string
    {
        return $this->getData(self::KEY_LAST_ERROR);
    }

    /**
     * @inheritDoc
     */
    public function setLastError(?string $lastError): FeedInterface
    {
        return $this->setData(self::KEY_LAST_ERROR, $lastError);
    }

    /**
     * @inheritDoc
     */
    public function getFilePath(): ?string
    {
        return $this->getData(self::KEY_FILE_PATH);
    }

    /**
     * @inheritDoc
     */
    public function setFilePath(?string $filePath): FeedInterface
    {
        return $this->setData(self::KEY_FILE_PATH, $filePath);
    }

    /**
     * @inheritDoc
     */
    public function getIsAiOptimized(): bool
    {
        return (bool)$this->getData(self::KEY_IS_AI_OPTIMIZED);
    }

    /**
     * @inheritDoc
     */
    public function setIsAiOptimized(bool $isAiOptimized): FeedInterface
    {
        return $this->setData(self::KEY_IS_AI_OPTIMIZED, (int)$isAiOptimized);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::KEY_CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt(string $createdAt): FeedInterface
    {
        return $this->setData(self::KEY_CREATED_AT, $createdAt);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::KEY_UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt(string $updatedAt): FeedInterface
    {
        return $this->setData(self::KEY_UPDATED_AT, $updatedAt);
    }
}
