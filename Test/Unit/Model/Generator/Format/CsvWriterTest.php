<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Test\Unit\Model\Generator\Format;

use CreateswowTech\ProductFeed\Model\Config\Source\Format;
use CreateswowTech\ProductFeed\Model\Generator\Format\CsvWriter;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem\Driver\File as FileDriver;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for CsvWriter.
 */
class CsvWriterTest extends TestCase
{
    /**
     * @var string
     */
    private string $tempDir;

    /**
     * @var string
     */
    private string $filePath;

    /**
     * @var CsvWriter
     */
    private CsvWriter $writer;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/cw_productfeed_csv_' . uniqid('', true);
        $this->filePath = $this->tempDir . '/feed.csv';
        $this->writer = new CsvWriter(new FileDriver());
    }

    /**
     * @return void
     */
    protected function tearDown(): void
    {
        if (is_file($this->filePath)) {
            @unlink($this->filePath);
        }
        if (is_dir($this->tempDir)) {
            @rmdir($this->tempDir);
        }
    }

    /**
     * @return void
     */
    public function testGetFormatReturnsCsv(): void
    {
        $this->assertSame(Format::CSV, $this->writer->getFormat());
    }

    /**
     * @return void
     */
    public function testOpenWriteCloseProducesCsvFile(): void
    {
        $headers = ['id', 'title', 'price'];
        $this->writer->open($this->filePath, $headers, ['channel' => 'custom']);
        $this->writer->writeItem([
            'id' => 'SKU-1',
            'title' => 'Product One',
            'price' => '9.99 USD',
        ]);
        $this->writer->writeItem([
            'id' => 'SKU-2',
            'title' => 'Product, Two',
            'price' => '19.99 USD',
        ]);
        $this->writer->close();

        $this->assertFileExists($this->filePath);
        $contents = file_get_contents($this->filePath);
        $this->assertIsString($contents);
        $this->assertStringContainsString('id,title,price', $contents);
        $this->assertStringContainsString('SKU-1', $contents);
        $this->assertStringContainsString('Product One', $contents);
        $this->assertStringContainsString('SKU-2', $contents);
    }

    /**
     * @return void
     */
    public function testWriteItemBeforeOpenThrows(): void
    {
        $this->expectException(LocalizedException::class);
        $this->writer->writeItem(['id' => 'x']);
    }

    /**
     * @return void
     */
    public function testMissingFieldsBecomeEmptyStrings(): void
    {
        $this->writer->open($this->filePath, ['id', 'title']);
        $this->writer->writeItem(['id' => 'ONLY-ID']);
        $this->writer->close();

        $rows = array_map('str_getcsv', file($this->filePath) ?: []);
        $this->assertSame(['id', 'title'], $rows[0]);
        $this->assertSame(['ONLY-ID', ''], $rows[1]);
    }
}
