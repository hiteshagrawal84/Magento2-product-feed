<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Generator\Format;

use Magento\Framework\Exception\LocalizedException;

/**
 * Resolves format writers by format code.
 */
class WriterPool
{
    /**
     * @param WriterInterface[] $writers
     */
    public function __construct(
        private readonly array $writers = []
    ) {
    }

    /**
     * Get writer for format.
     *
     * @param string $format
     * @return WriterInterface
     * @throws LocalizedException
     */
    public function get(string $format): WriterInterface
    {
        $format = strtolower($format);
        if (!isset($this->writers[$format])) {
            throw new LocalizedException(__('Unsupported feed format: %1', $format));
        }

        $writer = $this->writers[$format];
        if (!$writer instanceof WriterInterface) {
            throw new LocalizedException(__('Invalid writer configured for format: %1', $format));
        }

        return $writer;
    }
}
