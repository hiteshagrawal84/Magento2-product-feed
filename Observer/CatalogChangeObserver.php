<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\ResourceConnection;
use Psr\Log\LoggerInterface;

/**
 * Marks active feeds for regeneration when catalog inventory or prices change.
 * Actual regeneration is handled by cron (batch-safe for large catalogs).
 */
class CatalogChangeObserver implements ObserverInterface
{
    public function __construct(
        private readonly ResourceConnection $resourceConnection,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer): void
    {
        try {
            $connection = $this->resourceConnection->getConnection();
            $table = $this->resourceConnection->getTableName('createswowtech_productfeed_feed');
            if (!$connection->isTableExists($table)) {
                return;
            }
            // Soft-flag: bump updated_at so scheduler/health dashboards reflect catalog churn.
            $connection->update(
                $table,
                ['updated_at' => (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d H:i:s')],
                ['status = ?' => 'active']
            );
        } catch (\Throwable $e) {
            $this->logger->debug('ProductFeed catalog change observer: ' . $e->getMessage());
        }
    }
}
