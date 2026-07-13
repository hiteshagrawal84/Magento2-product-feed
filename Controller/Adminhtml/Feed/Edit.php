<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Feed;

use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Controller\Adminhtml\AbstractAction;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

/**
 * Feed edit/create form.
 */
class Edit extends AbstractAction implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::feeds';

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param FeedRepositoryInterface $feedRepository
     * @param Registry $registry
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly Registry $registry
    ) {
        parent::__construct($context, $resultPageFactory);
    }

    /**
     * @inheritDoc
     */
    public function execute(): ResultInterface
    {
        $feedId = (int)$this->getRequest()->getParam('feed_id');
        $title = 'New Feed';

        if ($feedId) {
            try {
                $feed = $this->feedRepository->getById($feedId);
                $this->registry->register('createswowtech_productfeed_feed', $feed);
                $title = (string)$feed->getName();
            } catch (NoSuchEntityException $e) {
                $this->messageManager->addErrorMessage(__('This feed no longer exists.'));
                return $this->resultRedirectFactory->create()->setPath('*/*/');
            }
        }

        $resultPage = $this->createPage($title, 'CreateswowTech_ProductFeed::feeds');
        $resultPage->getConfig()->getTitle()->prepend(
            $feedId ? __('Edit Feed: %1', $title) : __('New Feed')
        );

        return $resultPage;
    }
}
