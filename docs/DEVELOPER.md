# Developer Guide

**Module:** `CreateswowTech_ProductFeed`  
**Namespace:** `CreateswowTech\ProductFeed`  
**Version:** 1.0.0

## Architecture overview

```
Admin UI / Cron / CLI
        │
        ▼
FeedRepository (Api\FeedRepositoryInterface)
        │
        ▼
FeedGenerator (Api\FeedGeneratorInterface)
        │
        ├─ ProductFilter          → collection constraints
        ├─ ChannelFieldRegistry   → default channel fields / mappings
        ├─ AttributeMapper        → product → channel row
        ├─ CurrencyConverter      → price convert + format
        ├─ WriterPool             → Xml|Csv|Json|Tsv writers
        └─ Optional AI (OpenAiClient / FeedOptimizer)

Frontend: Controller\Feed\View  → serves var/createswowtech/productfeed/{filename}
Premium:  Api\PremiumSyncInterface → stubs (Google Content API, Amazon SP-API)
```

### Key packages

| Path | Role |
|------|------|
| `Api/` | Service contracts (`FeedRepositoryInterface`, `FeedGeneratorInterface`, `PremiumSyncInterface`, data interfaces) |
| `Model/` | Feed entity, config, mapping, currency, AI, generators, premium stubs |
| `Model/Generator/Format/` | `WriterInterface` implementations + `WriterPool` |
| `Model/Template/ChannelFieldRegistry.php` | Channel field definitions |
| `Controller/Feed/View.php` | Public feed delivery + token check |
| `Cron/GenerateScheduledFeeds.php` | Scheduled generation |
| `etc/di.xml` | Preferences and writer pool injection |

Generation writes files under `var/createswowtech/productfeed/` and updates feed metadata (product count, errors, last generated).

---

## Extension points

### 1. `ChannelFieldRegistry`

Class: `CreateswowTech\ProductFeed\Model\Template\ChannelFieldRegistry`

- `getFields(string $channel): array` — field definitions (`code`, `label`, `suggested_attribute`, `required`, `transform`, `static_value`)
- `getDefaultMappings(string $channel): array` — ready-to-store mapping rows
- `getAll(): array` — full channel map

**How to extend**

Prefer a **preference** or a **Plugin** (`afterGetFields` / `afterGetAll`) via `etc/di.xml`:

```xml
<type name="CreateswowTech\ProductFeed\Model\Template\ChannelFieldRegistry">
    <plugin name="vendor_custom_channel_fields"
            type="Vendor\Module\Plugin\ChannelFieldRegistryPlugin"/>
</type>
```

Add a new channel constant in your module (or decorate `Model\Config\Source\Channel`) and return additional field arrays from the plugin.

### 2. `WriterInterface`

Interface: `CreateswowTech\ProductFeed\Model\Generator\Format\WriterInterface`

Methods:

- `open(string $filePath, array $headers, array $meta = []): void`
- `writeItem(array $item): void`
- `close(): void`
- `getFormat(): string`

Built-in writers: `XmlWriter`, `CsvWriter`, `JsonWriter`, `TsvWriter`.

**Register a custom writer** in `etc/di.xml`:

```xml
<type name="CreateswowTech\ProductFeed\Model\Generator\Format\WriterPool">
    <arguments>
        <argument name="writers" xsi:type="array">
            <item name="xml" xsi:type="object">CreateswowTech\ProductFeed\Model\Generator\Format\XmlWriter</item>
            <item name="csv" xsi:type="object">CreateswowTech\ProductFeed\Model\Generator\Format\CsvWriter</item>
            <item name="json" xsi:type="object">CreateswowTech\ProductFeed\Model\Generator\Format\JsonWriter</item>
            <item name="tsv" xsi:type="object">CreateswowTech\ProductFeed\Model\Generator\Format\TsvWriter</item>
            <item name="ndjson" xsi:type="object">Vendor\Module\Model\Format\NdjsonWriter</item>
        </argument>
    </arguments>
</type>
```

