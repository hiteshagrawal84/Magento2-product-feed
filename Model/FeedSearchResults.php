<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model;

use CreateswowTech\ProductFeed\Api\Data\FeedSearchResultsInterface;
use Magento\Framework\Api\SearchResults;

/**
 * Feed search results.
 */
class FeedSearchResults extends SearchResults implements FeedSearchResultsInterface
{
}
