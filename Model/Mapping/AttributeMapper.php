<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Mapping;

use CreateswowTech\ProductFeed\Model\Currency\CurrencyConverter;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product;
use Magento\CatalogInventory\Api\StockRegistryInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Maps Magento product attributes to channel feed fields.
 */
class AttributeMapper
{
    /**
     * @param CurrencyConverter $currencyConverter
     * @param StockRegistryInterface $stockRegistry
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly CurrencyConverter $currencyConverter,
        private readonly StockRegistryInterface $stockRegistry,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * Map product to channel fields using mapping definitions.
     *
     * Each mapping entry supports:
     * - channel_field (required)
     * - magento_attribute
     * - static_value
     * - transform: lowercase|uppercase|strip_html|availability_map|price_format
     *
     * @param ProductInterface|Product $product
     * @param array $mappings
     * @param array $context currency_code, exchange_rate, store_id, parent_sku, item_group_id
     * @return array
     */
    public function map(ProductInterface $product, array $mappings, array $context = []): array
    {
        $result = [];
        $storeId = (int)($context['store_id'] ?? $product->getStoreId());
        $currencyCode = (string)($context['currency_code']
            ?? $this->storeManager->getStore($storeId)->getCurrentCurrencyCode());
        $exchangeRate = isset($context['exchange_rate']) ? (float)$context['exchange_rate'] : null;

        usort($mappings, static function (array $a, array $b): int {
            return ((int)($a['sort_order'] ?? 0)) <=> ((int)($b['sort_order'] ?? 0));
        });

        foreach ($mappings as $mapping) {
            $field = (string)($mapping['channel_field'] ?? '');
            if ($field === '') {
                continue;
            }

            $value = null;
            if (array_key_exists('static_value', $mapping) && $mapping['static_value'] !== null
                && $mapping['static_value'] !== ''
            ) {
                $value = (string)$mapping['static_value'];
            } else {
                $attribute = (string)($mapping['magento_attribute'] ?? '');
                $value = $this->resolveAttributeValue($product, $attribute, $context);
            }

            $transform = (string)($mapping['transform'] ?? '');
            if ($transform !== '') {
                $value = $this->applyTransform(
                    $value,
                    $transform,
                    $product,
                    $currencyCode,
                    $exchangeRate,
                    $storeId
                );
            }

            $result[$field] = $value;
        }

        if (!empty($context['item_group_id']) && !isset($result['item_group_id'])) {
            $result['item_group_id'] = $context['item_group_id'];
        }

        return $result;
    }

    /**
     * Resolve Magento attribute / virtual attribute value.
     *
     * @param ProductInterface|Product $product
     * @param string $attribute
     * @param array $context
     * @return mixed
     */
    private function resolveAttributeValue(ProductInterface $product, string $attribute, array $context): mixed
    {
        if ($attribute === '') {
            return null;
        }

        return match ($attribute) {
            'entity_id', 'id' => (string)$product->getId(),
            'sku' => $product->getSku(),
            'name' => $product->getName(),
            'description' => (string)$product->getData('description'),
            'short_description' => (string)$product->getData('short_description'),
            'price' => (float)$product->getPrice(),
            'special_price' => $product->getSpecialPrice() !== null ? (float)$product->getSpecialPrice() : null,
            'url', 'product_url' => $product->getProductUrl(),
            'image', 'image_link' => $this->getImageUrl($product, 'image'),
            'small_image' => $this->getImageUrl($product, 'small_image'),
            'thumbnail' => $this->getImageUrl($product, 'thumbnail'),
            'availability' => $this->getAvailability($product),
            'qty', 'quantity' => $this->getQty($product),
            'type_id' => $product->getTypeId(),
            'parent_sku' => $context['parent_sku'] ?? null,
            'item_group_id' => $context['item_group_id'] ?? $product->getSku(),
            'unique_id' => $context['unique_id'] ?? $product->getSku(),
            default => $this->getAttributeText($product, $attribute),
        };
    }

