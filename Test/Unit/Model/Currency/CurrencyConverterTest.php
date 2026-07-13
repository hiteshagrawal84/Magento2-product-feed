<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Test\Unit\Model\Currency;

use CreateswowTech\ProductFeed\Model\Currency\CurrencyConverter;
use Magento\Directory\Model\Currency;
use Magento\Directory\Model\CurrencyFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for CurrencyConverter.
 */
class CurrencyConverterTest extends TestCase
{
    /**
     * @var StoreManagerInterface&MockObject
     */
    private StoreManagerInterface $storeManager;

    /**
     * @var CurrencyFactory&MockObject
     */
    private CurrencyFactory $currencyFactory;

    /**
     * @var CurrencyConverter
     */
    private CurrencyConverter $converter;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->storeManager = $this->createMock(StoreManagerInterface::class);
        $this->currencyFactory = $this->createMock(CurrencyFactory::class);
        $this->converter = new CurrencyConverter($this->storeManager, $this->currencyFactory);
    }

    /**
     * @return void
     */
    public function testConvertUsesExplicitExchangeRate(): void
    {
        $result = $this->converter->convert(10.0, 'EUR', 0.85, 1);
        $this->assertSame(8.5, $result);
    }

    /**
     * @return void
     */
    public function testConvertReturnsRoundedAmountWhenNoTargetCurrency(): void
    {
        $result = $this->converter->convert(10.456, null, null, 1);
        $this->assertSame(10.46, $result);
    }

    /**
     * @return void
     */
    public function testConvertSameAsBaseCurrency(): void
    {
        $store = $this->createMock(StoreInterface::class);
        $store->method('getBaseCurrencyCode')->willReturn('USD');
        $this->storeManager->method('getStore')->with(1)->willReturn($store);

        $result = $this->converter->convert(12.345, 'USD', null, 1);
        $this->assertSame(12.35, $result);
    }

    /**
     * @return void
     */
    public function testConvertUsesMagentoRate(): void
    {
        $store = $this->createMock(StoreInterface::class);
        $store->method('getBaseCurrencyCode')->willReturn('USD');
        $this->storeManager->method('getStore')->willReturn($store);

        $currency = $this->createMock(Currency::class);
        $currency->expects($this->once())->method('load')->with('USD')->willReturnSelf();
        $currency->expects($this->once())->method('getRate')->with('EUR')->willReturn('0.9');
        $this->currencyFactory->method('create')->willReturn($currency);

        $result = $this->converter->convert(100.0, 'EUR', null, 1);
        $this->assertSame(90.0, $result);
    }

    /**
     * @return void
     */
    public function testConvertThrowsWhenRateMissing(): void
    {
        $store = $this->createMock(StoreInterface::class);
        $store->method('getBaseCurrencyCode')->willReturn('USD');
        $this->storeManager->method('getStore')->willReturn($store);

        $currency = $this->createMock(Currency::class);
        $currency->method('load')->willReturnSelf();
        $currency->method('getRate')->willReturn(0);
        $this->currencyFactory->method('create')->willReturn($currency);

        $this->expectException(LocalizedException::class);
        $this->converter->convert(10.0, 'JPY', null, 1);
    }

    /**
     * @return void
     */
    public function testFormatAppendsUppercaseCurrencyCode(): void
    {
        $this->assertSame('19.99 USD', $this->converter->format(19.99, 'usd'));
        $this->assertSame('10.00 EUR', $this->converter->format(10.0, 'EUR'));
    }

    /**
     * @return void
     */
    public function testZeroOrNegativeExchangeRateFallsThroughToStoreRates(): void
    {
        $store = $this->createMock(StoreInterface::class);
        $store->method('getBaseCurrencyCode')->willReturn('USD');
        $this->storeManager->method('getStore')->willReturn($store);

        $currency = $this->createMock(Currency::class);
        $currency->method('load')->willReturnSelf();
        $currency->method('getRate')->with('GBP')->willReturn('0.8');
        $this->currencyFactory->method('create')->willReturn($currency);

        $result = $this->converter->convert(50.0, 'GBP', 0.0, 1);
        $this->assertSame(40.0, $result);
    }
}
