<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Feed;

use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Delete a single feed.
 */
class Delete extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::feeds_delete';

    /**
     * @param Context $context
     * @param FeedRepositoryInterface $feedRepository
     */
    public function __construct(
        Context $context,
        private readonly FeedRepositoryInterface $feedRepository
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute(): ResultInterface
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $feedId = (int)$this->getRequest()->getParam('feed_id');

        if (!$feedId) {
            $this->messageManager->addErrorMessage(__('We can\'t find a feed to delete.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            $this->feedRepository->deleteById($feedId);
            $this->messageManager->addSuccessMessage(__('The feed has been deleted.'));
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            return $resultRedirect->setPath('*/*/edit', ['feed_id' => $feedId]);
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage(__('Something went wrong while deleting the feed.'));
            return $resultRedirect->setPath('*/*/edit', ['feed_id' => $feedId]);
        }

        return $resultRedirect->setPath('*/*/');
    }
}
