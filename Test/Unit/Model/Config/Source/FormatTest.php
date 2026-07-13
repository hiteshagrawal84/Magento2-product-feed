<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Test\Unit\Model\Config\Source;

use CreateswowTech\ProductFeed\Model\Config\Source\Format;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for format option source.
 */
class FormatTest extends TestCase
{
    /**
     * @var Format
     */
    private Format $format;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->format = new Format();
    }

    /**
     * @return void
     */
    public function testToOptionArrayReturnsXmlCsvJsonTsv(): void
    {
        $options = $this->format->toOptionArray();
        $values = array_column($options, 'value');

        $this->assertSame(
            [Format::XML, Format::CSV, Format::JSON, Format::TSV],
            $values
        );
    }

    /**
     * @return void
     */
    public function testConstants(): void
    {
        $this->assertSame('xml', Format::XML);
        $this->assertSame('csv', Format::CSV);
        $this->assertSame('json', Format::JSON);
        $this->assertSame('tsv', Format::TSV);
    }

    /**
     * @return void
     */
    public function testEachOptionHasLabel(): void
    {
        foreach ($this->format->toOptionArray() as $option) {
            $this->assertArrayHasKey('label', $option);
            $this->assertNotEmpty((string)$option['label']);
        }
    }
}
