<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Mapping;

use CreateswowTech\ProductFeed\Model\Template\ChannelFieldRegistry;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;

/**
 * AJAX: return channel field definitions for mapping UI.
 */
class Fields extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::mapping';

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
        $channel = (string)$this->getRequest()->getParam('channel', 'google_merchant');
        $fields = $this->channelFieldRegistry->getFields($channel);
        $mappings = $this->channelFieldRegistry->getDefaultMappings($channel);

        $result = $this->resultJsonFactory->create();
        return $result->setData([
            'success' => true,
            'channel' => $channel,
            'fields' => $fields,
            'default_mappings' => $mappings,
        ]);
    }
}
