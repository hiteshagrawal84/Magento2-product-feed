<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Cron;

use CreateswowTech\ProductFeed\Api\FeedGeneratorInterface;
use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\Config;
use CreateswowTech\ProductFeed\Model\Config\Source\Schedule;
use CreateswowTech\ProductFeed\Model\Config\Source\Status;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed\CollectionFactory;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Psr\Log\LoggerInterface;

/**
 * Cron job to generate scheduled feeds.
 */
class GenerateScheduledFeeds
{
    /**
     * Schedule interval in seconds.
     */
    private const INTERVALS = [
        Schedule::HOURLY => 3600,
        Schedule::EVERY_6_HOURS => 21600,
        Schedule::DAILY => 86400,
        Schedule::WEEKLY => 604800,
    ];

    /**
     * @param CollectionFactory $collectionFactory
     * @param FeedGeneratorInterface $feedGenerator
     * @param FeedRepositoryInterface $feedRepository
     * @param Config $config
     * @param DateTime $dateTime
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly FeedGeneratorInterface $feedGenerator,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly Config $config,
        private readonly DateTime $dateTime,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Execute scheduled feed generation.
     *
     * @return void
     */
    public function execute(): void
    {
        if (!$this->config->isEnabled()) {
            return;
        }

        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('status', ['in' => [Status::ACTIVE, Status::ERROR]]);
        $collection->addFieldToFilter('schedule', ['neq' => Schedule::MANUAL]);

        $now = $this->dateTime->gmtTimestamp();

        foreach ($collection as $feed) {
            $schedule = (string)$feed->getSchedule();
            if (!isset(self::INTERVALS[$schedule])) {
                continue;
            }

            $lastGenerated = $feed->getLastGeneratedAt();
            $lastTs = $lastGenerated ? $this->dateTime->gmtTimestamp($lastGenerated) : 0;

            if (($now - $lastTs) < self::INTERVALS[$schedule]) {
                continue;
            }

            try {
                $this->feedGenerator->generate(
                    $this->feedRepository->getById((int)$feed->getFeedId())
                );
            } catch (\Throwable $e) {
                $this->logger->error(
                    sprintf('Scheduled feed #%d failed: %s', $feed->getFeedId(), $e->getMessage())
                );
            }
        }
    }
}
