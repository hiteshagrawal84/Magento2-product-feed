<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace CreateswowTech\ProductFeed\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Feed channel options.
 */
class Channel implements OptionSourceInterface
{
    public const GOOGLE_MERCHANT = 'google_merchant';
    public const GOOGLE_SHOPPING_ADS = 'google_shopping_ads';
    public const GOOGLE_PMAX = 'google_pmax';
    public const META_FACEBOOK = 'meta_facebook';
    public const INSTAGRAM = 'instagram';
    public const BING = 'bing';
    public const AMAZON = 'amazon';
    public const TIKTOK = 'tiktok';
    public const PINTEREST = 'pinterest';
    public const SNAPCHAT = 'snapchat';
    public const CHATGPT = 'chatgpt';
    public const CUSTOM = 'custom';

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => self::GOOGLE_MERCHANT, 'label' => __('Google Merchant Center')],
            ['value' => self::GOOGLE_SHOPPING_ADS, 'label' => __('Google Shopping Ads')],
            ['value' => self::GOOGLE_PMAX, 'label' => __('Google Performance Max')],
            ['value' => self::META_FACEBOOK, 'label' => __('Meta / Facebook Catalog')],
            ['value' => self::INSTAGRAM, 'label' => __('Instagram Shopping')],
            ['value' => self::BING, 'label' => __('Microsoft Bing Merchant')],
            ['value' => self::AMAZON, 'label' => __('Amazon')],
            ['value' => self::TIKTOK, 'label' => __('TikTok Catalog')],
            ['value' => self::PINTEREST, 'label' => __('Pinterest Catalog')],
            ['value' => self::SNAPCHAT, 'label' => __('Snapchat Catalog')],
            ['value' => self::CHATGPT, 'label' => __('ChatGPT Shopping')],
            ['value' => self::CUSTOM, 'label' => __('Custom')],
        ];
    }
}
