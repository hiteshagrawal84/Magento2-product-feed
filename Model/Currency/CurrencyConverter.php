<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Currency;

use Magento\Directory\Model\CurrencyFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Converts product prices for feed output.
 */
class CurrencyConverter
{
    /**
     * @param StoreManagerInterface $storeManager
     * @param CurrencyFactory $currencyFactory
     */
    public function __construct(
        private readonly StoreManagerInterface $storeManager,
        private readonly CurrencyFactory $currencyFactory
    ) {
    }

    /**
     * Convert amount using feed exchange rate or Magento currency rates.
     *
     * @param float $amount
     * @param string|null $targetCurrency
     * @param float|null $exchangeRate
     * @param int|null $storeId
     * @return float
     * @throws LocalizedException
     */
    public function convert(
        float $amount,
        ?string $targetCurrency,
        ?float $exchangeRate = null,
        ?int $storeId = null
    ): float {
        if ($exchangeRate !== null && $exchangeRate > 0) {
            return round($amount * $exchangeRate, 2);
        }

        if ($targetCurrency === null || $targetCurrency === '') {
            return round($amount, 2);
        }

        $store = $this->storeManager->getStore($storeId);
        $baseCurrencyCode = $store->getBaseCurrencyCode();

        if (strcasecmp($baseCurrencyCode, $targetCurrency) === 0) {
            return round($amount, 2);
        }

        $baseCurrency = $this->currencyFactory->create()->load($baseCurrencyCode);
        $rate = (float)$baseCurrency->getRate($targetCurrency);

        if ($rate <= 0) {
            throw new LocalizedException(
                __('Currency rate from %1 to %2 is not available.', $baseCurrencyCode, $targetCurrency)
            );
        }

        return round($amount * $rate, 2);
    }

    /**
     * Format price with currency code for channel feeds (e.g. "19.99 USD").
     *
     * @param float $amount
     * @param string $currencyCode
     * @return string
     */
    public function format(float $amount, string $currencyCode): string
    {
        return number_format($amount, 2, '.', '') . ' ' . strtoupper($currencyCode);
    }
}
