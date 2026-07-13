<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Stock status filter options.
 */
class StockStatus implements OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'all', 'label' => __('All')],
            ['value' => 'in_stock', 'label' => __('In Stock')],
            ['value' => 'out_of_stock', 'label' => __('Out of Stock')],
        ];
    }
}
