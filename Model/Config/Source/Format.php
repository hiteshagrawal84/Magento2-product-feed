<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Feed output format options.
 */
class Format implements OptionSourceInterface
{
    public const XML = 'xml';
    public const CSV = 'csv';
    public const JSON = 'json';
    public const TSV = 'tsv';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::XML, 'label' => __('XML')],
            ['value' => self::CSV, 'label' => __('CSV')],
            ['value' => self::JSON, 'label' => __('JSON')],
            ['value' => self::TSV, 'label' => __('TSV')],
        ];
    }
}
