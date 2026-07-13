<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Api;

use CreateswowTech\ProductFeed\Api\Data\FeedInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Premium channel sync contract (Google Content API / Amazon SP-API).
 *
 * File-based feeds are included in the free module. Direct API push sync is a
 * monetization extension point implemented by premium stubs in 1.0.0.
 */
interface PremiumSyncInterface
{
    /**
     * Push or synchronize a generated feed to a remote premium channel API.
     *
     * @param FeedInterface $feed
     * @return void
     * @throws LocalizedException When the premium feature is unavailable or sync fails
     */
    public function syncFeed(FeedInterface $feed): void;
}
