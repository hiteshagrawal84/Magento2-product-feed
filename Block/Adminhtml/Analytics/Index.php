<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Analytics;

use CreateswowTech\ProductFeed\Model\ResourceModel\Feed\CollectionFactory as FeedCollectionFactory;
use CreateswowTech\ProductFeed\Model\ResourceModel\FeedAnalytics\CollectionFactory as AnalyticsCollectionFactory;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;

/**
 * Feed health analytics block.
 */
class Index extends Template
{
    /**
     * @param Context $context
     * @param FeedCollectionFactory $feedCollectionFactory
     * @param AnalyticsCollectionFactory $analyticsCollectionFactory
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly FeedCollectionFactory $feedCollectionFactory,
        private readonly AnalyticsCollectionFactory $analyticsCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Aggregate health stats from feeds.
     *
     * @return array{total_feeds: int, total_products: int, total_views: int, total_errors: int, error_feeds: int}
     */
    public function getHealthStats(): array
    {
        $feeds = $this->feedCollectionFactory->create();
        $totalProducts = 0;
        $totalViews = 0;
        $totalErrors = 0;
        $errorFeeds = 0;

        foreach ($feeds as $feed) {
            $totalProducts += (int)$feed->getProductCount();
            $totalViews += (int)$feed->getViewCount();
            $totalErrors += (int)$feed->getErrorCount();
            if ($feed->getStatus() === 'error' || $feed->getLastError()) {
                $errorFeeds++;
            }
        }

        return [
            'total_feeds' => (int)$feeds->getSize(),
            'total_products' => $totalProducts,
            'total_views' => $totalViews,
            'total_errors' => $totalErrors,
            'error_feeds' => $errorFeeds,
        ];
    }

    /**
     * @param int $limit
     * @return array
     */
    public function getLatestSnapshots(int $limit = 20): array
    {
        $collection = $this->analyticsCollectionFactory->create();
        $collection->setOrder('generated_at', 'DESC');
        $collection->setPageSize($limit);

        return $collection->getItems();
    }

    /**
     * @return array
     */
    public function getFeedsWithIssues(): array
    {
        $collection = $this->feedCollectionFactory->create();
        $collection->getSelect()->where(
            '(main_table.status = ?) OR (main_table.error_count > 0) OR (main_table.last_error IS NOT NULL AND main_table.last_error != \'\')',
            'error'
        );

        return $collection->getItems();
    }
}
