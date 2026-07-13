=== Product Feed Manager ===
Contributors: CreateswowTech
Tags: magento2, product-feed, google-merchant, facebook-catalog, shopping-feed, chatgpt-shopping, amazon, tiktok, pinterest
Requires at least: Magento 2.4.6
Tested up to: Magento 2.4.8
Stable tag: 1.0.0
License: OSL-3.0
License URI: https://opensource.org/licenses/OSL-3.0

Universal Product Feed Manager for Magento 2 — generate and sync product feeds for Google, Meta, Bing, Amazon, TikTok, Pinterest, Snapchat, ChatGPT Shopping, and custom channels.

== Description ==

CreateswowTech Product Feed Manager helps Magento merchants publish accurate, channel-ready product feeds without leaving the Admin.

= Highlights =

* Channel templates for Google Merchant Center, Google Shopping Ads, Performance Max, Meta/Facebook, Instagram, Bing, Amazon, TikTok, Pinterest, Snapchat, ChatGPT Shopping, and Custom
* Output formats: XML, CSV, JSON, TSV
* Public or token-protected feed URLs (`/feed/feed/view/filename/google.xml?token=`)
* Cron scheduling: hourly, every 6 hours, daily, weekly, or manual
* Batch product processing for large catalogs
* Multi-currency conversion and channel price formatting
* Multi-language via Magento store views (native Magento alternative to WPML/Polylang)
* Optional OpenAI title and description optimization (API key stored encrypted)
* Attribute mapping with transforms (lowercase, uppercase, strip_html, availability_map, price_format)
* Admin dashboard, feed grid, scheduler, logs, and analytics
* Premium architecture stubs for Google Content API and Amazon SP-API sync (coming soon)

= Perfect for =

Merchants who need reliable shopping feeds across multiple marketplaces and ad platforms while staying inside Magento’s multi-store architecture.

== Installation ==

= Composer =

1. Run: `composer require createswowtech/module-product-feed`
2. Run: `bin/magento module:enable CreateswowTech_ProductFeed`
3. Run: `bin/magento setup:upgrade`
4. Run: `bin/magento setup:di:compile`
5. Run: `bin/magento cache:flush`

= Manual (app/code) =

1. Upload the module to `app/code/CreateswowTech/ProductFeed`
2. Run the same Magento CLI commands as above (enable, setup:upgrade, di:compile, cache:flush)

= After install =

1. Go to Stores → Configuration → CreateswowTech → Product Feed Manager
2. Enable the module and configure batch size, security defaults, and optional AI
3. Open Marketing / CreateswowTech → Product Feed Manager in the Admin menu
4. Create a feed, map attributes, generate, and copy the feed URL into your channel

== Frequently Asked Questions ==

= Does this work with Magento Open Source and Adobe Commerce? =

Yes. The module targets Magento 2.4.6+ on Open Source and Adobe Commerce.

= How do I get a multi-language feed? =

Create a Magento store view per language, translate catalog attributes at store-view scope, then create a feed bound to that store view. Magento store views replace WPML/Polylang-style plugins used on WordPress.

= How do token-protected feeds work? =

Set the feed access mode to Token Protected. Share the URL with `?token=YOUR_TOKEN`. Requests without a matching token receive HTTP 403.

= Example feed URL? =

`https://www.example.com/feed/feed/view/filename/google.xml?token=YOUR_ACCESS_TOKEN`

= Where are generated files stored? =

Under `var/createswowtech/productfeed/` on the Magento server.

= How often does cron regenerate feeds? =

The module cron job checks every 15 minutes. Each feed regenerates according to its own schedule (hourly, every 6 hours, daily, weekly, or manual).

= Is the OpenAI API key stored securely? =

Yes. The key uses Magento’s encrypted configuration backend and is decrypted at runtime via EncryptorInterface.

= What about Google Content API or Amazon SP-API push sync? =

File-based feeds are included in 1.0.0. Direct API push sync is reserved for a future Premium release; stubs and configuration toggles are already present.

= Can I extend channels or writers? =

Yes. Developers can extend ChannelFieldRegistry, implement WriterInterface, or decorate FeedGeneratorInterface. See docs/DEVELOPER.md.

== Changelog ==

= 1.0.0 =
* Initial release
* Multi-channel feed generation (Google, Meta, Bing, Amazon, TikTok, Pinterest, Snapchat, ChatGPT, Custom)
* XML / CSV / JSON / TSV writers
* Token-protected public feed URLs
* Cron scheduler and batch processing
* Multi-currency and multi-store view support
* Attribute mapping with transforms
* Optional OpenAI optimization
* Premium stubs for Google Content API and Amazon SP-API
* Unit tests and documentation package
