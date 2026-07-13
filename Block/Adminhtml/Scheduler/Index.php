<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Scheduler;

use CreateswowTech\ProductFeed\Model\Config\Source\Schedule;
use CreateswowTech\ProductFeed\Model\Config\Source\Status;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed\CollectionFactory;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;

/**
 * Scheduled feeds list block.
 */
class Index extends Template
{
    /**
     * @param Context $context
     * @param CollectionFactory $feedCollectionFactory
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly CollectionFactory $feedCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @return array
     */
    public function getScheduledFeeds(): array
    {
        $collection = $this->feedCollectionFactory->create();
        $collection->addFieldToFilter('schedule', ['neq' => Schedule::MANUAL]);
        $collection->setOrder('schedule', 'ASC');

        return $collection->getItems();
    }

    /**
     * @return array
     */
    public function getActiveScheduledFeeds(): array
    {
        $collection = $this->feedCollectionFactory->create();
        $collection->addFieldToFilter('schedule', ['neq' => Schedule::MANUAL]);
        $collection->addFieldToFilter('status', Status::ACTIVE);

        return $collection->getItems();
    }
}
