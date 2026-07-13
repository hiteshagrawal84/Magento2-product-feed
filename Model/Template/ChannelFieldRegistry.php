<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Template;

use CreateswowTech\ProductFeed\Model\Config\Source\Channel;

/**
 * Default channel field definitions and suggested Magento attributes.
 */
class ChannelFieldRegistry
{
    /**
     * Return field definitions for a channel.
     *
     * Each field: code, label, suggested_attribute, required, transform
     *
     * @param string $channel
     * @return array
     */
    public function getFields(string $channel): array
    {
        $map = $this->getAll();
        return $map[$channel] ?? $map[Channel::CUSTOM];
    }

    /**
     * Return all channel field maps.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function getAll(): array
    {
        return [
            Channel::GOOGLE_MERCHANT => $this->googleMerchantFields(),
            Channel::GOOGLE_SHOPPING_ADS => $this->googleMerchantFields(),
            Channel::GOOGLE_PMAX => $this->googleMerchantFields(),
            Channel::META_FACEBOOK => $this->metaFields(),
            Channel::INSTAGRAM => $this->metaFields(),
            Channel::BING => $this->bingFields(),
            Channel::AMAZON => $this->amazonFields(),
            Channel::TIKTOK => $this->tiktokFields(),
            Channel::PINTEREST => $this->pinterestFields(),
            Channel::SNAPCHAT => $this->snapchatFields(),
            Channel::CHATGPT => $this->chatgptFields(),
            Channel::CUSTOM => $this->customFields(),
        ];
    }

    /**
     * Build default mapping array suitable for storing on a feed.
     *
     * @param string $channel
     * @return array
     */
    public function getDefaultMappings(string $channel): array
    {
        $mappings = [];
        $sort = 0;
        foreach ($this->getFields($channel) as $field) {
            $mappings[] = [
                'channel_field' => $field['code'],
                'magento_attribute' => $field['suggested_attribute'],
                'static_value' => $field['static_value'] ?? null,
                'transform' => $field['transform'] ?? null,
                'sort_order' => $sort++,
                'is_required' => !empty($field['required']) ? 1 : 0,
            ];
        }

        return $mappings;
    }

    /**
     * @return array
     */
    private function googleMerchantFields(): array
    {
        return [
            $this->field('id', 'ID', 'sku', true),
            $this->field('title', 'Title', 'name', true),
            $this->field('description', 'Description', 'description', true, 'strip_html'),
            $this->field('link', 'Link', 'product_url', true),
            $this->field('image_link', 'Image Link', 'image', true),
            $this->field('availability', 'Availability', 'availability', true, 'availability_map'),
            $this->field('price', 'Price', 'price', true, 'price_format'),
            $this->field('sale_price', 'Sale Price', 'special_price', false, 'price_format'),
            $this->field('brand', 'Brand', 'manufacturer', true),
            $this->field('gtin', 'GTIN', 'ean', false),
            $this->field('mpn', 'MPN', 'sku', false),
            $this->field('condition', 'Condition', null, true, null, 'new'),
            $this->field('google_product_category', 'Google Product Category', 'google_product_category', false),
            $this->field('product_type', 'Product Type', 'type_id', false),
            $this->field('item_group_id', 'Item Group ID', 'item_group_id', false),
            $this->field('color', 'Color', 'color', false),
            $this->field('size', 'Size', 'size', false),
            $this->field('gender', 'Gender', 'gender', false),
            $this->field('age_group', 'Age Group', 'age_group', false),
        ];
    }

