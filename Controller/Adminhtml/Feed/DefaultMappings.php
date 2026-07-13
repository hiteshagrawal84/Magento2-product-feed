<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Feed;

use CreateswowTech\ProductFeed\Model\Template\ChannelFieldRegistry;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;

/**
 * AJAX: recommended mappings for the selected channel on the feed form.
 */
class DefaultMappings extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::feeds';

    /**
     * @param Context $context
     * @param JsonFactory $resultJsonFactory
     * @param ChannelFieldRegistry $channelFieldRegistry
     */
    public function __construct(
        Context $context,
        private readonly JsonFactory $resultJsonFactory,
        private readonly ChannelFieldRegistry $channelFieldRegistry
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute(): ResultInterface
    {
        $channel = trim((string)$this->getRequest()->getParam('channel', ''));
        $result = $this->resultJsonFactory->create();

        if ($channel === '') {
            return $result->setData([
                'success' => false,
                'message' => (string)__('Please select a channel first.'),
            ]);
        }

        $mappings = $this->channelFieldRegistry->getDefaultMappings($channel);
        $rows = [];
        foreach ($mappings as $index => $row) {
            $rows[] = [
                'channel_field' => (string)($row['channel_field'] ?? ''),
                'magento_attribute' => (string)($row['magento_attribute'] ?? ''),
                'static_value' => $row['static_value'] !== null ? (string)$row['static_value'] : '',
                'transform' => (string)($row['transform'] ?? ''),
                'sort_order' => (string)($row['sort_order'] ?? $index),
                'is_required' => !empty($row['is_required']) ? '1' : '0',
            ];
        }

        return $result->setData([
            'success' => true,
            'channel' => $channel,
            'mappings' => $rows,
        ]);
    }
}
