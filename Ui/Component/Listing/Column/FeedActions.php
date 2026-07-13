<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

/**
 * Feed listing action column.
 */
class FeedActions extends Column
{
    private const URL_PATH_EDIT = 'createswowtech_productfeed/feed/edit';
    private const URL_PATH_DELETE = 'createswowtech_productfeed/feed/delete';
    private const URL_PATH_GENERATE = 'createswowtech_productfeed/feed/generate';
    private const URL_PATH_DUPLICATE = 'createswowtech_productfeed/feed/duplicate';

    /**
     * @param ContextInterface $context
     * @param UiComponentFactory $uiComponentFactory
     * @param UrlInterface $urlBuilder
     * @param array $components
     * @param array $data
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * @inheritDoc
     */
    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        foreach ($dataSource['data']['items'] as &$item) {
            if (!isset($item['feed_id'])) {
                continue;
            }

            $id = (int)$item['feed_id'];
            $name = $this->getData('name');
            $item[$name] = [
                'edit' => [
                    'href' => $this->urlBuilder->getUrl(self::URL_PATH_EDIT, ['feed_id' => $id]),
                    'label' => __('Edit'),
                ],
                'generate' => [
                    'href' => $this->urlBuilder->getUrl(self::URL_PATH_GENERATE, ['feed_id' => $id]),
                    'label' => __('Generate'),
                ],
                'duplicate' => [
                    'href' => $this->urlBuilder->getUrl(self::URL_PATH_DUPLICATE, ['feed_id' => $id]),
                    'label' => __('Duplicate'),
                ],
                'delete' => [
                    'href' => $this->urlBuilder->getUrl(self::URL_PATH_DELETE, ['feed_id' => $id]),
                    'label' => __('Delete'),
                    'confirm' => [
                        'title' => __('Delete Feed'),
                        'message' => __('Are you sure you want to delete this feed?'),
                    ],
                    'post' => true,
                ],
            ];
        }

        return $dataSource;
    }
}
