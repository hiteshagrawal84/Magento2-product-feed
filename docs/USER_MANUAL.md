# CreateswowTech Product Feed Manager — User Manual

**Module:** `CreateswowTech_ProductFeed`  
**Version:** 1.0.0  
**Vendor:** CreateswowTech  
**Compatibility:** Magento Open Source / Adobe Commerce 2.4.6+, PHP 8.1–8.4

This manual is for store admins and merchandisers. It covers installation verification, configuration, creating and generating feeds, filters, attribute mappings, public URLs, scheduling, AI optimization, logs, and analytics.

---

## Table of contents

1. [What this extension does](#1-what-this-extension-does)
2. [Requirements](#2-requirements)
3. [Getting started](#3-getting-started)
4. [Admin menu overview](#4-admin-menu-overview)
5. [System configuration](#5-system-configuration)
6. [Dashboard](#6-dashboard)
7. [Managing feeds](#7-managing-feeds)
8. [Creating and editing a feed](#8-creating-and-editing-a-feed)
9. [Filters](#9-filters)
10. [Attribute mappings](#10-attribute-mappings)
11. [Generating feeds](#11-generating-feeds)
12. [Feed URLs and access control](#12-feed-urls-and-access-control)
13. [Scheduling](#13-scheduling)
14. [Attribute Mapping helper](#14-attribute-mapping-helper)
15. [AI optimization](#15-ai-optimization)
16. [Logs](#16-logs)
17. [Analytics](#17-analytics)
18. [Channels and formats reference](#18-channels-and-formats-reference)
19. [Multi-store and multi-currency](#19-multi-store-and-multi-currency)
20. [Roles and permissions (ACL)](#20-roles-and-permissions-acl)
21. [Demo feeds](#21-demo-feeds)
22. [Troubleshooting](#22-troubleshooting)
23. [Quick-start checklists](#23-quick-start-checklists)
24. [Glossary](#24-glossary)

---

## 1. What this extension does

Product Feed Manager builds shopping-ready product feeds from your Magento catalog and serves them over HTTP for channels such as:

- Google Merchant Center / Shopping Ads / Performance Max  
- Meta (Facebook) Catalog / Instagram Shopping  
- Microsoft Bing Merchant  
- Amazon, TikTok, Pinterest, Snapchat  
- ChatGPT Shopping  
- Custom XML / CSV / JSON / TSV  

You can:

- Filter which products are included  
- Map Magento attributes (or static values) to channel fields using a visual grid  
- Generate files on demand or on a schedule  
- Protect feeds with access tokens  
- Review health, views, rejections, and generation logs  

Generated files are stored under Magento’s `var` directory and exposed at pretty URLs such as:

```text
https://your-store.com/feed/your_filename.xml
```

---

## 2. Requirements

| Requirement | Detail |
|-------------|--------|
| Magento | 2.4.6 or later (Open Source or Adobe Commerce) |
| PHP | 8.1, 8.2, 8.3, or 8.4 |
| Permissions | Writable `var/` directory |
| Cron | Magento cron must run for scheduled generation |
| Optional | OpenAI API key (AI optimization) |
| Optional | Currency rates configured in Magento (multi-currency) |

---

## 3. Getting started

### 3.1 Confirm the module is enabled

```bash
bin/magento module:status CreateswowTech_ProductFeed
```

Expected: **Module is enabled**.

### 3.2 Open the admin area

In Magento Admin go to:

**Marketing → Product Feed Manager**

If you do not see the menu, ask a system administrator to enable the module and assign ACL permissions for your role (see [Roles and permissions](#20-roles-and-permissions-acl)).

### 3.3 Enable the module in configuration

1. Go to **Stores → Configuration → CreateswowTech → Product Feed Manager**.  
2. Under **General**, set **Enable Module** to **Yes**.  
3. Save config and refresh Magento cache if needed.

---

## 4. Admin menu overview

| Menu item | Purpose |
|-----------|---------|
| **Dashboard** | High-level stats and recent feeds |
| **Feeds** | List, edit, generate, duplicate, delete feeds |
| **Create Feed** | Open a blank feed form |
| **Attribute Mapping** | Preview recommended mappings per channel |
| **AI Settings** | Check AI status and run sample optimization |
| **Scheduler** | See which feeds are on a cron schedule |
| **Logs** | Generation history and errors |
| **Analytics** | Views, rejections, health snapshots |
| **Configuration** | Shortcut to system config |

---

## 5. System configuration

**Path:** Stores → Configuration → CreateswowTech → Product Feed Manager  

**Section ID:** `createswowtech_productfeed`

### 5.1 General

| Setting | Description | Default |
|---------|-------------|---------|
| **Enable Module** | When **No**, scheduled (cron) generation is paused | Yes |

### 5.2 Generation

| Setting | Description | Default |
|---------|-------------|---------|
| **Product Batch Size** | How many products are loaded per batch during generation | 500 |

Use a lower batch size on large catalogs or low-memory hosting.

### 5.3 Security

| Setting | Description | Default |
|---------|-------------|---------|
| **Default Access Mode** | Default for new feeds: **Public** or **Token Protected** | Public |
| **Sample Access Token** | UI helper to generate a random token you can paste into a feed | — |

### 5.4 AI Optimization

| Setting | Description | Default |
|---------|-------------|---------|
| **Enable AI Optimization** | Master switch for AI features | No |
| **OpenAI API Key** | Stored encrypted | empty |
| **AI Model** | e.g. GPT-4o Mini | `gpt-4o-mini` |
| **Temperature** | Creativity (recommended ~0.3–0.7) | 0.4 |
| **Max Tokens** | Max response length | 500 |

Available models (as configured in the module): GPT-5 Mini, GPT-4.1 Mini, GPT-4o Mini.

### 5.5 Currency

| Setting | Description |
|---------|-------------|
| **Default Currency Override** | Optional ISO code (e.g. `USD`). Leave empty to use the store currency. |

### 5.6 Advanced / Premium

| Setting | Description |
|---------|-------------|
| **Enable Google Content API Sync (Premium)** | Reserved for a future premium feature (stub) |
| **Enable Amazon SP-API Sync (Premium)** | Reserved for a future premium feature (stub) |

These toggles do not push catalogs yet; feed file URLs remain the supported integration method.

---

## 6. Dashboard

**Path:** Marketing → Product Feed Manager → Dashboard  

Typical cards and content:

- Catalog product count  
- Active feeds  
- Feeds with errors  
- Scheduled feeds  
- Recent feeds table with Edit / Generate actions  

**Suggested use:** Start here after cron runs to spot failures, then open the feed and regenerate after fixing mappings or catalog data.

---

## 7. Managing feeds

**Path:** Marketing → Product Feed Manager → Feeds  

### 7.1 Grid columns (typical)

Name, Channel, Format, Status, Store, Filename, Schedule, Product count, View count, Last generated, Last error.

### 7.2 Row actions

| Action | What it does |
|--------|----------------|
| **Edit** | Open the feed form |
| **Generate** | Build the feed file now |
| **Duplicate** | Clone the feed configuration |
| **Delete** | Remove the feed definition (and stop serving it) |

### 7.3 Mass actions

- Delete selected feeds  

### 7.4 Status values

| Status | Meaning |
|--------|---------|
| **Active** | Eligible for cron (if scheduled) and intended for production use |
| **Inactive** | Saved but not processed by schedule |
| **Generating** | Generation in progress |
| **Error** | Last generation failed; cron may retry depending on schedule |

---

## 8. Creating and editing a feed

**Paths:**

- Marketing → Product Feed Manager → Create Feed  
- Or Feeds → Add New Feed / Edit  

Form title: **Feed Information**

### 8.1 General fieldset

| Field | Required | Description |
|-------|----------|-------------|
| **Name** | Yes | Internal label (e.g. “Google US – English”) |
| **Channel** | Yes | Target marketplace / channel template |
| **Format** | Yes | XML, CSV, JSON, or TSV |
| **Status** | No | Active / Inactive / etc. |
| **Store View** | No | Language, prices, and URLs come from this store |
| **Schedule** | No | Hourly, Every 6 Hours, Daily, Weekly, or Manual Only |
| **Access Mode** | No | Public or Token Protected |
| **Access Token** | Conditional | Used when Access Mode is Token Protected. Leave empty to auto-generate on save. |
| **Filename** | Yes | Public URL segment, e.g. `google_merchant.xml`. Allowed: letters, numbers, `_`, `-`, `.` |
| **Currency Code** | No | ISO code override for this feed |
| **Exchange Rate** | No | Optional manual rate |
| **Include Variations** | No | When enabled, expands configurable / grouped children into feed rows |
| **AI Optimized** | No | Marks the feed for AI-related workflows |

### 8.2 Custom Template fieldset

| Field | Description |
|-------|-------------|
| **Custom Template** | Optional template body for the **Custom** channel |

### 8.3 Save vs Generate

1. Click **Save** to store configuration.  
2. Click **Generate Feed** to build the file immediately.  

Saving alone does not refresh the downloadable file.

---

## 9. Filters

**Fieldset:** Filters  

Use the form controls (not JSON) to limit which products appear in the feed. Only **enabled** products are considered.

| Field | Behavior |
|-------|----------|
| **Stock Status** | All / In Stock / Out of Stock |
| **Categories** | Multiselect. Empty = all categories |
| **Product Types** | Multiselect (simple, configurable, …). Empty = all types |
| **Visibility** | Magento visibility values. Empty = all |
| **Price From** / **Price To** | Inclusive price range |
| **Brand / Manufacturer** | One value per line (or comma-separated). Matches the `manufacturer` attribute |
| **Include SKUs** | One SKU per line. Empty = all SKUs |
| **Exclude SKUs** | One SKU per line |

### Tips

- Start broad (stock = In Stock, no categories), generate, then tighten filters.  
- Use **Include SKUs** for a small pilot feed before going live.  
- Category and brand filters only work if products are assigned correctly in Magento.

---

## 10. Attribute mappings

**Fieldset:** Attribute Mappings  

Map each **channel field** (for example `title`, `price`, `image_link`) to a Magento attribute or a fixed **static value**.

### 10.1 Load recommended mappings

1. Select a **Channel** in General.  
2. Open **Attribute Mappings**.  
3. Click **Load Recommended Mappings**.  

The grid fills with suggested rows for that channel.  
If you leave the grid empty, generation still applies the channel’s built-in defaults automatically.

### 10.2 Mapping grid columns

| Column | Description |
|--------|-------------|
| **Channel Field** | Target field name required by the channel (required) |
| **Magento Attribute** | Source attribute or virtual attribute |
| **Static Value** | Fixed value. When set, it overrides the Magento attribute |
| **Transform** | Optional post-processing (see below) |
| **Required** | If enabled and the value is empty, that product row is rejected |
| **Delete** | Remove the row |

Use **Add Mapping** to insert rows. Drag rows to change order.

### 10.3 Transforms

| Transform | Effect |
|-----------|--------|
| **None** | No change |
| **Strip HTML** | Remove HTML tags from text (recommended for descriptions) |
| **Lowercase** / **Uppercase** | Case conversion |
| **Availability Map** | Normalize stock to `in_stock` / `out_of_stock` / `preorder` / `backorder` |
| **Price Format** | Format price with currency (e.g. `19.99 USD`) |

### 10.4 Useful Magento / virtual attributes

| Attribute | Typical use |
|-----------|-------------|
| `sku` | Product ID / offer ID |
| `name` | Title |
| `description` / `short_description` | Description |
| `price` / `special_price` | Price fields |
| `url` | Product link |
| `image` / `small_image` / `thumbnail` | Image URL |
| `availability` | Stock availability (virtual) |
| `qty` | Quantity (virtual) |
| `parent_sku` / `item_group_id` | Variant grouping |
| Catalog attributes | Brand (`manufacturer`), GTIN/MPN custom attributes, color, size, etc. |

### 10.5 Mapping best practices

- Keep all **Required** channel fields mapped.  
- Prefer **Strip HTML** on description fields.  
- Prefer **Price Format** on price fields for Google/Meta-style feeds.  
- Prefer **Availability Map** on availability fields.  
- Use a **static value** for fields like `condition` = `new` when you do not store that attribute.  
- If many products are rejected, open **Analytics** and fix missing brand, image, price, or GTIN mappings.

---

## 11. Generating feeds

### 11.1 Manual generation

From the feed edit page click **Generate Feed**, or use **Generate** on the Feeds grid / Dashboard.

After success:

- Status becomes **Active** (on success)  
- Product count and file size update  
- File is written under `var/createswowtech/productfeed/{filename}`  
- Log and analytics entries are created  

### 11.2 What happens during generation

1. Store view is emulated for the feed’s store.  
2. Products are loaded in batches.  
3. Filters are applied.  
4. Variations are expanded if enabled.  
5. Each product is mapped to channel fields.  
6. Rows missing **required** mapped fields are rejected.  
7. Output is written in the selected format (XML / CSV / JSON / TSV).  

### 11.3 File location

| Item | Path |
|------|------|
| Absolute | `{magento_root}/var/createswowtech/productfeed/{filename}` |
| Relative (DB) | `createswowtech/productfeed/{filename}` |

---

## 12. Feed URLs and access control

### 12.1 Pretty URL

```text
https://your-domain.com/feed/{filename}
```

Examples:

```text
https://your-domain.com/feed/demo_google_merchant.xml
https://your-domain.com/feed/demo_facebook_catalog.csv
```

### 12.2 Access modes

| Mode | Behavior |
|------|----------|
| **Public** | Anyone with the URL can download the feed |
| **Token Protected** | Request must include a valid token |

Token URL example:

```text
https://your-domain.com/feed/google_us.xml?token=YOUR_ACCESS_TOKEN
```

- Missing or invalid token → **HTTP 403**  
- Unknown filename → **HTTP 404**  
- File not generated yet → **HTTP 404** (*Feed file not generated yet.*)  

Each successful download increments the feed’s **view count**.

### 12.3 Security recommendations

- Prefer **Token Protected** for production merchant feeds.  
- Do not publish tokens in public documentation.  
- Rotate the token periodically (edit feed → new token → Save → update the channel).  
- Keep Magento admin HTTPS enabled.

---

## 13. Scheduling

### 13.1 Per-feed schedule

| Schedule | Meaning |
|----------|---------|
| **Hourly** | Eligible about every hour |
| **Every 6 Hours** | Eligible about every 6 hours |
| **Daily** | Eligible about once per day |
| **Weekly** | Eligible about once per week |
| **Manual Only** | Never auto-generated |

### 13.2 Cron job

| Job | Schedule |
|-----|----------|
| `createswowtech_productfeed_generate_scheduled` | Every 15 minutes |

Cron processes feeds that are:

- Module enabled in config  
- Status **Active** or **Error**  
- Schedule not **Manual Only**  
- Due based on last generation time  

**Scheduler screen:** Marketing → Product Feed Manager → Scheduler  

Ensure Magento’s system cron is configured on the server. Without it, only manual Generate works.

---

## 14. Attribute Mapping helper

**Path:** Marketing → Product Feed Manager → Attribute Mapping  

This page is a **reference** for channel field definitions:

1. Choose a **Channel**.  
2. Click **Load Fields**.  
3. Review suggested attributes, required flags, transforms, and static values.  

Day-to-day editing should be done on the feed form’s **Attribute Mappings** grid. The helper also shows a technical JSON preview for advanced users.

---

## 15. AI optimization

### 15.1 Configure AI

1. **Stores → Configuration → CreateswowTech → Product Feed Manager → AI Optimization**  
2. Enable AI, enter OpenAI API key, choose model, save.  

### 15.2 AI Settings admin page

**Path:** Marketing → Product Feed Manager → AI Settings  

- Shows whether AI is enabled and whether a key is configured  
- Lets you select a feed and a product limit (1–50)  
- Runs **Optimize Selected Feed** for a sample of products (titles / descriptions / keywords)  

### 15.3 Notes

- AI is optional; feeds generate without it.  
- Failed or missing AI configuration does not block feed file generation.  
- The per-feed **AI Optimized** toggle is a feed-level flag used with AI workflows.  

---

## 16. Logs

**Path:** Marketing → Product Feed Manager → Logs  

Use logs to inspect:

- Generation start / completion messages  
- Errors (permissions, empty catalog after filters, writer failures)  
- Context for a specific feed ID  

If a feed status is **Error**, open Logs, fix the cause, then Generate again.

---

## 17. Analytics

**Path:** Marketing → Product Feed Manager → Analytics  

Typical insights:

- Total feeds, products in feeds, total views  
- Feeds needing attention (errors / last error)  
- Snapshots: approved vs rejected products  
- Missing data signals (e.g. image, price, brand, GTIN)  

**How to use rejections:**

1. Note which required fields are missing.  
2. Edit the feed mappings (or catalog attributes).  
3. Regenerate and confirm rejected count drops.

---

## 18. Channels and formats reference

### 18.1 Channels

| Channel | Typical use |
|---------|-------------|
| Google Merchant Center | Primary Google Shopping product feed |
| Google Shopping Ads | Ads-oriented Google template (Google field set) |
| Google Performance Max | PMax-oriented Google template (Google field set) |
| Meta / Facebook Catalog | Facebook Commerce Manager |
| Instagram Shopping | Instagram catalog (Meta field set) |
| Microsoft Bing Merchant | Bing Merchant Center |
| Amazon | Amazon listing-style columns |
| TikTok Catalog | TikTok product feed |
| Pinterest Catalog | Pinterest catalog |
| Snapchat Catalog | Snapchat catalog |
| ChatGPT Shopping | JSON product / offer style feed |
| Custom | Flexible / experimental feeds |

### 18.2 Formats

| Format | Typical channels | Content type |
|--------|------------------|--------------|
| **XML** | Google Merchant | `application/xml` |
| **CSV** | Meta / Facebook | `text/csv` |
| **JSON** | ChatGPT Shopping | `application/json` |
| **TSV** | Bing and others | `text/tab-separated-values` |

Choose the format required by the destination platform’s documentation.

### 18.3 Common required fields (by family)

Exact requirements depend on the channel template and your **Required** mapping flags.

| Family | Common fields |
|--------|----------------|
| Google | id, title, description, link, image_link, availability, price, brand, condition |
| Meta / Instagram | id, title, description, availability, condition, price, link, image_link, brand |
| Bing | id, title, description, link, image_link, price, availability |
| Amazon-style | item_sku, item_name, product_description, brand_name, standard_price, quantity, main_image_url |
| ChatGPT | sku, name, description, url, image, offer price / currency fields |

---

## 19. Multi-store and multi-currency

### 19.1 Languages / store views

Create **one feed per store view** for each language or storefront you want to publish.

Example:

- `google_en.xml` → English store view  
- `google_ar.xml` → Arabic store view  

Product name and description translations must exist at store-view scope in Magento. Generation uses store emulation so URLs and text match that view.

### 19.2 Currency

Priority roughly follows:

1. Feed **Currency Code** / **Exchange Rate** when set  
2. Module **Default Currency Override**  
3. Store currency  

Use **Price Format** transform so channel prices include the currency code where required.

---

## 20. Roles and permissions (ACL)

**Path:** System → Permissions → User Roles  

Assign resources under **Product Feed Manager**:

| Resource | Allows |
|----------|--------|
| Product Feed Manager | Parent access |
| Dashboard | Dashboard page |
| Manage Feeds | Feed listing |
| Save Feed | Create / update feeds |
| Delete Feed | Delete feeds |
| Generate Feed | Run generation |
| Attribute Mapping | Mapping helper |
| AI Optimization | AI pages / optimize action |
| Scheduler | Scheduler page |
| Logs | Logs page |
| Analytics | Analytics page |
| Configuration | System config section |

Give merchandisers Feeds + Generate + Mapping; reserve Configuration and AI key access for admins.

---

## 21. Demo feeds

On install, the module can create two inactive demo feeds (if those filenames do not already exist):

| Name | Channel | Format | Filename |
|------|---------|--------|----------|
| Demo Google Merchant Feed | Google Merchant | XML | `demo_google_merchant.xml` |
| Demo Facebook Catalog Feed | Meta / Facebook | CSV | `demo_facebook_catalog.csv` |

**Suggested trial:**

1. Set Status to **Active**.  
2. Review Filters and Attribute Mappings.  
3. Click **Generate Feed**.  
4. Open `https://your-domain.com/feed/demo_google_merchant.xml`.  

---

## 22. Troubleshooting

| Symptom | Likely cause | What to do |
|---------|--------------|------------|
| Menu missing | Module disabled or ACL | Enable module; assign role resources |
| 404 on feed URL | Not generated, wrong filename, rewrite issue | Generate feed; confirm filename; check Magento URL rewrites |
| 403 on feed URL | Token required / wrong token | Add `?token=...` or switch Access Mode to Public for testing |
| Empty feed / 0 products | Filters too strict, no enabled products, all rows rejected | Relax filters; check stock; review Analytics rejections |
| Many rejected products | Required mappings empty (brand, image, price, GTIN) | Map attributes or set static values; fix catalog data |
| Cron not updating feeds | Magento cron not running; schedule Manual; module disabled | Configure server cron; set Daily/Hourly; enable module |
| Prices wrong currency | Currency / rate not set | Set feed currency or Magento rates; use Price Format |
| Wrong language | Wrong store view | Create/edit feed with correct Store View |
| AI optimize fails | Key missing / AI disabled | Configure AI settings; check API quota |
| Generate fails with file error | `var` not writable | Fix permissions on `var/createswowtech` |

### Validate a public feed quickly

```bash
curl -I "https://your-domain.com/feed/demo_google_merchant.xml"
```

Expect `HTTP/2 200` (or `HTTP/1.1 200`) after a successful generation.

For token feeds:

```bash
curl -I "https://your-domain.com/feed/your_feed.xml?token=YOUR_TOKEN"
```

---

## 23. Quick-start checklists

### 23.1 Google Merchant Center (XML)

1. Enable module in configuration.  
2. Create Feed → Channel **Google Merchant Center**, Format **XML**.  
3. Choose store view and filename (e.g. `google_merchant.xml`).  
4. Filters: Stock Status = **In Stock**.  
5. Attribute Mappings → **Load Recommended Mappings**.  
6. Confirm brand / GTIN / image mappings match your catalog.  
7. Access Mode = **Token Protected** → Save (token auto-creates if empty).  
8. **Generate Feed**.  
9. Copy `https://your-domain.com/feed/google_merchant.xml?token=...` into Google Merchant Center.  
10. Set Schedule to **Daily**.  

### 23.2 Meta / Facebook Catalog (CSV)

1. Create Feed → **Meta / Facebook Catalog**, Format **CSV**.  
2. Load recommended mappings; set brand and condition.  
3. Generate and submit the CSV URL in Meta Commerce Manager.  

### 23.3 ChatGPT Shopping (JSON)

1. Create Feed → **ChatGPT Shopping**, Format **JSON**.  
2. Load recommended mappings; ensure price currency fields are set.  
3. Generate and validate the JSON URL in a browser.  

---

## 24. Glossary

| Term | Meaning |
|------|---------|
| **Channel** | Destination platform template (Google, Meta, …) |
| **Mapping** | Rule linking a channel field to Magento data or a static value |
| **Filter** | Rule limiting which products enter the feed |
| **Transform** | Post-processing applied to a mapped value |
| **Required field** | Mapping that causes row rejection when empty |
| **Access token** | Secret query parameter protecting a feed URL |
| **Batch size** | Number of products processed per generation chunk |
| **View count** | Successful HTTP downloads of the generated file |

---

## Support and further reading

| Document | Audience |
|----------|----------|
| `README.md` | Overview and install summary |
| `docs/INSTALLATION.md` | Detailed installation |
| `docs/USER_MANUAL.md` | This user manual |
| `docs/DEVELOPER.md` | Developers / customization |
| `docs/SECURITY_AUDIT_CHECKLIST.md` | Security review checklist |

For product support, contact CreateswowTech: [https://www.createswowtech.com](https://www.createswowtech.com)

---

*© CreateswowTech. Product Feed Manager 1.0.0.*
