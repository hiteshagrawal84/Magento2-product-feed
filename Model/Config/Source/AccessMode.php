<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Feed access mode options.
 */
class AccessMode implements OptionSourceInterface
{
    public const MODE_PUBLIC = 'public';
    public const MODE_TOKEN = 'token';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::MODE_PUBLIC, 'label' => __('Public')],
            ['value' => self::MODE_TOKEN, 'label' => __('Token Protected')],
        ];
    }
}
