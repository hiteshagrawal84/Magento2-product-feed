<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Scheduler;

use CreateswowTech\ProductFeed\Controller\Adminhtml\AbstractAction;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;

/**
 * Scheduled feeds overview.
 */
class Index extends AbstractAction implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::scheduler';

    /**
     * @inheritDoc
     */
    public function execute(): ResultInterface
    {
        return $this->createPage('Scheduler', 'CreateswowTech_ProductFeed::scheduler');
    }
}
