<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\ResourceModel\FeedAnalytics;

use CreateswowTech\ProductFeed\Model\FeedAnalytics;
use CreateswowTech\ProductFeed\Model\ResourceModel\FeedAnalytics as FeedAnalyticsResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Feed analytics collection.
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'analytics_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(FeedAnalytics::class, FeedAnalyticsResource::class);
    }
}
