<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Dashboard;

use CreateswowTech\ProductFeed\Controller\Adminhtml\AbstractAction;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;

/**
 * Product Feed dashboard.
 */
class Index extends AbstractAction implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::dashboard';

    /**
     * @inheritDoc
     */
    public function execute(): ResultInterface
    {
        return $this->createPage('Dashboard', 'CreateswowTech_ProductFeed::dashboard');
    }
}
