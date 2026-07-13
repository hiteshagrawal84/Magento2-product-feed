<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Feed;

use Magento\Framework\Serialize\Serializer\Json;

/**
 * Converts between stored JSON and friendly admin form structures.
 */
class FormDataConverter
{
    /**
     * @param Json $json
     */
    public function __construct(
        private readonly Json $json
    ) {
    }

    /**
     * Expand stored JSON columns into form-friendly structures.
     *
     * @param array $data
     * @return array
     */
    public function prepareFormData(array $data): array
    {
        $filters = $this->decodeToArray($data['filters'] ?? null);
        $filters = $this->normalizeFilterAliases($filters);

        $data['filter'] = [
            'category_ids' => array_values(array_map('strval', (array)($filters['category_ids'] ?? []))),
            'stock_status' => (string)($filters['stock_status'] ?? 'all'),
            'price_from' => $this->scalarOrEmpty($filters['price_from'] ?? null),
            'price_to' => $this->scalarOrEmpty($filters['price_to'] ?? null),
            'product_types' => array_values(array_map('strval', (array)($filters['product_types'] ?? []))),
            'visibility' => array_values(array_map('strval', (array)($filters['visibility'] ?? []))),
            'brand' => $this->listToText($filters['brand'] ?? null),
            'sku_include' => $this->listToText($filters['sku_include'] ?? null),
            'sku_exclude' => $this->listToText($filters['sku_exclude'] ?? null),
        ];
        unset($data['filters']);

        $mappings = $this->decodeToArray($data['mappings'] ?? null);
        $data['mappings'] = $this->prepareMappingsForForm($mappings);

        return $data;
    }

    /**
     * Build filters JSON string from posted form data.
     *
     * @param array $data
     * @return string|null
     */
    public function extractFiltersJson(array $data): ?string
    {
        if (isset($data['filter']) && is_array($data['filter'])) {
            $filter = $data['filter'];
        } elseif (isset($data['filters']) && (is_array($data['filters']) || is_string($data['filters']))) {
            // Legacy JSON textarea / already-encoded payload.
            if (is_string($data['filters'])) {
                return $this->normalizeJsonString($data['filters']);
            }
            $filter = $this->normalizeFilterAliases($data['filters']);
        } else {
            $filter = [];
        }

        $payload = [
            'category_ids' => $this->toIntList($filter['category_ids'] ?? []),
            'stock_status' => (string)($filter['stock_status'] ?? 'all'),
            'price_from' => $this->toNullableFloat($filter['price_from'] ?? null),
            'price_to' => $this->toNullableFloat($filter['price_to'] ?? null),
            'product_types' => $this->toStringList($filter['product_types'] ?? []),
            'visibility' => $this->toIntList($filter['visibility'] ?? []),
            'brand' => $this->textToList($filter['brand'] ?? ''),
            'sku_include' => $this->textToList($filter['sku_include'] ?? ''),
            'sku_exclude' => $this->textToList($filter['sku_exclude'] ?? ''),
        ];

        if (!empty($filter['attributes']) && is_array($filter['attributes'])) {
            $payload['attributes'] = $filter['attributes'];
        }

        return $this->json->serialize($payload);
    }

    /**
     * Build mappings JSON string from posted form data.
     *
     * @param array $data
     * @return string|null
     */
    public function extractMappingsJson(array $data): ?string
    {
        $raw = $data['mappings'] ?? null;
        if ($raw === null || $raw === '') {
            return null;
        }

        if (is_string($raw)) {
            return $this->normalizeJsonString($raw);
        }

        if (!is_array($raw)) {
            return null;
        }

        $rows = [];
        $sort = 0;
        foreach ($raw as $row) {
            if (!is_array($row)) {
                continue;
            }
            $channelField = trim((string)($row['channel_field'] ?? ''));
            if ($channelField === '') {
                continue;
            }

            $staticValue = $row['static_value'] ?? null;
            if ($staticValue === '') {
                $staticValue = null;
            }

            $transform = trim((string)($row['transform'] ?? ''));
            $magentoAttribute = trim((string)($row['magento_attribute'] ?? ''));

            $rows[] = [
                'channel_field' => $channelField,
                'magento_attribute' => $magentoAttribute !== '' ? $magentoAttribute : null,
                'static_value' => $staticValue,
                'transform' => $transform !== '' ? $transform : null,
                'sort_order' => isset($row['sort_order']) && $row['sort_order'] !== ''
                    ? (int)$row['sort_order']
                    : $sort,
                'is_required' => !empty($row['is_required']) ? 1 : 0,
            ];
            $sort++;
        }

        if ($rows === []) {
            return null;
        }

        return $this->json->serialize($rows);
    }

