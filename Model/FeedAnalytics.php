<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model;

use CreateswowTech\ProductFeed\Model\ResourceModel\FeedAnalytics as FeedAnalyticsResource;
use Magento\Framework\Model\AbstractModel;

/**
 * Feed analytics snapshot.
 */
class FeedAnalytics extends AbstractModel
{
    public const KEY_ANALYTICS_ID = 'analytics_id';
    public const KEY_FEED_ID = 'feed_id';
    public const KEY_TOTAL_PRODUCTS = 'total_products';
    public const KEY_APPROVED = 'approved';
    public const KEY_REJECTED = 'rejected';
    public const KEY_MISSING_GTIN = 'missing_gtin';
    public const KEY_MISSING_IMAGE = 'missing_image';
    public const KEY_MISSING_PRICE = 'missing_price';
    public const KEY_MISSING_BRAND = 'missing_brand';
    public const KEY_GENERATED_AT = 'generated_at';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(FeedAnalyticsResource::class);
    }

    /**
     * @return int|null
     */
    public function getAnalyticsId(): ?int
    {
        $value = $this->getData(self::KEY_ANALYTICS_ID);
        return $value !== null ? (int)$value : null;
    }

    /**
     * @param int $analyticsId
     * @return $this
     */
    public function setAnalyticsId(int $analyticsId): self
    {
        return $this->setData(self::KEY_ANALYTICS_ID, $analyticsId);
    }

    /**
     * @return int|null
     */
    public function getFeedId(): ?int
    {
        $value = $this->getData(self::KEY_FEED_ID);
        return $value !== null ? (int)$value : null;
    }

    /**
     * @param int $feedId
     * @return $this
     */
    public function setFeedId(int $feedId): self
    {
        return $this->setData(self::KEY_FEED_ID, $feedId);
    }

    /**
     * @return int
     */
    public function getTotalProducts(): int
    {
        return (int)$this->getData(self::KEY_TOTAL_PRODUCTS);
    }

    /**
     * @param int $totalProducts
     * @return $this
     */
    public function setTotalProducts(int $totalProducts): self
    {
        return $this->setData(self::KEY_TOTAL_PRODUCTS, $totalProducts);
    }

    /**
     * @return int
     */
    public function getApproved(): int
    {
        return (int)$this->getData(self::KEY_APPROVED);
    }

    /**
     * @param int $approved
     * @return $this
     */
    public function setApproved(int $approved): self
    {
        return $this->setData(self::KEY_APPROVED, $approved);
    }

    /**
     * @return int
     */
    public function getRejected(): int
    {
        return (int)$this->getData(self::KEY_REJECTED);
    }

    /**
     * @param int $rejected
     * @return $this
     */
    public function setRejected(int $rejected): self
    {
        return $this->setData(self::KEY_REJECTED, $rejected);
    }

    /**
     * @return int
     */
    public function getMissingGtin(): int
    {
        return (int)$this->getData(self::KEY_MISSING_GTIN);
    }

    /**
     * @param int $missingGtin
     * @return $this
     */
    public function setMissingGtin(int $missingGtin): self
    {
        return $this->setData(self::KEY_MISSING_GTIN, $missingGtin);
    }

    /**
     * @return int
     */
    public function getMissingImage(): int
    {
        return (int)$this->getData(self::KEY_MISSING_IMAGE);
    }

    /**
     * @param int $missingImage
     * @return $this
     */
    public function setMissingImage(int $missingImage): self
    {
        return $this->setData(self::KEY_MISSING_IMAGE, $missingImage);
    }

    /**
     * @return int
     */
    public function getMissingPrice(): int
    {
        return (int)$this->getData(self::KEY_MISSING_PRICE);
    }

    /**
     * @param int $missingPrice
     * @return $this
     */
    public function setMissingPrice(int $missingPrice): self
    {
        return $this->setData(self::KEY_MISSING_PRICE, $missingPrice);
    }

    /**
     * @return int
     */
    public function getMissingBrand(): int
    {
        return (int)$this->getData(self::KEY_MISSING_BRAND);
    }

    /**
     * @param int $missingBrand
     * @return $this
     */
    public function setMissingBrand(int $missingBrand): self
    {
        return $this->setData(self::KEY_MISSING_BRAND, $missingBrand);
    }

    /**
     * @return string|null
     */
    public function getGeneratedAt(): ?string
    {
        return $this->getData(self::KEY_GENERATED_AT);
    }
}
