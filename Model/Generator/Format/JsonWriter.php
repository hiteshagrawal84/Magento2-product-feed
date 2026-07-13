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
 * JSON feed writer (array of product objects).
 */
class JsonWriter implements WriterInterface
{
    /**
     * @var resource|null
     */
    private $handle = null;

    /**
     * @var bool
     */
    private bool $isFirst = true;

    /**
     * @param FileDriver $fileDriver
     */
    public function __construct(
        private readonly FileDriver $fileDriver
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

        $this->isFirst = true;
        fwrite($this->handle, '{' . PHP_EOL);
        if (!empty($meta)) {
            fwrite(
                $this->handle,
                '  "meta": ' . json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ',' . PHP_EOL
            );
        }
        fwrite($this->handle, '  "products": [' . PHP_EOL);
    }

    /**
     * @inheritDoc
     */
    public function writeItem(array $item): void
    {
        if ($this->handle === null) {
            throw new LocalizedException(__('JSON writer is not open.'));
        }

        $json = json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new LocalizedException(__('Unable to encode product item as JSON.'));
        }

        if (!$this->isFirst) {
            fwrite($this->handle, ',' . PHP_EOL);
        }
        fwrite($this->handle, '    ' . $json);
        $this->isFirst = false;
    }

    /**
     * @inheritDoc
     */
    public function close(): void
    {
        if ($this->handle !== null) {
            fwrite($this->handle, PHP_EOL . '  ]' . PHP_EOL . '}' . PHP_EOL);
            fclose($this->handle);
            $this->handle = null;
        }
    }

    /**
     * @inheritDoc
     */
    public function getFormat(): string
    {
        return Format::JSON;
    }
}
