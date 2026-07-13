<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Block\Adminhtml\Feed\Edit;

use Magento\Backend\Block\Widget\Context;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;

/**
 * Shared helpers for feed form buttons.
 */
class GenericButton
{
    /**
     * @param Context $context
     * @param Registry $registry
     */
    public function __construct(
        private readonly Context $context,
        private readonly Registry $registry
    ) {
    }

    /**
     * @return int|null
     */
    public function getFeedId(): ?int
    {
        $feed = $this->registry->registry('createswowtech_productfeed_feed');
        if ($feed && $feed->getFeedId()) {
            return (int)$feed->getFeedId();
        }

        return null;
    }

    /**
     * @param string $route
     * @param array $params
     * @return string
     */
    public function getUrl(string $route = '', array $params = []): string
    {
        return $this->context->getUrlBuilder()->getUrl($route, $params);
    }

    /**
     * @return UrlInterface
     */
    public function getUrlBuilder(): UrlInterface
    {
        return $this->context->getUrlBuilder();
    }
}
