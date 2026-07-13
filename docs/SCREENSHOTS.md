# Marketplace Screenshots

**Module:** CreateswowTech_ProductFeed 1.0.0  
**Image folder:** `view/adminhtml/web/images/` (placeholder `.gitkeep` included)

Magento Marketplace / Adobe Commerce Marketplace listings benefit from clear Admin UI screenshots. Capture these on a demo store with sample products and at least two configured feeds. Until real captures are available, use the descriptions below as a shot list.

Recommended size: **1280×800** (or Marketplace current guideline). Format: PNG or JPG. Avoid customer PII.

---

## Required shots

### 1. Dashboard

| | |
|--|--|
| **Filename** | `screenshot-dashboard.png` |
| **Path** | Admin → Product Feed Manager → Dashboard |
| **Show** | Summary cards (total feeds, active feeds, products exported, errors), recent activity, quick actions |
| **Caption** | “Dashboard overview — monitor feed health at a glance.” |
| **Placeholder** | Light Admin chrome with CreateswowTech branding; 4 metric tiles; empty or demo charts |

### 2. Feed grid

| | |
|--|--|
| **Filename** | `screenshot-feed-grid.png` |
| **Path** | Admin → Product Feed Manager → Feeds |
| **Show** | Listing with Name, Channel, Format, Status, Schedule, Product count, Last generated; “Add New Feed” button |
| **Caption** | “Manage all channel feeds from a single grid.” |
| **Placeholder** | Magento UI listing with 3–5 demo rows (Google XML, Meta CSV, ChatGPT JSON) |

### 3. Edit form / Create Feed wizard

| | |
|--|--|
| **Filename** | `screenshot-feed-edit.png` |
| **Path** | Feeds → Add New / Edit |
| **Show** | Basics step: name, channel, format, store view, filename, access mode, schedule |
| **Caption** | “Create Feed wizard — configure channel, format, and store view.” |
| **Placeholder** | Vertical form fields with Google Merchant + XML selected |

### 4. Attribute Mapping

| | |
|--|--|
| **Filename** | `screenshot-mapping.png` |
| **Path** | Feed edit → Mapping step, or Attribute Mapping screen |
| **Show** | Rows of channel_field ↔ Magento attribute, transform dropdowns, required indicators |
| **Caption** | “Map Magento attributes to channel fields with transforms.” |
| **Placeholder** | DynamicRows-style table with id/title/price/availability mapped |

### 5. AI configuration

| | |
|--|--|
| **Filename** | `screenshot-ai-config.png` |
| **Path** | Stores → Configuration → CreateswowTech → Product Feed Manager → AI Optimization **or** AI Settings screen |
| **Show** | Enable toggle, obscured API key field, model select, temperature, max tokens |
| **Caption** | “Optional OpenAI optimization — API key stored encrypted.” |
| **Placeholder** | Config section with Enable = Yes and model `gpt-4o-mini` |

### 6. Analytics

| | |
|--|--|
| **Filename** | `screenshot-analytics.png` |
| **Path** | Product Feed Manager → Analytics |
| **Show** | View counts, generation success/error aggregates, missing-field breakdown |
| **Caption** | “Analytics — track views, approvals, and feed quality issues.” |
| **Placeholder** | Charts/table with demo metrics for Google and Meta feeds |

---

## Optional bonus shots

| Filename | Subject |
|----------|---------|
| `screenshot-scheduler.png` | Scheduler screen with cron-aligned schedules |
| `screenshot-logs.png` | Generation logs with a sample error resolved |
| `screenshot-system-config.png` | Full Product Feed Manager config section |
| `screenshot-feed-url.png` | Feed edit showing copied public/token URL |

---

## Capture checklist

- [ ] Use English Admin locale for Marketplace assets
- [ ] Hide browser bookmarks bar; crop to Admin content where possible
- [ ] Replace real API keys / tokens with `••••••••` or demo values
- [ ] Ensure demo catalog has realistic product names and images
- [ ] Store screenshots under `view/adminhtml/web/images/` or Marketplace media kit folder
- [ ] Keep a dark-theme and light-theme set only if Marketplace asks; default to Admin light theme

## Note

Real screenshots cannot be generated in this repository package without a running Magento Admin session. The `.gitkeep` in `view/adminhtml/web/images/` reserves the directory for assets added before Marketplace submission.
