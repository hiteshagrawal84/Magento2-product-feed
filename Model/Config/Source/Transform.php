<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Attribute mapping transform options.
 */
class Transform implements OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => '', 'label' => __('None')],
            ['value' => 'strip_html', 'label' => __('Strip HTML')],
            ['value' => 'lowercase', 'label' => __('Lowercase')],
            ['value' => 'uppercase', 'label' => __('Uppercase')],
            ['value' => 'availability_map', 'label' => __('Availability Map')],
            ['value' => 'price_format', 'label' => __('Price Format')],
        ];
    }
}
