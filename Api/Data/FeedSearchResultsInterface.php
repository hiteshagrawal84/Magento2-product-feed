<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

/**
 * Feed search results interface.
 */
interface FeedSearchResultsInterface extends SearchResultsInterface
{
    /**
     * @return \CreateswowTech\ProductFeed\Api\Data\FeedInterface[]
     */
    public function getItems();

    /**
     * @param \CreateswowTech\ProductFeed\Api\Data\FeedInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
