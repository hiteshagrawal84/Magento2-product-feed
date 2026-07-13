# CreateswowTech Product Feed Manager

**Module:** `CreateswowTech_ProductFeed`  
**Vendor:** CreateswowTech  
**Version:** 1.0.0  
**Compatibility:** Magento Open Source / Adobe Commerce 2.4.6+

Universal product feed manager for Magento 2. Generate, schedule, optimize, and serve product feeds for Google Merchant Center, Meta/Facebook, Instagram, Bing, Amazon, TikTok, Pinterest, Snapchat, ChatGPT Shopping, and custom XML/CSV/JSON/TSV channels.

---

## Features

- Multi-channel feed templates with suggested attribute mappings
- XML, CSV, JSON, and TSV output formats
- Token-protected or public feed URLs
- Cron-based scheduling (hourly, every 6 hours, daily, weekly, or manual)
- Batch product processing (configurable batch size)
- Multi-currency conversion and formatting
- Multi-language / multi-store via Magento **store views** (Magento’s native equivalent of WPML/Polylang)
- Optional OpenAI-powered title/description optimization
- Admin dashboard, analytics, and generation logs
- Premium stubs for future Google Content API and Amazon SP-API sync

---

## Installation

### Option A — Composer (recommended for Marketplace / private packages)

```bash
composer require createswowtech/module-product-feed
bin/magento module:enable CreateswowTech_ProductFeed
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

### Option B — `app/code` (manual / development)

1. Copy the module to:

   ```
   app/code/CreateswowTech/ProductFeed
   ```

2. Enable and upgrade:

```bash
bin/magento module:enable CreateswowTech_ProductFeed
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

### Verify

```bash
bin/magento module:status CreateswowTech_ProductFeed
```

---

## Configuration

Navigate to **Stores → Configuration → CreateswowTech → Product Feed Manager**.

| Group | Key settings |
|-------|----------------|
| **General** | Enable/disable the module (pauses scheduled generation when off) |
| **Generation** | Product batch size (default `500`) |
| **Security** | Default access mode for new feeds (`public` or `token`) |
| **AI Optimization** | Enable AI, OpenAI API key (encrypted), model, temperature, max tokens |
| **Currency** | Optional default currency override (ISO code) |
| **Advanced / Premium** | Google Content API / Amazon SP-API stubs (future premium) |

Also assign admin ACL roles under **System → User Roles** for Product Feed Manager resources (Dashboard, Feeds, Mapping, AI, Scheduler, Logs, Analytics, Configuration).

---

## Feed URL examples

Frontend route frontName: `feed`. Pretty URLs are preferred:

**Public feed:**

```
https://www.example.com/feed/google.xml
```

**Token-protected feed:**

```
https://www.example.com/feed/google.xml?token=YOUR_ACCESS_TOKEN
```

Equivalent Magento path style:

```
https://www.example.com/feed/feed/view/filename/google.xml?token=YOUR_ACCESS_TOKEN
```

Generated files are stored under `var/createswowtech/productfeed/`.

---

## Cron / scheduler

A Magento cron job runs every 15 minutes and regenerates feeds whose schedule is due:

| Job name | Instance | Schedule |
|----------|----------|----------|
| `createswowtech_productfeed_generate_scheduled` | `CreateswowTech\ProductFeed\Cron\GenerateScheduledFeeds` | `*/15 * * * *` |

Per-feed schedules: **Hourly**, **Every 6 Hours**, **Daily**, **Weekly**, or **Manual Only**.

Ensure Magento cron is running:

```bash
bin/magento cron:run
# or system crontab pointing at Magento's cron.php / cron:run
```

---

## AI setup

1. Open **Stores → Configuration → CreateswowTech → Product Feed Manager → AI Optimization**.
2. Set **Enable AI Optimization** to Yes.
3. Enter your **OpenAI API Key** (stored encrypted via Magento’s `EncryptorInterface` / encrypted config backend).
4. Choose model (default `gpt-4o-mini`), temperature (recommended `0.3–0.7`), and max tokens.
5. Enable AI optimization on individual feeds when creating/editing them.

