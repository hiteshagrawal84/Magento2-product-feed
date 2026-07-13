<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Feed\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

/**
 * Generate feed button.
 */
class GenerateButton extends GenericButton implements ButtonProviderInterface
{
    /**
     * @inheritDoc
     */
    public function getButtonData(): array
    {
        $feedId = $this->getFeedId();
        if (!$feedId) {
            return [];
        }

        return [
            'label' => __('Generate Feed'),
            'class' => 'generate',
            'on_click' => sprintf(
                "location.href = '%s';",
                $this->getUrl('*/*/generate', ['feed_id' => $feedId, 'back' => 'edit'])
            ),
            'sort_order' => 30,
        ];
    }
}
