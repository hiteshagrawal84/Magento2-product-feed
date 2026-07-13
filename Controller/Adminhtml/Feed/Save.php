<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Adminhtml\Feed;

use CreateswowTech\ProductFeed\Api\Data\FeedInterface;
use CreateswowTech\ProductFeed\Api\Data\FeedInterfaceFactory;
use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\Config\Source\AccessMode;
use CreateswowTech\ProductFeed\Model\Feed\FormDataConverter;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Math\Random;

/**
 * Save feed form data.
 */
class Save extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'CreateswowTech_ProductFeed::feeds_save';

    /**
     * @param Context $context
     * @param FeedRepositoryInterface $feedRepository
     * @param FeedInterfaceFactory $feedFactory
     * @param DataPersistorInterface $dataPersistor
     * @param FormDataConverter $formDataConverter
     * @param Random $random
     */
    public function __construct(
        Context $context,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly FeedInterfaceFactory $feedFactory,
        private readonly DataPersistorInterface $dataPersistor,
        private readonly FormDataConverter $formDataConverter,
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
        $post = $this->getRequest()->getPostValue();

        if (!$post) {
            return $resultRedirect->setPath('*/*/');
        }

        $data = isset($post['data']) && is_array($post['data']) ? $post['data'] : $post;
        $feedId = (int)($data['feed_id'] ?? $this->getRequest()->getParam('feed_id'));

        try {
            if ($feedId) {
                $feed = $this->feedRepository->getById($feedId);
            } else {
                /** @var FeedInterface $feed */
                $feed = $this->feedFactory->create();
            }

            $this->hydrateFeed($feed, $data);
            $saved = $this->feedRepository->save($feed);
            $this->dataPersistor->clear('createswowtech_productfeed_feed');
            $this->messageManager->addSuccessMessage(__('The feed has been saved.'));

            if ($this->getRequest()->getParam('back')) {
                return $resultRedirect->setPath('*/*/edit', ['feed_id' => $saved->getFeedId()]);
            }

            return $resultRedirect->setPath('*/*/');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Throwable $e) {
            $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the feed.'));
        }

        $this->dataPersistor->set('createswowtech_productfeed_feed', $data);

        return $resultRedirect->setPath('*/*/edit', ['feed_id' => $feedId ?: null]);
    }

    /**
     * @param FeedInterface $feed
     * @param array $data
     * @return void
     * @throws LocalizedException
     */
    private function hydrateFeed(FeedInterface $feed, array $data): void
    {
        $name = trim((string)($data['name'] ?? ''));
        $filename = trim((string)($data['filename'] ?? ''));
        $channel = trim((string)($data['channel'] ?? ''));
        $format = trim((string)($data['format'] ?? 'xml'));

        if ($name === '' || $filename === '' || $channel === '') {
            throw new LocalizedException(__('Name, filename, and channel are required.'));
        }

        if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
            throw new LocalizedException(
                __('Filename may only contain letters, numbers, underscores, dashes, and dots.')
            );
        }

        try {
            $filters = $this->formDataConverter->extractFiltersJson($data);
            $mappings = $this->formDataConverter->extractMappingsJson($data);
        } catch (\InvalidArgumentException $e) {
            throw new LocalizedException(__('Invalid filter or mapping data.'), $e);
        }

        $accessMode = (string)($data['access_mode'] ?? AccessMode::MODE_PUBLIC);
        $accessToken = isset($data['access_token']) ? trim((string)$data['access_token']) : $feed->getAccessToken();

        if ($accessMode === AccessMode::MODE_TOKEN && ($accessToken === null || $accessToken === '')) {
            $accessToken = $this->random->getRandomString(32);
        }

        $feed->setName($name);
        $feed->setChannel($channel);
        $feed->setFormat($format);
        $feed->setStatus((string)($data['status'] ?? 'inactive'));
        $feed->setStoreId((int)($data['store_id'] ?? 0));
        $feed->setFilename($filename);
        $feed->setAccessMode($accessMode);
        $feed->setAccessToken($accessToken !== '' ? $accessToken : null);
        $feed->setSchedule((string)($data['schedule'] ?? 'manual'));
        $feed->setFilters($filters);
        $feed->setMappings($mappings);
        $feed->setCustomTemplate(
            isset($data['custom_template']) && $data['custom_template'] !== ''
                ? (string)$data['custom_template']
                : null
        );
        $feed->setCurrencyCode(
            isset($data['currency_code']) && $data['currency_code'] !== ''
                ? strtoupper((string)$data['currency_code'])
                : null
        );
        $feed->setExchangeRate(
            isset($data['exchange_rate']) && $data['exchange_rate'] !== ''
                ? (float)$data['exchange_rate']
                : 1.0
        );
        $feed->setIncludeVariations(!empty($data['include_variations']));
        $feed->setIsAiOptimized(!empty($data['is_ai_optimized']));
    }
}
