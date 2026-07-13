<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Ai;

use CreateswowTech\ProductFeed\Model\Config;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * AI-powered feed title/description/keyword optimizer.
 */
class FeedOptimizer
{
    /**
     * @param OpenAiClient $openAiClient
     * @param Config $config
     * @param Json $json
     */
    public function __construct(
        private readonly OpenAiClient $openAiClient,
        private readonly Config $config,
        private readonly Json $json
    ) {
    }

    /**
     * Optimize product content for a shopping channel.
     *
     * @param ProductInterface $product
     * @param string $channel
     * @param int|null $storeId
     * @return array{title: string, description: string, keywords: string[]}
     * @throws LocalizedException
     */
    public function optimizeProduct(ProductInterface $product, string $channel, ?int $storeId = null): array
    {
        if (!$this->config->isAiEnabled($storeId)) {
            throw new LocalizedException(__('AI optimization is disabled.'));
        }

        $prompt = sprintf(
            "Optimize this Magento product for the \"%s\" shopping feed channel.\n" .
            "Return ONLY valid JSON with keys: title, description, keywords (array of strings).\n" .
            "Keep title under 150 characters. Description under 5000 characters, plain text, no HTML.\n" .
            "SKU: %s\nName: %s\nShort description: %s\nDescription: %s\n",
            $channel,
            $product->getSku(),
            (string)$product->getName(),
            strip_tags((string)$product->getData('short_description')),
            strip_tags((string)$product->getData('description'))
        );

        $content = $this->openAiClient->chat(
            [
                [
                    'role' => 'system',
                    'content' => 'You are an ecommerce product feed optimization expert.',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            $storeId
        );

        $content = preg_replace('/^```(?:json)?\s*|\s*```$/', '', trim($content)) ?? $content;

        try {
            $decoded = $this->json->unserialize($content);
        } catch (\InvalidArgumentException $e) {
            throw new LocalizedException(__('AI optimizer returned invalid JSON.'), $e);
        }

        return [
            'title' => (string)($decoded['title'] ?? $product->getName()),
            'description' => (string)($decoded['description'] ?? strip_tags((string)$product->getData('description'))),
            'keywords' => array_values(array_map('strval', (array)($decoded['keywords'] ?? []))),
        ];
    }

    /**
     * Optimize a batch of products.
     *
     * @param ProductInterface[] $products
     * @param string $channel
     * @param int|null $storeId
     * @return array<string, array{title: string, description: string, keywords: string[]}>
     */
    public function optimizeProducts(array $products, string $channel, ?int $storeId = null): array
    {
        $results = [];
        foreach ($products as $product) {
            try {
                $results[$product->getSku()] = $this->optimizeProduct($product, $channel, $storeId);
            } catch (LocalizedException) {
                $results[$product->getSku()] = [
                    'title' => (string)$product->getName(),
                    'description' => strip_tags((string)$product->getData('description')),
                    'keywords' => [],
                ];
            }
        }

        return $results;
    }
}
