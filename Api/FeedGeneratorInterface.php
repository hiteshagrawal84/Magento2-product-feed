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
 * Feed generator interface.
 */
interface FeedGeneratorInterface
{
    /**
     * Generate product feed file and update feed metadata.
     *
     * @param FeedInterface $feed
     * @return FeedInterface
     * @throws LocalizedException
     */
    public function generate(FeedInterface $feed): FeedInterface;
}