    /**
     * Apply transform rules.
     *
     * @param mixed $value
     * @param string $transform
     * @param ProductInterface $product
     * @param string $currencyCode
     * @param float|null $exchangeRate
     * @param int $storeId
     * @return mixed
     */
    private function applyTransform(
        mixed $value,
        string $transform,
        ProductInterface $product,
        string $currencyCode,
        ?float $exchangeRate,
        int $storeId
    ): mixed {
        return match ($transform) {
            'lowercase' => is_string($value) ? strtolower($value) : $value,
            'uppercase' => is_string($value) ? strtoupper($value) : $value,
            'strip_html' => is_string($value)
                ? trim(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
                : $value,
            'availability_map' => $this->mapAvailability((string)($value ?: $this->getAvailability($product))),
            'price_format' => $this->formatPriceValue($value, $currencyCode, $exchangeRate, $storeId),
            default => $value,
        };
    }

    /**
     * Format numeric price with currency.
     *
     * @param mixed $value
     * @param string $currencyCode
     * @param float|null $exchangeRate
     * @param int $storeId
     * @return string|null
     */
    private function formatPriceValue(
        mixed $value,
        string $currencyCode,
        ?float $exchangeRate,
        int $storeId
    ): ?string {
        if ($value === null || $value === '') {
            return null;
        }

        $amount = $this->currencyConverter->convert((float)$value, $currencyCode, $exchangeRate, $storeId);
        return $this->currencyConverter->format($amount, $currencyCode);
    }

    /**
     * Map Magento stock status to channel availability tokens.
     *
     * @param string $value
     * @return string
     */
    private function mapAvailability(string $value): string
    {
        $normalized = strtolower(trim($value));
        return match ($normalized) {
            '1', 'in_stock', 'instock', 'in stock' => 'in_stock',
            '0', 'out_of_stock', 'outofstock', 'out of stock' => 'out_of_stock',
            'preorder', 'pre_order' => 'preorder',
            'backorder', 'back_order' => 'backorder',
            default => $normalized !== '' ? $normalized : 'out_of_stock',
        };
    }

    /**
     * @param ProductInterface|Product $product
     * @return string
     */
    private function getAvailability(ProductInterface $product): string
    {
        try {
            $stockItem = $this->stockRegistry->getStockItem((int)$product->getId(), (int)$product->getStoreId());
            return $stockItem->getIsInStock() ? 'in_stock' : 'out_of_stock';
        } catch (\Exception) {
            return 'out_of_stock';
        }
    }

    /**
     * @param ProductInterface|Product $product
     * @return float
     */
    private function getQty(ProductInterface $product): float
    {
        try {
            return (float)$this->stockRegistry->getStockItem((int)$product->getId())->getQty();
        } catch (\Exception) {
            return 0.0;
        }
    }

    /**
     * @param ProductInterface|Product $product
     * @param string $imageAttr
     * @return string|null
     */
    private function getImageUrl(ProductInterface $product, string $imageAttr): ?string
    {
        $image = $product->getData($imageAttr);
        if (!$image || $image === 'no_selection') {
            return null;
        }

        try {
            /** @var Product $product */
            return $product->getMediaConfig()->getMediaUrl($image);
        } catch (\Exception) {
            return null;
        }
    }

    /**
     * @param ProductInterface|Product $product
     * @param string $attribute
     * @return mixed
     */
    private function getAttributeText(ProductInterface $product, string $attribute): mixed
    {
        /** @var Product $product */
        try {
            $attributeModel = $product->getResource()->getAttribute($attribute);
            if (!$attributeModel || !$attributeModel->getSource()) {
                return $product->getData($attribute);
            }

            $text = $product->getAttributeText($attribute);
            if ($text !== false && $text !== null) {
                return is_array($text) ? implode(', ', $text) : $text;
            }
        } catch (\Throwable) {
            // Fall through to raw data.
        }

        return $product->getData($attribute);
    }
}
