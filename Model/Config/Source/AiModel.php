<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * AI model options.
 */
class AiModel implements OptionSourceInterface
{
    public const GPT_5_MINI = 'gpt-5-mini';
    public const GPT_4_1_MINI = 'gpt-4.1-mini';
    public const GPT_4O_MINI = 'gpt-4o-mini';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::GPT_5_MINI, 'label' => __('GPT-5 Mini')],
            ['value' => self::GPT_4_1_MINI, 'label' => __('GPT-4.1 Mini')],
            ['value' => self::GPT_4O_MINI, 'label' => __('GPT-4o Mini')],
        ];
    }
}
