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
 * Premium stub for Google Merchant Center Content API product sync.
 *
 * Future Premium release will implement OAuth/service-account auth and
 * products.insert / custombatch push using mapped feed rows.
 */
class GoogleContentApiStub implements PremiumSyncInterface
{
    /**
     * @inheritDoc
     */
    public function syncFeed(FeedInterface $feed): void
    {
        throw new LocalizedException(
            __('Premium feature — Google Content API sync coming soon.')
        );
    }
}
