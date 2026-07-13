<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Feed;

use CreateswowTech\ProductFeed\Api\FeedGeneratorInterface;
use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Manually generate a feed file.
 */
class Generate extends Action implements HttpGetActionInterface, HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::feeds_generate';

    /**
     * @param Context $context
     * @param FeedRepositoryInterface $feedRepository
     * @param FeedGeneratorInterface $feedGenerator
     */
    public function __construct(
        Context $context,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly FeedGeneratorInterface $feedGenerator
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
            $this->messageManager->addErrorMessage(__('Please select a feed to generate.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            $feed = $this->feedRepository->getById($feedId);
            $generated = $this->feedGenerator->generate($feed);
            $this->messageManager->addSuccessMessage(
                __(
                    'Feed "%1" generated successfully (%2 products).',
                    $generated->getName(),
                    $generated->getProductCount()
                )
            );
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage(__('Feed generation failed: %1', $e->getMessage()));
        }

        $back = $this->getRequest()->getParam('back');
        if ($back === 'edit') {
            return $resultRedirect->setPath('*/*/edit', ['feed_id' => $feedId]);
        }

        return $resultRedirect->setPath('*/*/');
    }
}