Also add the format option in `Model\Config\Source\Format` (preference/plugin) if it should appear in Admin.

### 3. `FeedGeneratorInterface`

Interface: `CreateswowTech\ProductFeed\Api\FeedGeneratorInterface`

```php
public function generate(FeedInterface $feed): FeedInterface;
```

Default implementation: `Model\Generator\FeedGenerator`.

**Extend via:**

- Plugin around/after `generate` for analytics hooks, CDN upload, Slack notify
- Preference for a fully custom generator
- Decorate `AttributeMapper` for custom transforms

Example plugin:

```xml
<type name="CreateswowTech\ProductFeed\Api\FeedGeneratorInterface">
    <plugin name="vendor_after_generate"
            type="Vendor\Module\Plugin\FeedGeneratorPlugin"/>
</type>
```

---

## Attribute mapping & transforms

`AttributeMapper::map($product, $mappings, $context)` supports context keys:

- `store_id`, `currency_code`, `exchange_rate`
- `parent_sku`, `item_group_id`, `unique_id`

Transforms: `lowercase`, `uppercase`, `strip_html`, `availability_map`, `price_format`.

To add a transform, plugin `AttributeMapper` or prefer a subclass that extends `applyTransform` (make the method protected via preference if you fork).

---

## Premium sync architecture

### Contract

`Api\PremiumSyncInterface`:

```php
public function syncFeed(\CreateswowTech\ProductFeed\Api\Data\FeedInterface $feed): void;
```

### Stubs (v1.0.0)

| Class | Purpose |
|-------|---------|
| `Model\Premium\GoogleContentApiStub` | Placeholder for Google Content API product insert/update |
| `Model\Premium\AmazonSpApiStub` | Placeholder for Amazon Selling Partner API listings sync |

Both throw:

```text
LocalizedException('Premium feature — Google Content API sync coming soon.')
```

or the Amazon equivalent message.

DI preferences (see `etc/di.xml`) can point `PremiumSyncInterface` at the Google stub by default; a virtual type or config-based proxy can switch to Amazon later.

### Future Premium behavior (planned)

**Google Content API**

- OAuth / service account credentials in encrypted config
- Push mapped products to Merchant Center instead of (or in addition to) file feeds
- Batch insert / custombatch APIs
- Status polling and error mapping into Analytics

**Amazon SP-API**

- LWA credentials + SP-API roles
- Listings Items API or Feeds API for catalog upload
- Marketplace ID / seller ID configuration
- Acknowledgement document parsing

The Admin **Advanced / Premium Integrations** toggles (`google_content_api`, `amazon_sp_api`) gate UI and future runtime checks via `Model\Config`.

---

## Configuration paths

Prefix: `createswowtech_productfeed`

| Path | Description |
|------|-------------|
| `general/enabled` | Module enable |
| `generation/batch_size` | Batch size |
| `security/default_access_mode` | public \| token |
| `ai/*` | AI enable, encrypted api_key, model, temperature, max_tokens |
| `currency/default_currency` | Override |
| `advanced/google_content_api` | Premium stub flag |
| `advanced/amazon_sp_api` | Premium stub flag |

Reader: `CreateswowTech\ProductFeed\Model\Config`.

---

## Frontend route

- Front name: `feed`
- Action: `feed/view`
- Params: `filename`, optional `token`

Controller validates token with `hash_equals` when access mode is `token`.

---

## Testing

Unit tests live under `Test/Unit/`. Run from Magento root (with Magento’s PHPUnit bootstrap) or via the module’s `phpunit.xml.dist`:

```bash
vendor/bin/phpunit -c app/code/CreateswowTech/ProductFeed/phpunit.xml.dist
```

See fixtures in `fixtures/demo_feeds.json` for sample feed definitions.

---

## Coding standards

- `declare(strict_types=1);` on all PHP files
- Prefer constructor property promotion and Magento service contracts
- No raw SQL for feed CRUD — use ResourceModels / repositories (ORM)
- Escape output in Blocks/UI; validate Admin form keys on POST controllers
