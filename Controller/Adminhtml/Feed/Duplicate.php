<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Feed;

use CreateswowTech\ProductFeed\Api\Data\FeedInterfaceFactory;
use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Math\Random;

/**
 * Duplicate an existing feed.
 */
class Duplicate extends Action implements HttpGetActionInterface, HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::feeds_save';

    /**
     * @param Context $context
     * @param FeedRepositoryInterface $feedRepository
     * @param FeedInterfaceFactory $feedFactory
     * @param Random $random
     */
    public function __construct(
        Context $context,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly FeedInterfaceFactory $feedFactory,
        private readonly Random $random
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
            $this->messageManager->addErrorMessage(__('Please select a feed to duplicate.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            $source = $this->feedRepository->getById($feedId);
            $copy = $this->feedFactory->create();
            $suffix = '_' . substr($this->random->getRandomString(6), 0, 6);
            $filename = preg_replace('/\.[^.]+$/', '', (string)$source->getFilename()) . $suffix;
            $ext = pathinfo((string)$source->getFilename(), PATHINFO_EXTENSION);
            if ($ext) {
                $filename .= '.' . $ext;
            }

            $copy->setName((string)$source->getName() . ' (Copy)');
            $copy->setChannel((string)$source->getChannel());
            $copy->setFormat((string)$source->getFormat());
            $copy->setStatus('inactive');
            $copy->setStoreId((int)$source->getStoreId());
            $copy->setFilename($filename);
            $copy->setAccessMode((string)$source->getAccessMode());
            $copy->setAccessToken($source->getAccessToken());
            $copy->setSchedule((string)$source->getSchedule());
            $copy->setFilters($source->getFilters());
            $copy->setMappings($source->getMappings());
            $copy->setCustomTemplate($source->getCustomTemplate());
            $copy->setCurrencyCode($source->getCurrencyCode());
            $copy->setExchangeRate($source->getExchangeRate());
            $copy->setIncludeVariations($source->getIncludeVariations());
            $copy->setIsAiOptimized(false);
            $copy->setProductCount(0);
            $copy->setViewCount(0);
            $copy->setErrorCount(0);
            $copy->setLastGeneratedAt(null);
            $copy->setLastError(null);
            $copy->setFilePath(null);

            $saved = $this->feedRepository->save($copy);
            $this->messageManager->addSuccessMessage(__('Feed duplicated successfully.'));

            return $resultRedirect->setPath('*/*/edit', ['feed_id' => $saved->getFeedId()]);
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage(__('Could not duplicate feed: %1', $e->getMessage()));
        }

        return $resultRedirect->setPath('*/*/');
    }
}