    /**
     * @param mixed $value
     * @return array
     */
    private function decodeToArray(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (!is_string($value) || trim($value) === '') {
            return [];
        }
        try {
            $decoded = $this->json->unserialize($value);
            return is_array($decoded) ? $decoded : [];
        } catch (\InvalidArgumentException) {
            return [];
        }
    }

    /**
     * Map legacy demo keys onto the ProductFilter schema.
     *
     * @param array $filters
     * @return array
     */
    private function normalizeFilterAliases(array $filters): array
    {
        if (!isset($filters['category_ids']) && isset($filters['categories'])) {
            $filters['category_ids'] = $filters['categories'];
        }
        if (!isset($filters['stock_status']) && isset($filters['stock'])) {
            $filters['stock_status'] = $filters['stock'];
        }

        return $filters;
    }

    /**
     * @param array $mappings
     * @return array
     */
    private function prepareMappingsForForm(array $mappings): array
    {
        if ($mappings === []) {
            return [];
        }

        // Associative "field => ..." payloads are not supported in the grid.
        if ($this->isList($mappings) === false) {
            return [];
        }

        $rows = [];
        foreach (array_values($mappings) as $index => $row) {
            if (!is_array($row)) {
                continue;
            }
            $rows[(string)$index] = [
                'channel_field' => (string)($row['channel_field'] ?? ''),
                'magento_attribute' => (string)($row['magento_attribute'] ?? ''),
                'static_value' => $row['static_value'] !== null ? (string)$row['static_value'] : '',
                'transform' => (string)($row['transform'] ?? ''),
                'sort_order' => (string)($row['sort_order'] ?? $index),
                'is_required' => !empty($row['is_required']) ? '1' : '0',
            ];
        }

        return $rows;
    }

    /**
     * @param array $array
     * @return bool
     */
    private function isList(array $array): bool
    {
        if ($array === []) {
            return true;
        }
        return array_keys($array) === range(0, count($array) - 1);
    }

    /**
     * @param mixed $value
     * @return string
     */
    private function scalarOrEmpty(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        return (string)$value;
    }

    /**
     * @param mixed $value
     * @return string
     */
    private function listToText(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        if (!is_array($value)) {
            return (string)$value;
        }
        return implode("\n", array_map('strval', $value));
    }

    /**
     * @param mixed $value
     * @return array
     */
    private function textToList(mixed $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', array_map('strval', $value)), static fn($v) => $v !== ''));
        }
        $text = trim((string)$value);
        if ($text === '') {
            return [];
        }
        $parts = preg_split('/[\n,]+/', $text) ?: [];
        return array_values(array_filter(array_map('trim', $parts), static fn($v) => $v !== ''));
    }

    /**
     * @param mixed $value
     * @return array
     */
    private function toIntList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }
        return array_values(array_filter(array_map('intval', $value), static fn(int $v) => $v > 0));
    }

    /**
     * @param mixed $value
     * @return array
     */
    private function toStringList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }
        return array_values(array_filter(array_map('strval', $value), static fn(string $v) => $v !== ''));
    }

    /**
     * @param mixed $value
     * @return float|null
     */
    private function toNullableFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (float)$value;
    }

    /**
     * @param string $value
     * @return string|null
     */
    private function normalizeJsonString(string $value): ?string
    {
        $string = trim($value);
        if ($string === '') {
            return null;
        }
        $decoded = $this->json->unserialize($string);
        return $this->json->serialize($decoded);
    }
}