Without a valid API key, AI optimization requests fail with a localized error; feed generation still works without AI.

---

## Channels supported

| Channel code | Label |
|--------------|--------|
| `google_merchant` | Google Merchant Center |
| `google_shopping_ads` | Google Shopping Ads |
| `google_pmax` | Google Performance Max |
| `meta_facebook` | Meta / Facebook Catalog |
| `instagram` | Instagram Shopping |
| `bing` | Microsoft Bing Merchant |
| `amazon` | Amazon |
| `tiktok` | TikTok Catalog |
| `pinterest` | Pinterest Catalog |
| `snapchat` | Snapchat Catalog |
| `chatgpt` | ChatGPT Shopping |
| `custom` | Custom |

Formats: **XML**, **CSV**, **JSON**, **TSV**.

---

## Multi-currency

- Each feed can set a **currency code** and optional **exchange rate**.
- If an exchange rate is set, prices are multiplied by that rate.
- Otherwise Magento directory currency rates from the store base currency are used.
- Prices are formatted as `19.99 USD` (channel-friendly).

Configure store rates under **Stores → Currency → Currency Rates**, or set a per-feed override.

---

## Multi-store / multi-language

Magento uses **websites → stores → store views** for localization. Unlike WordPress (WPML/Polylang), you do **not** need a third-party translation plugin:

1. Create a store view per language (e.g. English, French, German).
2. Translate product attributes per store view scope.
3. Create a feed scoped to that store view (`store_id`).
4. Generation runs under store emulation so names, descriptions, URLs, and currency match that view.

One catalog, many language feeds — native Magento.

---

## Batch processing

Products are loaded in batches (default **500**, configurable under Generation → Product Batch Size). This keeps memory usage stable for large catalogs. Increase only if you have enough PHP memory; decrease on constrained hosts.

---

## Troubleshooting

| Symptom | What to check |
|---------|----------------|
| Module not listed | `bin/magento module:status`; confirm path `app/code/CreateswowTech/ProductFeed` or Composer package |
| Feed URL 404 | Filename must match feed record; generate the feed first |
| Feed URL 403 | Access mode is `token` — append `?token=` with the exact access token |
| “Feed file not generated yet” | Run Generate from admin or wait for cron; check `var/createswowtech/productfeed/` |
| Empty feed | Product filters too strict; store view has no products; status disabled |
| Wrong language/currency | Confirm feed `store_id` and currency settings; clear caches |
| Cron not updating | Magento cron running? Module **General → Enable** = Yes? Feed schedule not Manual? |
| AI errors | API key configured and decryptable? Network outbound to `api.openai.com`? |
| Currency exception | Magento currency rate missing for target code |
| Permission denied in admin | ACL resources under Product Feed Manager for the admin role |

Logs: Magento `var/log/` and the module’s admin **Logs** screen (when available).

---

## Documentation

| Doc | Description |
|-----|-------------|
| [docs/USER_MANUAL.md](docs/USER_MANUAL.md) | **Complete user manual** (admin workflows, filters, mappings, URLs, cron, AI, troubleshooting) |
| [docs/INSTALLATION.md](docs/INSTALLATION.md) | Detailed install steps |
| [docs/USER_GUIDE.md](docs/USER_GUIDE.md) | Shortcut to the user manual |
| [docs/DEVELOPER.md](docs/DEVELOPER.md) | Architecture and extension points |
| [docs/SECURITY_AUDIT_CHECKLIST.md](docs/SECURITY_AUDIT_CHECKLIST.md) | Security review checklist |
| [docs/SCREENSHOTS.md](docs/SCREENSHOTS.md) | Marketplace screenshot guide |

---

## License

Open Software License (OSL-3.0) and Academic Free License (AFL-3.0). See [LICENSE.txt](LICENSE.txt).

---

## Support

- Vendor: [CreateswowTech](https://www.createswowtech.com)
- Email: info@createswowtech.com
