<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model;

use CreateswowTech\ProductFeed\Api\Data\FeedInterface;
use CreateswowTech\ProductFeed\Api\Data\FeedInterfaceFactory;
use CreateswowTech\ProductFeed\Api\Data\FeedSearchResultsInterface;
use CreateswowTech\ProductFeed\Api\Data\FeedSearchResultsInterfaceFactory;
use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed as FeedResource;
use CreateswowTech\ProductFeed\Model\ResourceModel\Feed\CollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Feed repository.
 */
class FeedRepository implements FeedRepositoryInterface
{
    /**
     * @var FeedInterface[]
     */
    private array $instancesById = [];

    /**
     * @var FeedInterface[]
     */
    private array $instancesByFilename = [];

    /**
     * @param FeedResource $resource
     * @param FeedInterfaceFactory $feedFactory
     * @param CollectionFactory $collectionFactory
     * @param FeedSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        private readonly FeedResource $resource,
        private readonly FeedInterfaceFactory $feedFactory,
        private readonly CollectionFactory $collectionFactory,
        private readonly FeedSearchResultsInterfaceFactory $searchResultsFactory,
        private readonly CollectionProcessorInterface $collectionProcessor
    ) {
    }

    /**
     * @inheritDoc
     */
    public function save(FeedInterface $feed): FeedInterface
    {
        try {
            $this->resource->save($feed);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the feed: %1', $exception->getMessage()),
                $exception
            );
        }

        unset(
            $this->instancesById[$feed->getFeedId()],
            $this->instancesByFilename[(string)$feed->getFilename()]
        );

        return $this->getById((int)$feed->getFeedId());
    }

    /**
     * @inheritDoc
     */
    public function getById(int $feedId): FeedInterface
    {
        if (isset($this->instancesById[$feedId])) {
            return $this->instancesById[$feedId];
        }

        /** @var FeedInterface $feed */
        $feed = $this->feedFactory->create();
        $this->resource->load($feed, $feedId);

        if (!$feed->getFeedId()) {
            throw new NoSuchEntityException(__('Feed with id "%1" does not exist.', $feedId));
        }

        $this->instancesById[$feedId] = $feed;
        $this->instancesByFilename[(string)$feed->getFilename()] = $feed;

        return $feed;
    }

    /**
     * @inheritDoc
     */
    public function getByFilename(string $filename): FeedInterface
    {
        if (isset($this->instancesByFilename[$filename])) {
            return $this->instancesByFilename[$filename];
        }

        /** @var FeedInterface $feed */
        $feed = $this->feedFactory->create();
        $this->resource->load($feed, $filename, FeedInterface::KEY_FILENAME);

        if (!$feed->getFeedId()) {
            throw new NoSuchEntityException(__('Feed with filename "%1" does not exist.', $filename));
        }

        $this->instancesById[(int)$feed->getFeedId()] = $feed;
        $this->instancesByFilename[$filename] = $feed;

        return $feed;
    }

    /**
     * @inheritDoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria): FeedSearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        /** @var FeedSearchResultsInterface $searchResults */
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(FeedInterface $feed): bool
    {
        try {
            $feedId = (int)$feed->getFeedId();
            $filename = (string)$feed->getFilename();
            $this->resource->delete($feed);
            unset($this->instancesById[$feedId], $this->instancesByFilename[$filename]);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(
                __('Could not delete the feed: %1', $exception->getMessage()),
                $exception
            );
        }

        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById(int $feedId): bool
    {
        return $this->delete($this->getById($feedId));
    }
}