    /**
     * @return array
     */
    private function metaFields(): array
    {
        return [
            $this->field('id', 'ID', 'sku', true),
            $this->field('title', 'Title', 'name', true),
            $this->field('description', 'Description', 'description', true, 'strip_html'),
            $this->field('availability', 'Availability', 'availability', true, 'availability_map'),
            $this->field('condition', 'Condition', null, true, null, 'new'),
            $this->field('price', 'Price', 'price', true, 'price_format'),
            $this->field('link', 'Link', 'product_url', true),
            $this->field('image_link', 'Image Link', 'image', true),
            $this->field('brand', 'Brand', 'manufacturer', true),
            $this->field('google_product_category', 'Google Product Category', 'google_product_category', false),
            $this->field('fb_product_category', 'FB Product Category', 'fb_product_category', false),
            $this->field('quantity_to_sell_on_facebook', 'Quantity', 'qty', false),
            $this->field('sale_price', 'Sale Price', 'special_price', false, 'price_format'),
            $this->field('item_group_id', 'Item Group ID', 'item_group_id', false),
            $this->field('gender', 'Gender', 'gender', false),
            $this->field('color', 'Color', 'color', false),
            $this->field('size', 'Size', 'size', false),
            $this->field('gtin', 'GTIN', 'ean', false),
        ];
    }

    /**
     * @return array
     */
    private function bingFields(): array
    {
        return [
            $this->field('id', 'ID', 'sku', true),
            $this->field('title', 'Title', 'name', true),
            $this->field('description', 'Description', 'description', true, 'strip_html'),
            $this->field('link', 'Link', 'product_url', true),
            $this->field('image_link', 'Image Link', 'image', true),
            $this->field('price', 'Price', 'price', true, 'price_format'),
            $this->field('availability', 'Availability', 'availability', true, 'availability_map'),
            $this->field('brand', 'Brand', 'manufacturer', false),
            $this->field('gtin', 'GTIN', 'ean', false),
            $this->field('mpn', 'MPN', 'sku', false),
            $this->field('condition', 'Condition', null, false, null, 'new'),
            $this->field('product_category', 'Product Category', 'google_product_category', false),
        ];
    }

    /**
     * @return array
     */
    private function amazonFields(): array
    {
        return [
            $this->field('item_sku', 'Item SKU', 'sku', true),
            $this->field('item_name', 'Item Name', 'name', true),
            $this->field('product_description', 'Description', 'description', true, 'strip_html'),
            $this->field('brand_name', 'Brand', 'manufacturer', true),
            $this->field('external_product_id', 'External Product ID', 'ean', false),
            $this->field('external_product_id_type', 'External Product ID Type', null, false, null, 'EAN'),
            $this->field('standard_price', 'Standard Price', 'price', true),
            $this->field('quantity', 'Quantity', 'qty', true),
            $this->field('main_image_url', 'Main Image URL', 'image', true),
            $this->field('item_type', 'Item Type', 'type_id', false),
            $this->field('parent_sku', 'Parent SKU', 'parent_sku', false),
            $this->field('relationship_type', 'Relationship Type', null, false),
            $this->field('variation_theme', 'Variation Theme', null, false),
            $this->field('color_name', 'Color', 'color', false),
            $this->field('size_name', 'Size', 'size', false),
        ];
    }

    /**
     * @return array
     */
    private function tiktokFields(): array
    {
        return [
            $this->field('sku_id', 'SKU ID', 'sku', true),
            $this->field('title', 'Title', 'name', true),
            $this->field('description', 'Description', 'description', true, 'strip_html'),
            $this->field('availability', 'Availability', 'availability', true, 'availability_map'),
            $this->field('condition', 'Condition', null, true, null, 'new'),
            $this->field('price', 'Price', 'price', true, 'price_format'),
            $this->field('link', 'Link', 'product_url', true),
            $this->field('image_link', 'Image Link', 'image', true),
            $this->field('brand', 'Brand', 'manufacturer', true),
            $this->field('google_product_category', 'Google Product Category', 'google_product_category', false),
            $this->field('item_group_id', 'Item Group ID', 'item_group_id', false),
            $this->field('color', 'Color', 'color', false),
            $this->field('size', 'Size', 'size', false),
            $this->field('gtin', 'GTIN', 'ean', false),
        ];
    }

