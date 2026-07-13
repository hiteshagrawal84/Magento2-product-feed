<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Generator\Format;

use CreateswowTech\ProductFeed\Model\Config\Source\Format;
use Magento\Framework\Filesystem\Driver\File as FileDriver;

/**
 * TSV feed writer.
 */
class TsvWriter extends CsvWriter
{
    /**
     * @param FileDriver $fileDriver
     */
    public function __construct(FileDriver $fileDriver)
    {
        parent::__construct($fileDriver, "\t");
    }

    /**
     * @inheritDoc
     */
    public function getFormat(): string
    {
        return Format::TSV;
    }
}
