<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

/**
 * Base adminhtml action with shared ACL resource and page factory.
 */
abstract class AbstractAction extends Action
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::productfeed';

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        protected readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    /**
     * Create result page with menu and breadcrumbs.
     *
     * @param string $title
     * @param string $menuId
     * @return \Magento\Backend\Model\View\Result\Page
     */
    protected function createPage(string $title, string $menuId = 'CreateswowTech_ProductFeed::productfeed')
    {
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu($menuId);
        $resultPage->getConfig()->getTitle()->prepend(__($title));
        $resultPage->addBreadcrumb(__('Product Feed Manager'), __('Product Feed Manager'));
        $resultPage->addBreadcrumb(__($title), __($title));

        return $resultPage;
    }
}
