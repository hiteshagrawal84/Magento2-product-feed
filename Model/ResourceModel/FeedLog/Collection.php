<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\ResourceModel\FeedLog;

use CreateswowTech\ProductFeed\Model\FeedLog;
use CreateswowTech\ProductFeed\Model\ResourceModel\FeedLog as FeedLogResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Feed log collection.
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'log_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(FeedLog::class, FeedLogResource::class);
    }
}
