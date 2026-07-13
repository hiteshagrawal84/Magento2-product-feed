<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Feed;

use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed\CollectionFactory;
use CreateswowTech\ProductFeed\Model\Template\ChannelFieldRegistry;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

/**
 * Feed form data provider.
 */
class DataProvider extends AbstractDataProvider
{
    /**
     * @var array
     */
    private array $loadedData = [];

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param RequestInterface $request
     * @param FeedRepositoryInterface $feedRepository
     * @param FormDataConverter $formDataConverter
     * @param ChannelFieldRegistry $channelFieldRegistry
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly DataPersistorInterface $dataPersistor,
        private readonly RequestInterface $request,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly FormDataConverter $formDataConverter,
        private readonly ChannelFieldRegistry $channelFieldRegistry,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * @inheritDoc
     */
    public function getData(): array
    {
        if (!empty($this->loadedData)) {
            return $this->loadedData;
        }

        $feedId = (int)$this->request->getParam($this->getRequestFieldName());
        if ($feedId) {
            try {
                $feed = $this->feedRepository->getById($feedId);
                $prepared = $this->formDataConverter->prepareFormData($feed->getData());
                $this->loadedData[$feedId] = $this->withDefaultMappings($prepared);
            } catch (\Exception) {
                // Fall through to empty form.
            }
        }

        $persisted = $this->dataPersistor->get('createswowtech_productfeed_feed');
        if (!empty($persisted)) {
            $id = (int)($persisted['feed_id'] ?? 0);
            // Persist already contains friendly filter/mappings structure from failed save.
            if (!isset($persisted['filter']) && (isset($persisted['filters']) || array_key_exists('mappings', $persisted))) {
                $persisted = $this->formDataConverter->prepareFormData($persisted);
            }
            $this->loadedData[$id] = $this->withDefaultMappings($persisted);
            $this->dataPersistor->clear('createswowtech_productfeed_feed');
        }

        if ($this->loadedData === []) {
            $this->loadedData[''] = $this->withDefaultMappings(
                $this->formDataConverter->prepareFormData([])
            );
        }

        return $this->loadedData;
    }

    /**
     * Prefill recommended mappings when the feed has none saved yet.
     *
     * @param array $data
     * @return array
     */
    private function withDefaultMappings(array $data): array
    {
        if (!empty($data['mappings'])) {
            return $data;
        }

        $channel = (string)($data['channel'] ?? '');
        if ($channel === '') {
            return $data;
        }

        $defaults = [
            'mappings' => $this->channelFieldRegistry->getDefaultMappings($channel),
        ];
        $prepared = $this->formDataConverter->prepareFormData($defaults);
        $data['mappings'] = $prepared['mappings'];

        return $data;
    }
}
