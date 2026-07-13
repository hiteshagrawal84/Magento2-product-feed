<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Test\Unit\Model\Mapping;

use CreateswowTech\ProductFeed\Model\Currency\CurrencyConverter;
use CreateswowTech\ProductFeed\Model\Mapping\AttributeMapper;
use Magento\Catalog\Model\Product;
use Magento\CatalogInventory\Api\Data\StockItemInterface;
use Magento\CatalogInventory\Api\StockRegistryInterface;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for AttributeMapper mapping and transforms.
 */
class AttributeMapperTest extends TestCase
{
    /**
     * @var CurrencyConverter&MockObject
     */
    private CurrencyConverter $currencyConverter;

    /**
     * @var StockRegistryInterface&MockObject
     */
    private StockRegistryInterface $stockRegistry;

    /**
     * @var StoreManagerInterface&MockObject
     */
    private StoreManagerInterface $storeManager;

    /**
     * @var AttributeMapper
     */
    private AttributeMapper $mapper;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->currencyConverter = $this->createMock(CurrencyConverter::class);
        $this->stockRegistry = $this->createMock(StockRegistryInterface::class);
        $this->storeManager = $this->createMock(StoreManagerInterface::class);

        $store = $this->createMock(StoreInterface::class);
        $store->method('getCurrentCurrencyCode')->willReturn('USD');
        $this->storeManager->method('getStore')->willReturn($store);

        $this->mapper = new AttributeMapper(
            $this->currencyConverter,
            $this->stockRegistry,
            $this->storeManager
        );
    }

    /**
     * @return Product&MockObject
     */
    private function createProductMock(): Product
    {
        $product = $this->getMockBuilder(Product::class)
            ->disableOriginalConstructor()
            ->onlyMethods([
                'getId',
                'getSku',
                'getName',
                'getPrice',
                'getSpecialPrice',
                'getProductUrl',
                'getTypeId',
                'getStoreId',
                'getData',
                'getAttributeText',
            ])
            ->getMock();

        $product->method('getId')->willReturn(42);
        $product->method('getSku')->willReturn('SKU-42');
        $product->method('getName')->willReturn('Demo Product');
        $product->method('getPrice')->willReturn(19.99);
        $product->method('getSpecialPrice')->willReturn(14.99);
        $product->method('getProductUrl')->willReturn('https://example.com/demo-product.html');
        $product->method('getTypeId')->willReturn('simple');
        $product->method('getStoreId')->willReturn(1);
        $product->method('getData')->willReturnCallback(static function (string $key) {
            return match ($key) {
                'description' => '<p>Nice &amp; soft</p>',
                'short_description' => 'Short',
                'manufacturer' => 'Acme',
                default => null,
            };
        });
        $product->method('getAttributeText')->willReturn(false);

        return $product;
    }

    /**
     * @return void
     */
    public function testMapBasicAttributesAndStaticValue(): void
    {
        $product = $this->createProductMock();
        $mappings = [
            [
                'channel_field' => 'id',
                'magento_attribute' => 'sku',
                'sort_order' => 0,
            ],
            [
                'channel_field' => 'title',
                'magento_attribute' => 'name',
                'sort_order' => 1,
            ],
            [
                'channel_field' => 'condition',
                'static_value' => 'new',
                'sort_order' => 2,
            ],
        ];

        $result = $this->mapper->map($product, $mappings);

        $this->assertSame('SKU-42', $result['id']);
        $this->assertSame('Demo Product', $result['title']);
        $this->assertSame('new', $result['condition']);
    }

    /**
     * @return void
     */
    public function testLowercaseAndUppercaseTransforms(): void
    {
        $product = $this->createProductMock();
        $mappings = [
            [
                'channel_field' => 'title_lower',
                'magento_attribute' => 'name',
                'transform' => 'lowercase',
                'sort_order' => 0,
            ],
            [
                'channel_field' => 'sku_upper',
                'magento_attribute' => 'sku',
                'transform' => 'uppercase',
                'sort_order' => 1,
            ],
        ];

        $result = $this->mapper->map($product, $mappings);

        $this->assertSame('demo product', $result['title_lower']);
        $this->assertSame('SKU-42', $result['sku_upper']);
    }

    /**
     * @return void
     */
    public function testStripHtmlTransform(): void
    {
        $product = $this->createProductMock();
        $mappings = [
            [
                'channel_field' => 'description',
                'magento_attribute' => 'description',
                'transform' => 'strip_html',
                'sort_order' => 0,
            ],
        ];

        $result = $this->mapper->map($product, $mappings);

        $this->assertSame('Nice & soft', $result['description']);
    }

    /**
     * @return void
     */
    public function testAvailabilityMapTransform(): void
    {
        $product = $this->createProductMock();
        $stockItem = $this->createMock(StockItemInterface::class);
        $stockItem->method('getIsInStock')->willReturn(true);
        $this->stockRegistry->method('getStockItem')->willReturn($stockItem);

        $mappings = [
            [
                'channel_field' => 'availability',
                'magento_attribute' => 'availability',
                'transform' => 'availability_map',
                'sort_order' => 0,
            ],
        ];

        $result = $this->mapper->map($product, $mappings);
        $this->assertSame('in_stock', $result['availability']);
    }

    /**
     * @return void
     */
    public function testPriceFormatTransformUsesCurrencyConverter(): void
    {
        $product = $this->createProductMock();

        $this->currencyConverter->expects($this->once())
            ->method('convert')
            ->with(19.99, 'EUR', 0.9, 1)
            ->willReturn(17.99);

        $this->currencyConverter->expects($this->once())
            ->method('format')
            ->with(17.99, 'EUR')
            ->willReturn('17.99 EUR');

        $mappings = [
            [
                'channel_field' => 'price',
                'magento_attribute' => 'price',
                'transform' => 'price_format',
                'sort_order' => 0,
            ],
        ];

        $result = $this->mapper->map(
            $product,
            $mappings,
            [
                'store_id' => 1,
                'currency_code' => 'EUR',
                'exchange_rate' => 0.9,
            ]
        );

        $this->assertSame('17.99 EUR', $result['price']);
    }

    /**
     * @return void
     */
    public function testItemGroupIdInjectedFromContext(): void
    {
        $product = $this->createProductMock();
        $result = $this->mapper->map(
            $product,
            [
                [
                    'channel_field' => 'id',
                    'magento_attribute' => 'sku',
                    'sort_order' => 0,
                ],
            ],
            ['item_group_id' => 'PARENT-1']
        );

        $this->assertSame('PARENT-1', $result['item_group_id']);
    }

    /**
     * @return void
     */
    public function testSortOrderIsRespected(): void
    {
        $product = $this->createProductMock();
        $mappings = [
            [
                'channel_field' => 'second',
                'static_value' => 'b',
                'sort_order' => 20,
            ],
            [
                'channel_field' => 'first',
                'static_value' => 'a',
                'sort_order' => 10,
            ],
        ];

        $result = $this->mapper->map($product, $mappings);
        $this->assertSame(['first', 'second'], array_keys($result));
    }

    /**
     * @return void
     */
    public function testEmptyChannelFieldIsSkipped(): void
    {
        $product = $this->createProductMock();
        $result = $this->mapper->map(
            $product,
            [
                [
                    'channel_field' => '',
                    'static_value' => 'x',
                    'sort_order' => 0,
                ],
                [
                    'channel_field' => 'ok',
                    'static_value' => 'y',
                    'sort_order' => 1,
                ],
            ]
        );

        $this->assertSame(['ok' => 'y'], $result);
    }
}
