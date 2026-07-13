# Installation Guide

**Module:** CreateswowTech_ProductFeed  
**Version:** 1.0.0  
**Requires:** Magento 2.4.6+, PHP 8.1–8.4

## Prerequisites

- Magento Open Source or Adobe Commerce 2.4.6 or higher
- PHP `^8.1|^8.2|^8.3|^8.4`
- Writable `var/` directory (feed files are written under `var/createswowtech/productfeed/`)
- Magento cron configured for scheduled generation
- (Optional) OpenAI API key for AI optimization
- (Optional) Currency rates configured for multi-currency feeds

## Method 1: Composer

```bash
cd /path/to/magento
composer require createswowtech/module-product-feed
bin/magento module:enable CreateswowTech_ProductFeed
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy -f
bin/magento cache:flush
```

If the package is served from a private Satis/Packagist mirror, add the repository to `composer.json` before requiring the package.

## Method 2: app/code

1. Create vendor/module directories if needed:

   ```bash
   mkdir -p app/code/CreateswowTech
   ```

2. Place the module so the structure is:

   ```
   app/code/CreateswowTech/ProductFeed/
   ├── Api/
   ├── Controller/
   ├── Cron/
   ├── Model/
   ├── etc/
   ├── registration.php
   ├── composer.json
   └── ...
   ```

3. Enable and upgrade:

   ```bash
   bin/magento module:enable CreateswowTech_ProductFeed
   bin/magento setup:upgrade
   bin/magento setup:di:compile
   bin/magento setup:static-content:deploy -f
   bin/magento cache:flush
   ```

## Post-install checklist

1. Confirm module status:

   ```bash
   bin/magento module:status CreateswowTech_ProductFeed
   ```

   Expected: `Module is enabled`.

2. Open **Stores → Configuration → CreateswowTech → Product Feed Manager**.
3. Set **General → Enable Module** to Yes.
4. Set **Generation → Product Batch Size** (default `500`).
5. Set **Security → Default Access Mode** (`public` or `token`).
6. (Optional) Configure AI Optimization with an encrypted OpenAI API key.
7. Assign ACL permissions for admin roles under **System → Permissions → User Roles**.
8. Ensure system crontab runs Magento cron (required for scheduled feeds).

## Database

The module declares schema via `etc/db_schema.xml`. `setup:upgrade` creates/updates the feed table automatically. No separate InstallSchema PHP scripts are required for Magento 2.4 declarative schema.

## Uninstall / disable

Disable only (keeps data):

```bash
bin/magento module:disable CreateswowTech_ProductFeed
bin/magento cache:flush
```

Full removal (Composer):

```bash
bin/magento module:disable CreateswowTech_ProductFeed
composer remove createswowtech/module-product-feed
bin/magento setup:upgrade
bin/magento cache:flush
```

For `app/code` installs, remove the directory after disabling, then run `setup:upgrade` and flush caches.

> Note: Removing the module does not automatically drop declarative tables unless you use Magento’s uninstall flow with a dedicated uninstall schema. Back up the database before destructive operations.

## Production notes

- Prefer Composer installs for versioned deployments.
- Keep `var/createswowtech/productfeed/` out of public web root (already under `var/`).
- Use token-protected feeds for catalogs that should not be world-readable.
- After deploy, run `setup:di:compile` and static content deploy as required by your mode (`developer` vs `production`).

## Next steps

See [USER_GUIDE.md](USER_GUIDE.md) to create your first feed.
