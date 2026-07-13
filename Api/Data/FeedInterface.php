<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Api\Data;

/**
 * Product feed data interface.
 */
interface FeedInterface
{
    public const KEY_FEED_ID = 'feed_id';
    public const KEY_NAME = 'name';
    public const KEY_CHANNEL = 'channel';
    public const KEY_FORMAT = 'format';
    public const KEY_STATUS = 'status';
    public const KEY_STORE_ID = 'store_id';
    public const KEY_FILENAME = 'filename';
    public const KEY_ACCESS_MODE = 'access_mode';
    public const KEY_ACCESS_TOKEN = 'access_token';
    public const KEY_SCHEDULE = 'schedule';
    public const KEY_FILTERS = 'filters';
    public const KEY_MAPPINGS = 'mappings';
    public const KEY_CUSTOM_TEMPLATE = 'custom_template';
    public const KEY_CURRENCY_CODE = 'currency_code';
    public const KEY_EXCHANGE_RATE = 'exchange_rate';
    public const KEY_INCLUDE_VARIATIONS = 'include_variations';
    public const KEY_PRODUCT_COUNT = 'product_count';
    public const KEY_VIEW_COUNT = 'view_count';
    public const KEY_ERROR_COUNT = 'error_count';
    public const KEY_LAST_GENERATED_AT = 'last_generated_at';
    public const KEY_LAST_ERROR = 'last_error';
    public const KEY_FILE_PATH = 'file_path';
    public const KEY_IS_AI_OPTIMIZED = 'is_ai_optimized';
    public const KEY_CREATED_AT = 'created_at';
    public const KEY_UPDATED_AT = 'updated_at';

    /**
     * @return int|null
     */
    public function getFeedId(): ?int;

    /**
     * @param int $feedId
     * @return $this
     */
    public function setFeedId(int $feedId): self;

    /**
     * @return string|null
     */
    public function getName(): ?string;

    /**
     * @param string $name
     * @return $this
     */
    public function setName(string $name): self;

    /**
     * @return string|null
     */
    public function getChannel(): ?string;

    /**
     * @param string $channel
     * @return $this
     */
    public function setChannel(string $channel): self;

    /**
     * @return string|null
     */
    public function getFormat(): ?string;

    /**
     * @param string $format
     * @return $this
     */
    public function setFormat(string $format): self;

    /**
     * @return string|null
     */
    public function getStatus(): ?string;

    /**
     * @param string $status
     * @return $this
     */
    public function setStatus(string $status): self;

    /**
     * @return int|null
     */
    public function getStoreId(): ?int;

    /**
     * @param int $storeId
     * @return $this
     */
    public function setStoreId(int $storeId): self;

    /**
     * @return string|null
     */
    public function getFilename(): ?string;

    /**
     * @param string $filename
     * @return $this
     */
    public function setFilename(string $filename): self;

    /**
     * @return string|null
     */
    public function getAccessMode(): ?string;

    /**
     * @param string $accessMode
     * @return $this
     */
    public function setAccessMode(string $accessMode): self;

    /**
     * @return string|null
     */
    public function getAccessToken(): ?string;

    /**
     * @param string|null $accessToken
     * @return $this
     */
    public function setAccessToken(?string $accessToken): self;

    /**
     * @return string|null
     */
    public function getSchedule(): ?string;

    /**
     * @param string $schedule
     * @return $this
     */
    public function setSchedule(string $schedule): self;

    /**
     * @return string|null
     */
    public function getFilters(): ?string;

    /**
     * @param string|null $filters
     * @return $this
     */
    public function setFilters(?string $filters): self;

    /**
     * @return string|null
     */
    public function getMappings(): ?string;

    /**
     * @param string|null $mappings
     * @return $this
     */
    public function setMappings(?string $mappings): self;

    /**
     * @return string|null
     */
    public function getCustomTemplate(): ?string;

    /**
     * @param string|null $customTemplate
     * @return $this
     */
    public function setCustomTemplate(?string $customTemplate): self;

    /**
     * @return string|null
     */
    public function getCurrencyCode(): ?string;

    /**
     * @param string|null $currencyCode
     * @return $this
     */
    public function setCurrencyCode(?string $currencyCode): self;

    /**
     * @return float|null
     */
    public function getExchangeRate(): ?float;

    /**
     * @param float|null $exchangeRate
     * @return $this
     */
    public function setExchangeRate(?float $exchangeRate): self;

    /**
     * @return bool
     */
    public function getIncludeVariations(): bool;

    /**
     * @param bool $includeVariations
     * @return $this
     */
    public function setIncludeVariations(bool $includeVariations): self;

    /**
     * @return int
     */
    public function getProductCount(): int;

    /**
     * @param int $productCount
     * @return $this
     */
    public function setProductCount(int $productCount): self;

    /**
     * @return int
     */
    public function getViewCount(): int;

    /**
     * @param int $viewCount
     * @return $this
     */
    public function setViewCount(int $viewCount): self;

    /**
     * @return int
     */
    public function getErrorCount(): int;

    /**
     * @param int $errorCount
     * @return $this
     */
    public function setErrorCount(int $errorCount): self;

    /**
     * @return string|null
     */
    public function getLastGeneratedAt(): ?string;

    /**
     * @param string|null $lastGeneratedAt
     * @return $this
     */
    public function setLastGeneratedAt(?string $lastGeneratedAt): self;

    /**
     * @return string|null
     */
    public function getLastError(): ?string;

    /**
     * @param string|null $lastError
     * @return $this
     */
    public function setLastError(?string $lastError): self;

    /**
     * @return string|null
     */
    public function getFilePath(): ?string;

    /**
     * @param string|null $filePath
     * @return $this
     */
    public function setFilePath(?string $filePath): self;

    /**
     * @return bool
     */
    public function getIsAiOptimized(): bool;

    /**
     * @param bool $isAiOptimized
     * @return $this
     */
    public function setIsAiOptimized(bool $isAiOptimized): self;

    /**
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt(string $createdAt): self;

    /**
     * @return string|null
     */
    public function getUpdatedAt(): ?string;

    /**
     * @param string $updatedAt
     * @return $this
     */
    public function setUpdatedAt(string $updatedAt): self;
}
