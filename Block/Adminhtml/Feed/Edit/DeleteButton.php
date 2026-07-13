<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Feed\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

/**
 * Delete feed button.
 */
class DeleteButton extends GenericButton implements ButtonProviderInterface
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
            'label' => __('Delete Feed'),
            'class' => 'delete',
            'on_click' => sprintf(
                "deleteConfirm('%s', '%s', %s)",
                __('Are you sure you want to delete this feed?'),
                $this->getUrl('*/*/delete', ['feed_id' => $feedId]),
                json_encode(['data' => []])
            ),
            'sort_order' => 20,
        ];
    }
}
