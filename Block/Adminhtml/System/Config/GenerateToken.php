<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Math\Random;

/**
 * Optional admin config button helper for generating a sample token.
 */
class GenerateToken extends Field
{
    /**
     * @var string
     */
    protected $_template = 'CreateswowTech_ProductFeed::system/config/generate_token.phtml';

    /**
     * @param Context $context
     * @param Random $random
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly Random $random,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @inheritDoc
     */
    protected function _getElementHtml(AbstractElement $element): string
    {
        return $this->_toHtml();
    }

    /**
     * @return string
     */
    public function getSampleToken(): string
    {
        return $this->random->getRandomString(32);
    }

    /**
     * @return string
     */
    public function getButtonHtml(): string
    {
        $button = $this->getLayout()->createBlock(\Magento\Backend\Block\Widget\Button::class)
            ->setData([
                'id' => 'cwt_generate_token_btn',
                'label' => __('Generate Sample Token'),
                'onclick' => "prompt('Sample access token (copy into feed settings):', '{$this->getSampleToken()}');",
            ]);

        return $button->toHtml();
    }
}
