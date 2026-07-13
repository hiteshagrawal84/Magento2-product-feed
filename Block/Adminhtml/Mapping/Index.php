<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Mapping;

use CreateswowTech\ProductFeed\Model\Config\Source\Channel;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * Attribute mapping helper page block.
 */
class Index extends Template
{
    /**
     * @param Context $context
     * @param Channel $channelSource
     * @param Json $json
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly Channel $channelSource,
        private readonly Json $json,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @return array
     */
    public function getChannelOptions(): array
    {
        return $this->channelSource->toOptionArray();
    }

    /**
     * @return string
     */
    public function getFieldsUrl(): string
    {
        return $this->getUrl('createswowtech_productfeed/mapping/fields');
    }

    /**
     * @return string
     */
    public function getChannelsJson(): string
    {
        return $this->json->serialize($this->getChannelOptions());
    }
}
