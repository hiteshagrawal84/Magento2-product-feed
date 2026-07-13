<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\ResourceModel\Feed;

use CreateswowTech\ProductFeed\Model\Feed;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed as FeedResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Feed collection.
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'feed_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(Feed::class, FeedResource::class);
    }
}
