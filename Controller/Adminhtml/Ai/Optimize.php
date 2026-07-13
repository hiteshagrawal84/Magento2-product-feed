<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Ai;

use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\Ai\FeedOptimizer;
use CreateswowTech\ProductFeed\Model\Config;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Optimize products for a selected feed via AI.
 */
class Optimize extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::ai';

    /**
     * @param Context $context
     * @param FeedRepositoryInterface $feedRepository
     * @param FeedOptimizer $feedOptimizer
     * @param ProductRepositoryInterface $productRepository
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param Config $config
     */
    public function __construct(
        Context $context,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly FeedOptimizer $feedOptimizer,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly Config $config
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
        $limit = max(1, min(50, (int)$this->getRequest()->getParam('limit', 10)));

        if (!$feedId) {
            $this->messageManager->addErrorMessage(__('Please select a feed.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            if (!$this->config->isAiEnabled()) {
                throw new LocalizedException(__('AI optimization is disabled. Enable it in configuration.'));
            }

            $feed = $this->feedRepository->getById($feedId);
            $criteria = $this->searchCriteriaBuilder
                ->setPageSize($limit)
                ->setCurrentPage(1)
                ->create();
            $products = $this->productRepository->getList($criteria)->getItems();

            if (!$products) {
                throw new LocalizedException(__('No products found to optimize.'));
            }

            $results = $this->feedOptimizer->optimizeProducts(
                array_values($products),
                (string)$feed->getChannel(),
                $feed->getStoreId()
            );

            $feed->setIsAiOptimized(true);
            $this->feedRepository->save($feed);

            $this->messageManager->addSuccessMessage(
                __('Optimized %1 product(s) for feed "%2".', count($results), $feed->getName())
            );
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Throwable $e) {
            $this->messageManager->addErrorMessage(__('AI optimization failed: %1', $e->getMessage()));
        }

        return $resultRedirect->setPath('*/*/');
    }
}
