<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Generator\Format;

use CreateswowTech\ProductFeed\Model\Config\Source\Format;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Filesystem\Driver\File as FileDriver;

/**
 * CSV feed writer.
 */
class CsvWriter implements WriterInterface
{
    /**
     * @var resource|null
     */
    private $handle = null;

    /**
     * @var string[]
     */
    private array $headers = [];

    /**
     * @param FileDriver $fileDriver
     * @param string $delimiter
     */
    public function __construct(
        private readonly FileDriver $fileDriver,
        private readonly string $delimiter = ','
    ) {
    }

    /**
     * @inheritDoc
     */
    public function open(string $filePath, array $headers, array $meta = []): void
    {
        $directory = dirname($filePath);
        if (!$this->fileDriver->isDirectory($directory)) {
            $this->fileDriver->createDirectory($directory);
        }

        $this->handle = fopen($filePath, 'wb');
        if ($this->handle === false) {
            throw new LocalizedException(__('Unable to open feed file for writing: %1', $filePath));
        }

        $this->headers = array_values($headers);
        fputcsv($this->handle, $this->headers, $this->delimiter, '"', '\\');
    }

    /**
     * @inheritDoc
     */
    public function writeItem(array $item): void
    {
        if ($this->handle === null) {
            throw new LocalizedException(__('CSV writer is not open.'));
        }

        $row = [];
        foreach ($this->headers as $field) {
            $value = $item[$field] ?? '';
            $row[] = is_scalar($value) ? (string)$value : json_encode($value);
        }
        fputcsv($this->handle, $row, $this->delimiter, '"', '\\');
    }

    /**
     * @inheritDoc
     */
    public function close(): void
    {
        if ($this->handle !== null) {
            fclose($this->handle);
            $this->handle = null;
        }
    }

    /**
     * @inheritDoc
     */
    public function getFormat(): string
    {
        return Format::CSV;
    }
}
