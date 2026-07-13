<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Ai;

use CreateswowTech\ProductFeed\Model\Config;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed\CollectionFactory;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;

/**
 * AI settings overview block.
 */
class Index extends Template
{
    /**
     * @param Context $context
     * @param Config $config
     * @param CollectionFactory $feedCollectionFactory
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly Config $config,
        private readonly CollectionFactory $feedCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @return bool
     */
    public function isAiEnabled(): bool
    {
        return $this->config->isAiEnabled();
    }

    /**
     * @return string
     */
    public function getAiModel(): string
    {
        return $this->config->getAiModel();
    }

    /**
     * @return bool
     */
    public function hasApiKey(): bool
    {
        return $this->config->getAiApiKey() !== '';
    }

    /**
     * @return string
     */
    public function getConfigUrl(): string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'createswowtech_productfeed']);
    }

    /**
     * @return array
     */
    public function getFeeds(): array
    {
        return $this->feedCollectionFactory->create()->getItems();
    }

    /**
     * @return string
     */
    public function getOptimizeUrl(): string
    {
        return $this->getUrl('createswowtech_productfeed/ai/optimize');
    }

    /**
     * @return string
     */
    public function getFormKey(): string
    {
        return $this->formKey->getFormKey();
    }
}
