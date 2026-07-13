<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Catalog\Model\Product\Visibility as ProductVisibility;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Product visibility filter options.
 */
class Visibility implements OptionSourceInterface
{
    /**
     * @param ProductVisibility $visibility
     */
    public function __construct(
        private readonly ProductVisibility $visibility
    ) {
    }

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach ($this->visibility->getOptionArray() as $value => $label) {
            $options[] = ['value' => (string)$value, 'label' => $label];
        }

        return $options;
    }
}
