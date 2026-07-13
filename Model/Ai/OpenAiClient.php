<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Ai;

use CreateswowTech\ProductFeed\Model\Config;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\HTTP\Client\Curl;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * OpenAI chat completions client.
 */
class OpenAiClient
{
    private const API_URL = 'https://api.openai.com/v1/chat/completions';

    /**
     * @param Config $config
     * @param Curl $curl
     * @param Json $json
     */
    public function __construct(
        private readonly Config $config,
        private readonly Curl $curl,
        private readonly Json $json
    ) {
    }

    /**
     * Send chat completion request and return assistant content.
     *
     * @param array $messages
     * @param int|null $storeId
     * @param array $options Optional overrides: model, temperature, max_tokens
     * @return string
     * @throws LocalizedException
     */
    public function chat(array $messages, ?int $storeId = null, array $options = []): string
    {
        $apiKey = $this->config->getAiApiKey($storeId);
        if ($apiKey === '') {
            throw new LocalizedException(__('OpenAI API key is not configured.'));
        }

        $payload = [
            'model' => $options['model'] ?? $this->config->getAiModel($storeId),
            'messages' => $messages,
            'temperature' => (float)($options['temperature'] ?? $this->config->getAiTemperature($storeId)),
            'max_tokens' => (int)($options['max_tokens'] ?? $this->config->getAiMaxTokens($storeId)),
        ];

        $this->curl->setHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $apiKey,
        ]);
        $this->curl->setTimeout(60);
        $this->curl->post(self::API_URL, $this->json->serialize($payload));

        $status = $this->curl->getStatus();
        $body = $this->curl->getBody();

        if ($status < 200 || $status >= 300) {
            throw new LocalizedException(
                __('OpenAI API request failed with status %1: %2', $status, $body)
            );
        }

        try {
            $response = $this->json->unserialize($body);
        } catch (\InvalidArgumentException $e) {
            throw new LocalizedException(__('Invalid OpenAI API response.'), $e);
        }

        $content = $response['choices'][0]['message']['content'] ?? null;
        if (!is_string($content) || $content === '') {
            throw new LocalizedException(__('OpenAI API returned an empty completion.'));
        }

        return trim($content);
    }
}
