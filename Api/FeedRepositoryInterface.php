<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Api;

use CreateswowTech\ProductFeed\Api\Data\FeedInterface;
use CreateswowTech\ProductFeed\Api\Data\FeedSearchResultsInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Feed repository interface.
 */
interface FeedRepositoryInterface
{
    /**
     * @param FeedInterface $feed
     * @return FeedInterface
     * @throws CouldNotSaveException
     */
    public function save(FeedInterface $feed): FeedInterface;

    /**
     * @param int $feedId
     * @return FeedInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $feedId): FeedInterface;

    /**
     * @param string $filename
     * @return FeedInterface
     * @throws NoSuchEntityException
     */
    public function getByFilename(string $filename): FeedInterface;

    /**
     * @param SearchCriteriaInterface $searchCriteria
     * @return FeedSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): FeedSearchResultsInterface;

    /**
     * @param FeedInterface $feed
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(FeedInterface $feed): bool;

    /**
     * @param int $feedId
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById(int $feedId): bool;
}
