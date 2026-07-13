<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Dashboard;

use CreateswowTech\ProductFeed\Model\Config\Source\Schedule;
use CreateswowTech\ProductFeed\Model\Config\Source\Status;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed\CollectionFactory;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;

/**
 * Dashboard statistics block.
 */
class Stats extends Template
{
    /**
     * @param Context $context
     * @param CollectionFactory $feedCollectionFactory
     * @param ProductCollectionFactory $productCollectionFactory
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly CollectionFactory $feedCollectionFactory,
        private readonly ProductCollectionFactory $productCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @return int
     */
    public function getTotalProducts(): int
    {
        return (int)$this->productCollectionFactory->create()->getSize();
    }

    /**
     * @return int
     */
    public function getActiveFeeds(): int
    {
        return (int)$this->feedCollectionFactory->create()
            ->addFieldToFilter('status', Status::ACTIVE)
            ->getSize();
    }

    /**
     * @return int
     */
    public function getErrorFeeds(): int
    {
        return (int)$this->feedCollectionFactory->create()
            ->addFieldToFilter('status', Status::ERROR)
            ->getSize();
    }

    /**
     * @return int
     */
    public function getScheduledFeeds(): int
    {
        return (int)$this->feedCollectionFactory->create()
            ->addFieldToFilter('schedule', ['neq' => Schedule::MANUAL])
            ->addFieldToFilter('status', Status::ACTIVE)
            ->getSize();
    }

    /**
     * @return int
     */
    public function getTotalFeeds(): int
    {
        return (int)$this->feedCollectionFactory->create()->getSize();
    }

    /**
     * @param int $limit
     * @return array
     */
    public function getRecentFeeds(int $limit = 10): array
    {
        $collection = $this->feedCollectionFactory->create();
        $collection->setOrder('updated_at', 'DESC');
        $collection->setPageSize($limit);

        return $collection->getItems();
    }

    /**
     * @return array<int, array{label: string, value: int, class: string}>
     */
    public function getStatCards(): array
    {
        return [
            [
                'label' => (string)__('Catalog Products'),
                'value' => $this->getTotalProducts(),
                'class' => 'cwt-stat-products',
            ],
            [
                'label' => (string)__('Active Feeds'),
                'value' => $this->getActiveFeeds(),
                'class' => 'cwt-stat-active',
            ],
            [
                'label' => (string)__('Feeds With Errors'),
                'value' => $this->getErrorFeeds(),
                'class' => 'cwt-stat-errors',
            ],
            [
                'label' => (string)__('Scheduled Feeds'),
                'value' => $this->getScheduledFeeds(),
                'class' => 'cwt-stat-scheduled',
            ],
        ];
    }
}
