<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Feed schedule options.
 */
class Schedule implements OptionSourceInterface
{
    public const HOURLY = 'hourly';
    public const EVERY_6_HOURS = 'every_6_hours';
    public const DAILY = 'daily';
    public const WEEKLY = 'weekly';
    public const MANUAL = 'manual';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::HOURLY, 'label' => __('Hourly')],
            ['value' => self::EVERY_6_HOURS, 'label' => __('Every 6 Hours')],
            ['value' => self::DAILY, 'label' => __('Daily')],
            ['value' => self::WEEKLY, 'label' => __('Weekly')],
            ['value' => self::MANUAL, 'label' => __('Manual Only')],
        ];
    }
}
