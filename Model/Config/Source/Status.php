<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Feed status options.
 */
class Status implements OptionSourceInterface
{
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';
    public const ERROR = 'error';
    public const GENERATING = 'generating';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::ACTIVE, 'label' => __('Active')],
            ['value' => self::INACTIVE, 'label' => __('Inactive')],
            ['value' => self::ERROR, 'label' => __('Error')],
            ['value' => self::GENERATING, 'label' => __('Generating')],
        ];
    }
}
