<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Test\Unit\Model\Config\Source;

use CreateswowTech\ProductFeed\Model\Config\Source\Channel;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for channel option source.
 */
class ChannelTest extends TestCase
{
    /**
     * @var Channel
     */
    private Channel $channel;

    /**
     * @return void
     */
    protected function setUp(): void
    {
        $this->channel = new Channel();
    }

    /**
     * @return void
     */
    public function testToOptionArrayReturnsExpectedChannels(): void
    {
        $options = $this->channel->toOptionArray();
        $this->assertNotEmpty($options);

        $values = array_column($options, 'value');
        $this->assertContains(Channel::GOOGLE_MERCHANT, $values);
        $this->assertContains(Channel::GOOGLE_SHOPPING_ADS, $values);
        $this->assertContains(Channel::GOOGLE_PMAX, $values);
        $this->assertContains(Channel::META_FACEBOOK, $values);
        $this->assertContains(Channel::INSTAGRAM, $values);
        $this->assertContains(Channel::BING, $values);
        $this->assertContains(Channel::AMAZON, $values);
        $this->assertContains(Channel::TIKTOK, $values);
        $this->assertContains(Channel::PINTEREST, $values);
        $this->assertContains(Channel::SNAPCHAT, $values);
        $this->assertContains(Channel::CHATGPT, $values);
        $this->assertContains(Channel::CUSTOM, $values);
        $this->assertCount(12, $values);
    }

    /**
     * @return void
     */
    public function testEachOptionHasValueAndLabel(): void
    {
        foreach ($this->channel->toOptionArray() as $option) {
            $this->assertArrayHasKey('value', $option);
            $this->assertArrayHasKey('label', $option);
            $this->assertIsString($option['value']);
            $this->assertNotSame('', $option['value']);
        }
    }

    /**
     * @return void
     */
    public function testConstantsMatchOptionValues(): void
    {
        $this->assertSame('google_merchant', Channel::GOOGLE_MERCHANT);
        $this->assertSame('meta_facebook', Channel::META_FACEBOOK);
        $this->assertSame('chatgpt', Channel::CHATGPT);
        $this->assertSame('custom', Channel::CUSTOM);
    }
}