    /**
     * @return array
     */
    private function pinterestFields(): array
    {
        return [
            $this->field('id', 'ID', 'sku', true),
            $this->field('title', 'Title', 'name', true),
            $this->field('description', 'Description', 'description', true, 'strip_html'),
            $this->field('link', 'Link', 'product_url', true),
            $this->field('image_link', 'Image Link', 'image', true),
            $this->field('price', 'Price', 'price', true, 'price_format'),
            $this->field('availability', 'Availability', 'availability', true, 'availability_map'),
            $this->field('condition', 'Condition', null, false, null, 'new'),
            $this->field('brand', 'Brand', 'manufacturer', false),
            $this->field('gtin', 'GTIN', 'ean', false),
            $this->field('mpn', 'MPN', 'sku', false),
            $this->field('item_group_id', 'Item Group ID', 'item_group_id', false),
            $this->field('google_product_category', 'Google Product Category', 'google_product_category', false),
            $this->field('product_type', 'Product Type', 'type_id', false),
        ];
    }

    /**
     * @return array
     */
    private function snapchatFields(): array
    {
        return [
            $this->field('id', 'ID', 'sku', true),
            $this->field('title', 'Title', 'name', true),
            $this->field('description', 'Description', 'description', true, 'strip_html'),
            $this->field('link', 'Link', 'product_url', true),
            $this->field('image_link', 'Image Link', 'image', true),
            $this->field('availability', 'Availability', 'availability', true, 'availability_map'),
            $this->field('price', 'Price', 'price', true, 'price_format'),
            $this->field('brand', 'Brand', 'manufacturer', false),
            $this->field('gtin', 'GTIN', 'ean', false),
            $this->field('condition', 'Condition', null, false, null, 'new'),
            $this->field('item_group_id', 'Item Group ID', 'item_group_id', false),
            $this->field('color', 'Color', 'color', false),
            $this->field('size', 'Size', 'size', false),
        ];
    }

    /**
     * ChatGPT Shopping / JSON-LD style product structure.
     *
     * @return array
     */
    private function chatgptFields(): array
    {
        return [
            $this->field('@type', 'Schema Type', null, true, null, 'Product'),
            $this->field('sku', 'SKU', 'sku', true),
            $this->field('name', 'Name', 'name', true),
            $this->field('description', 'Description', 'description', true, 'strip_html'),
            $this->field('url', 'URL', 'product_url', true),
            $this->field('image', 'Image', 'image', true),
            $this->field('brand', 'Brand', 'manufacturer', false),
            $this->field('gtin13', 'GTIN-13', 'ean', false),
            $this->field('mpn', 'MPN', 'sku', false),
            $this->field('offers.@type', 'Offer Type', null, true, null, 'Offer'),
            $this->field('offers.price', 'Offer Price', 'price', true),
            $this->field('offers.priceCurrency', 'Price Currency', null, true),
            $this->field('offers.availability', 'Offer Availability', 'availability', true, 'availability_map'),
            $this->field('offers.url', 'Offer URL', 'product_url', true),
            $this->field('offers.itemCondition', 'Item Condition', null, false, null, 'https://schema.org/NewCondition'),
        ];
    }

    /**
     * @return array
     */
    private function customFields(): array
    {
        return [
            $this->field('id', 'ID', 'sku', true),
            $this->field('title', 'Title', 'name', true),
            $this->field('description', 'Description', 'description', false, 'strip_html'),
            $this->field('link', 'Link', 'product_url', false),
            $this->field('image_link', 'Image Link', 'image', false),
            $this->field('price', 'Price', 'price', false, 'price_format'),
            $this->field('availability', 'Availability', 'availability', false, 'availability_map'),
            $this->field('brand', 'Brand', 'manufacturer', false),
        ];
    }

    /**
     * @param string $code
     * @param string $label
     * @param string|null $suggested
     * @param bool $required
     * @param string|null $transform
     * @param string|null $staticValue
     * @return array
     */
    private function field(
        string $code,
        string $label,
        ?string $suggested,
        bool $required = false,
        ?string $transform = null,
        ?string $staticValue = null
    ): array {
        return [
            'code' => $code,
            'label' => $label,
            'suggested_attribute' => $suggested,
            'required' => $required,
            'transform' => $transform,
            'static_value' => $staticValue,
        ];
    }
}
