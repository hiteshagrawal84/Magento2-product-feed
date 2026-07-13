<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller;

use Magento\Framework\App\ActionFactory;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\RouterInterface;

/**
 * Pretty URLs: /feed/google.xml → feed/feed/view/filename/google.xml
 */
class Router implements RouterInterface
{
    public function __construct(
        private readonly ActionFactory $actionFactory
    ) {
    }

    /**
     * @inheritDoc
     */
    public function match(RequestInterface $request): ?ActionInterface
    {
        $identifier = trim((string)$request->getPathInfo(), '/');
        if (!preg_match('#^feed/([A-Za-z0-9._-]+\.(xml|csv|json|tsv))$#', $identifier, $matches)) {
            return null;
        }

        $filename = $matches[1];
        $request->setModuleName('feed')
            ->setControllerName('feed')
            ->setActionName('view')
            ->setParam('filename', $filename);
        $request->setAlias(\Magento\Framework\Url::REWRITE_REQUEST_PATH_ALIAS, $identifier);

        return $this->actionFactory->create(\Magento\Framework\App\Action\Forward::class);
    }
}
