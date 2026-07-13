<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Catalog\Model\ResourceModel\Product\Attribute\CollectionFactory as AttributeCollectionFactory;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * Magento product attribute options for feed mapping.
 */
class ProductAttribute implements OptionSourceInterface
{
    /**
     * @var array|null
     */
    private ?array $options = null;

    /**
     * @param AttributeCollectionFactory $attributeCollectionFactory
     */
    public function __construct(
        private readonly AttributeCollectionFactory $attributeCollectionFactory
    ) {
    }

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        if ($this->options !== null) {
            return $this->options;
        }

        $options = [
            ['value' => '', 'label' => __('-- Use Static Value --')],
            ['value' => 'sku', 'label' => __('SKU')],
            ['value' => 'name', 'label' => __('Name')],
            ['value' => 'description', 'label' => __('Description')],
            ['value' => 'short_description', 'label' => __('Short Description')],
            ['value' => 'price', 'label' => __('Price')],
            ['value' => 'special_price', 'label' => __('Special Price')],
            ['value' => 'url', 'label' => __('Product URL')],
            ['value' => 'image', 'label' => __('Base Image')],
            ['value' => 'small_image', 'label' => __('Small Image')],
            ['value' => 'thumbnail', 'label' => __('Thumbnail')],
            ['value' => 'availability', 'label' => __('Availability (virtual)')],
            ['value' => 'qty', 'label' => __('Quantity (virtual)')],
            ['value' => 'type_id', 'label' => __('Product Type')],
            ['value' => 'entity_id', 'label' => __('Product ID')],
            ['value' => 'parent_sku', 'label' => __('Parent SKU (virtual)')],
            ['value' => 'item_group_id', 'label' => __('Item Group ID (virtual)')],
            ['value' => 'unique_id', 'label' => __('Unique ID (virtual)')],
        ];

        $existing = array_column($options, 'value');
        $collection = $this->attributeCollectionFactory->create();
        $collection->addVisibleFilter();
        $collection->setOrder('frontend_label', 'ASC');

        foreach ($collection as $attribute) {
            $code = (string)$attribute->getAttributeCode();
            if ($code === '' || in_array($code, $existing, true)) {
                continue;
            }
            $label = (string)($attribute->getFrontendLabel() ?: $code);
            $options[] = [
                'value' => $code,
                'label' => __('%1 (%2)', $label, $code),
            ];
        }

        $this->options = $options;
        return $this->options;
    }
}
