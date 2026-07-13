<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Module configuration reader.
 */
class Config
{
    private const XML_PATH_ENABLED = 'createswowtech_productfeed/general/enabled';
    private const XML_PATH_BATCH_SIZE = 'createswowtech_productfeed/generation/batch_size';
    private const XML_PATH_DEFAULT_ACCESS_MODE = 'createswowtech_productfeed/security/default_access_mode';
    private const XML_PATH_AI_ENABLED = 'createswowtech_productfeed/ai/enabled';
    private const XML_PATH_AI_API_KEY = 'createswowtech_productfeed/ai/api_key';
    private const XML_PATH_AI_MODEL = 'createswowtech_productfeed/ai/model';
    private const XML_PATH_AI_TEMPERATURE = 'createswowtech_productfeed/ai/temperature';
    private const XML_PATH_AI_MAX_TOKENS = 'createswowtech_productfeed/ai/max_tokens';
    private const XML_PATH_DEFAULT_CURRENCY = 'createswowtech_productfeed/currency/default_currency';
    private const XML_PATH_GOOGLE_CONTENT_API = 'createswowtech_productfeed/advanced/google_content_api';
    private const XML_PATH_AMAZON_SP_API = 'createswowtech_productfeed/advanced/amazon_sp_api';

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param EncryptorInterface $encryptor
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly EncryptorInterface $encryptor
    ) {
    }

    /**
     * Check if module is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get generation batch size.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getBatchSize(?int $storeId = null): int
    {
        $value = (int)$this->scopeConfig->getValue(
            self::XML_PATH_BATCH_SIZE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return $value > 0 ? $value : 500;
    }

    /**
     * Get default access mode for new feeds.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getDefaultAccessMode(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            self::XML_PATH_DEFAULT_ACCESS_MODE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ) ?: 'public';
    }

    /**
     * Check if AI optimization is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isAiEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_AI_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get decrypted OpenAI API key.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getAiApiKey(?int $storeId = null): string
    {
        $encrypted = (string)$this->scopeConfig->getValue(
            self::XML_PATH_AI_API_KEY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        if ($encrypted === '') {
            return '';
        }

        try {
            return $this->encryptor->decrypt($encrypted);
        } catch (\Exception) {
            return $encrypted;
        }
    }

    /**
     * Get AI model identifier.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getAiModel(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            self::XML_PATH_AI_MODEL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ) ?: 'gpt-4o-mini';
    }

    /**
     * Get AI temperature.
     *
     * @param int|null $storeId
     * @return float
     */
    public function getAiTemperature(?int $storeId = null): float
    {
        return (float)$this->scopeConfig->getValue(
            self::XML_PATH_AI_TEMPERATURE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get AI max tokens.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getAiMaxTokens(?int $storeId = null): int
    {
        $value = (int)$this->scopeConfig->getValue(
            self::XML_PATH_AI_MAX_TOKENS,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        return $value > 0 ? $value : 500;
    }

    /**
     * Get default currency code override.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getDefaultCurrency(?int $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            self::XML_PATH_DEFAULT_CURRENCY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Check if Google Content API premium stub is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isGoogleContentApiEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_GOOGLE_CONTENT_API,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Check if Amazon SP-API premium stub is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isAmazonSpApiEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_AMAZON_SP_API,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
