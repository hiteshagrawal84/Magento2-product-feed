<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Filter;

use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\CatalogInventory\Helper\Stock as StockHelper;

/**
 * Applies JSON-encoded product filters to a product collection.
 */
class ProductFilter
{
    /**
     * @param StockHelper $stockHelper
     */
    public function __construct(
        private readonly StockHelper $stockHelper
    ) {
    }

    /**
     * Apply filters decoded from feed JSON configuration.
     *
     * Expected JSON keys:
     * - category_ids: int[]
     * - brand: string|string[]
     * - product_types: string[]
     * - stock_status: in_stock|out_of_stock|all
     * - price_from / price_to: float
     * - attributes: { attribute_code: value|value[] }
     * - visibility: int[]
     * - sku_include / sku_exclude: string[]
     *
     * @param Collection $collection
     * @param array $filters
     * @return Collection
     */
    public function apply(Collection $collection, array $filters): Collection
    {
        $collection->addAttributeToFilter('status', Status::STATUS_ENABLED);

        // Legacy demo keys: categories / stock
        if (!isset($filters['category_ids']) && isset($filters['categories'])) {
            $filters['category_ids'] = $filters['categories'];
        }
        if (!isset($filters['stock_status']) && isset($filters['stock'])) {
            $filters['stock_status'] = $filters['stock'];
        }

        if (!empty($filters['category_ids']) && is_array($filters['category_ids'])) {
            $categoryIds = array_map('intval', $filters['category_ids']);
            $collection->addCategoriesFilter(['in' => $categoryIds]);
        }

        if (!empty($filters['brand'])) {
            $brands = is_array($filters['brand']) ? $filters['brand'] : [$filters['brand']];
            $collection->addAttributeToFilter('manufacturer', ['in' => $brands]);
        }

        if (!empty($filters['product_types']) && is_array($filters['product_types'])) {
            $collection->addAttributeToFilter('type_id', ['in' => $filters['product_types']]);
        }

        $stockStatus = (string)($filters['stock_status'] ?? 'in_stock');
        if ($stockStatus === 'in_stock') {
            $this->stockHelper->addInStockFilterToCollection($collection);
        } elseif ($stockStatus === 'out_of_stock') {
            $collection->joinField(
                'qty',
                'cataloginventory_stock_item',
                'qty',
                'product_id=entity_id',
                '{{table}}.stock_id=1',
                'left'
            );
            $collection->addAttributeToFilter(
                [
                    ['attribute' => 'qty', 'lt' => 1],
                    ['attribute' => 'qty', 'null' => true],
                ],
                null,
                'left'
            );
        }

        if (isset($filters['price_from']) && $filters['price_from'] !== '' && $filters['price_from'] !== null) {
            $collection->addAttributeToFilter('price', ['gteq' => (float)$filters['price_from']]);
        }

        if (isset($filters['price_to']) && $filters['price_to'] !== '' && $filters['price_to'] !== null) {
            $collection->addAttributeToFilter('price', ['lteq' => (float)$filters['price_to']]);
        }

        if (!empty($filters['visibility']) && is_array($filters['visibility'])) {
            $collection->addAttributeToFilter('visibility', ['in' => array_map('intval', $filters['visibility'])]);
        }

        if (!empty($filters['sku_include']) && is_array($filters['sku_include'])) {
            $collection->addAttributeToFilter('sku', ['in' => $filters['sku_include']]);
        }

        if (!empty($filters['sku_exclude']) && is_array($filters['sku_exclude'])) {
            $collection->addAttributeToFilter('sku', ['nin' => $filters['sku_exclude']]);
        }

        if (!empty($filters['attributes']) && is_array($filters['attributes'])) {
            foreach ($filters['attributes'] as $attributeCode => $value) {
                if ($attributeCode === '' || $value === null || $value === '') {
                    continue;
                }
                if (is_array($value)) {
                    $collection->addAttributeToFilter($attributeCode, ['in' => $value]);
                } else {
                    $collection->addAttributeToFilter($attributeCode, ['eq' => $value]);
                }
            }
        }

        return $collection;
    }
}
