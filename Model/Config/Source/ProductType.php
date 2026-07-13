<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Catalog\Model\Product\Type as CatalogProductType;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Product type filter options.
 */
class ProductType implements OptionSourceInterface
{
    /**
     * @param CatalogProductType $productType
     */
    public function __construct(
        private readonly CatalogProductType $productType
    ) {
    }

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach ($this->productType->getOptionArray() as $value => $label) {
            $options[] = ['value' => (string)$value, 'label' => $label];
        }

        return $options;
    }
}
