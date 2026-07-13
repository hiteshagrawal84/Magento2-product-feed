<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Premium;

use CreateswowTech\ProductFeed\Api\Data\FeedInterface;
use CreateswowTech\ProductFeed\Api\PremiumSyncInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Premium stub for Amazon Selling Partner API (SP-API) listings sync.
 *
 * Future Premium release will implement LWA credentials, marketplace targeting,
 * and Listings Items / Feeds API uploads from mapped feed rows.
 */
class AmazonSpApiStub implements PremiumSyncInterface
{
    /**
     * @inheritDoc
     */
    public function syncFeed(FeedInterface $feed): void
    {
        throw new LocalizedException(
            __('Premium feature — Amazon SP-API sync coming soon.')
        );
    }
}
