<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Generator\Format;

/**
 * Feed format writer interface.
 */
interface WriterInterface
{
    /**
     * Open output stream / file and write header.
     *
     * @param string $filePath Absolute path
     * @param array $headers Channel field names
     * @param array $meta Optional metadata (channel, title, etc.)
     * @return void
     */
    public function open(string $filePath, array $headers, array $meta = []): void;

    /**
     * Write a single mapped product item.
     *
     * @param array $item
     * @return void
     */
    public function writeItem(array $item): void;

    /**
     * Finalize and close the feed file.
     *
     * @return void
     */
    public function close(): void;

    /**
     * Return supported format code (xml|csv|json|tsv).
     *
     * @return string
     */
    public function getFormat(): string;
}
