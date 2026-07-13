<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Controller\Feed;

use CreateswowTech\ProductFeed\Api\FeedRepositoryInterface;
use CreateswowTech\ProductFeed\Model\Config\Source\AccessMode;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\RawFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Filesystem;
use Magento\Framework\Filesystem\Driver\File as FileDriver;
use Psr\Log\LoggerInterface;

/**
 * Public frontend controller to serve generated feed files.
 */
class View implements HttpGetActionInterface
{
    /**
     * @param RequestInterface $request
     * @param FeedRepositoryInterface $feedRepository
     * @param RawFactory $rawFactory
     * @param Filesystem $filesystem
     * @param FileDriver $fileDriver
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly FeedRepositoryInterface $feedRepository,
        private readonly RawFactory $rawFactory,
        private readonly Filesystem $filesystem,
        private readonly FileDriver $fileDriver,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @inheritDoc
     */
    public function execute(): ResultInterface
    {
        $result = $this->rawFactory->create();
        $filename = (string)$this->request->getParam('filename', '');
        $filename = basename($filename);

        if ($filename === '' || $filename === '.' || $filename === '..') {
            return $result->setHttpResponseCode(404)->setContents('Feed not found.');
        }

        try {
            $feed = $this->feedRepository->getByFilename($filename);
        } catch (NoSuchEntityException) {
            return $result->setHttpResponseCode(404)->setContents('Feed not found.');
        }

        if ($feed->getAccessMode() === AccessMode::MODE_TOKEN) {
            $token = (string)$this->request->getParam('token', '');
            if ($token === '' || !hash_equals((string)$feed->getAccessToken(), $token)) {
                return $result->setHttpResponseCode(403)->setContents('Access denied.');
            }
        }

        $relativePath = $feed->getFilePath() ?: ('createswowtech/productfeed/' . $filename);
        $varDir = $this->filesystem->getDirectoryRead(DirectoryList::VAR_DIR);
        $absolutePath = $varDir->getAbsolutePath($relativePath);

        if (!$this->fileDriver->isExists($absolutePath) || !$this->fileDriver->isFile($absolutePath)) {
            return $result->setHttpResponseCode(404)->setContents('Feed file not generated yet.');
        }

        try {
            $contents = $this->fileDriver->fileGetContents($absolutePath);
            $feed->setViewCount($feed->getViewCount() + 1);
            $this->feedRepository->save($feed);
        } catch (\Throwable $e) {
            $this->logger->error('Unable to serve product feed: ' . $e->getMessage());
            return $result->setHttpResponseCode(500)->setContents('Unable to read feed file.');
        }

        $contentType = $this->resolveContentType((string)$feed->getFormat());
        $result->setHeader('Content-Type', $contentType, true);
        $result->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"', true);
        $result->setContents($contents);

        return $result;
    }

    /**
     * @param string $format
     * @return string
     */
    private function resolveContentType(string $format): string
    {
        return match (strtolower($format)) {
            'xml' => 'application/xml; charset=UTF-8',
            'json' => 'application/json; charset=UTF-8',
            'csv' => 'text/csv; charset=UTF-8',
            'tsv' => 'text/tab-separated-values; charset=UTF-8',
            default => 'application/octet-stream',
        };
    }
}
