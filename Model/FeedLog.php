<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model;

use CreateswowTech\ProductFeed\Model\ResourceModel\FeedLog as FeedLogResource;
use Magento\Framework\Model\AbstractModel;

/**
 * Feed generation log entry.
 */
class FeedLog extends AbstractModel
{
    public const KEY_LOG_ID = 'log_id';
    public const KEY_FEED_ID = 'feed_id';
    public const KEY_LEVEL = 'level';
    public const KEY_MESSAGE = 'message';
    public const KEY_CONTEXT = 'context';
    public const KEY_CREATED_AT = 'created_at';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(FeedLogResource::class);
    }

    /**
     * @return int|null
     */
    public function getLogId(): ?int
    {
        $value = $this->getData(self::KEY_LOG_ID);
        return $value !== null ? (int)$value : null;
    }

    /**
     * @param int $logId
     * @return $this
     */
    public function setLogId(int $logId): self
    {
        return $this->setData(self::KEY_LOG_ID, $logId);
    }

    /**
     * @return int|null
     */
    public function getFeedId(): ?int
    {
        $value = $this->getData(self::KEY_FEED_ID);
        return $value !== null ? (int)$value : null;
    }

    /**
     * @param int $feedId
     * @return $this
     */
    public function setFeedId(int $feedId): self
    {
        return $this->setData(self::KEY_FEED_ID, $feedId);
    }

    /**
     * @return string|null
     */
    public function getLevel(): ?string
    {
        return $this->getData(self::KEY_LEVEL);
    }

    /**
     * @param string $level
     * @return $this
     */
    public function setLevel(string $level): self
    {
        return $this->setData(self::KEY_LEVEL, $level);
    }

    /**
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->getData(self::KEY_MESSAGE);
    }

    /**
     * @param string $message
     * @return $this
     */
    public function setMessage(string $message): self
    {
        return $this->setData(self::KEY_MESSAGE, $message);
    }

    /**
     * @return string|null
     */
    public function getContext(): ?string
    {
        return $this->getData(self::KEY_CONTEXT);
    }

    /**
     * @param string|null $context
     * @return $this
     */
    public function setContext(?string $context): self
    {
        return $this->setData(self::KEY_CONTEXT, $context);
    }

    /**
     * @return string|null
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::KEY_CREATED_AT);
    }
}
