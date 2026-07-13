# Security Audit Checklist

**Module:** CreateswowTech_ProductFeed 1.0.0  
**Scope:** Magento 2 security practices equivalent to WordPress nonces, capability checks, sanitization, escaping, prepared statements, and secret storage.

Use this checklist during code review and Marketplace submission. Mark each item **Pass** or **Pending** after verification.

Legend: Magento equivalent of common CMS security controls.

| WordPress concept | Magento equivalent |
|-------------------|--------------------|
| Nonce | Form Key (`form_key` / `\Magento\Framework\Data\Form\FormKey\Validator`) |
| `current_user_can` | ACL resources (`etc/acl.xml` + `$this->_authorization->isAllowed()` / UI `aclResource`) |
| `sanitize_*` | Input validation, request filters, `Escaper`, typed setters, Zend/Laminas validators |
| `esc_*` | `$block->escapeHtml()`, `escapeUrl()`, `escapeHtmlAttr()`, Knockout/UI escaping |
| `$wpdb->prepare` | Magento ORM / ResourceModel / SearchCriteria (parameter binding via adapters) |
| `openssl` / options API for secrets | `EncryptorInterface` + `Magento\Config\Model\Config\Backend\Encrypted` |

---

## Checklist

| # | Control | Magento implementation notes | Pass | Pending |
|---|---------|------------------------------|:----:|:-------:|
| 1 | Admin POST CSRF (form key / “nonce”) | All admin save/generate/delete controllers validate Magento form key | ☐ | ☐ |
| 2 | ACL on menu and controllers | Resources under `CreateswowTech_ProductFeed::*` in `etc/acl.xml`; controllers declare `_isAllowed()` | ☐ | ☐ |
| 3 | ACL on UI components | Listing/form XML `aclResource` matches feeds, mapping, AI, logs, analytics | ☐ | ☐ |
| 4 | Config section ACL | `system.xml` `<resource>CreateswowTech_ProductFeed::config</resource>` | ☐ | ☐ |
| 5 | Input sanitization — filenames | Frontend `View` uses `basename()` and rejects empty / `.` / `..` | ☐ | ☐ |
| 6 | Input sanitization — feed entity fields | Repository/model setters cast types; JSON filters/mappings validated before save | ☐ | ☐ |
| 7 | Output escaping — Admin HTML | Blocks/templates use escape helpers; no raw untrusted echo | ☐ | ☐ |
| 8 | Output escaping — UI data | Grid/form data providers do not render unsanitized HTML columns as HTML unless intentional | ☐ | ☐ |
| 9 | Prepared queries / ORM | Feed CRUD via ResourceModel/Collection; no concatenated SQL with request params | ☐ | ☐ |
| 10 | API key encryption at rest | AI key: `backend_model` Encrypted + `Config::getAiApiKey()` decrypt via `EncryptorInterface` | ☐ | ☐ |
| 11 | Secrets not logged | OpenAI client / loggers must not write full API keys or tokens to `var/log` | ☐ | ☐ |
| 12 | Token-protected feeds | Access mode `token` requires `?token=`; comparison via `hash_equals` | ☐ | ☐ |
| 13 | Public feed awareness | Document that `public` mode is world-readable; recommend token for sensitive catalogs | ☐ | ☐ |
| 14 | Path traversal on feed files | Serve only from expected `var/createswowtech/productfeed/` paths tied to feed record | ☐ | ☐ |
| 15 | HTTP method restrictions | Frontend view is GET; admin mutations are POST with form key | ☐ | ☐ |
| 16 | Mass action authorization | Mass delete/generate honor ACL (`feeds_delete`, `feeds_generate`) | ☐ | ☐ |
| 17 | Store scope isolation | Generation uses store emulation; admin users cannot escalate store access beyond Magento roles | ☐ | ☐ |
| 18 | Cron privilege boundary | Cron runs as Magento process; no web request parameters influence cron SQL unsafely | ☐ | ☐ |
| 19 | SSRF / outbound HTTP | OpenAI client posts only to fixed `api.openai.com` URL; no user-controlled URL | ☐ | ☐ |
| 20 | Dependency / license hygiene | OSL-3.0 / AFL-3.0 declared; no bundled vulnerable third-party JS secrets | ☐ | ☐ |
| 21 | Premium stubs fail closed | Google/Amazon stubs throw `LocalizedException`; no partial unauthenticated sync | ☐ | ☐ |
| 22 | Error messages | Client-facing feed errors are generic (404/403/500); detailed errors stay in admin/logs | ☐ | ☐ |

---

## Evidence references (module code)

| Area | Location |
|------|----------|
| Form key / admin routes | `etc/adminhtml/routes.xml`, Admin controllers under `Controller/Adminhtml/` |
| ACL | `etc/acl.xml`, `etc/adminhtml/menu.xml` |
| Encrypted AI key | `etc/adminhtml/system.xml` (`ai/api_key`), `Model/Config.php` |
| Token feed gate | `Controller/Feed/View.php` |
| Filename hardening | `Controller/Feed/View.php` (`basename`) |
| ORM / repository | `Model/FeedRepository.php`, `Model/ResourceModel/Feed.php` |
| Premium fail-closed | `Model/Premium/*Stub.php`, `Api/PremiumSyncInterface.php` |

---

## Review sign-off

| Role | Name | Date | Result |
|------|------|------|--------|
| Developer | | | Pass / Pending |
| Security reviewer | | | Pass / Pending |
| Marketplace QA | | | Pass / Pending |

**Notes**

_Add findings, ticket links, and residual risk here._

---

## Remediation priority guide

1. **Critical:** Missing form key, missing ACL, plaintext API keys, SQL concatenation from request, token bypass
2. **High:** Path traversal, secret logging, XSS in admin templates
3. **Medium:** Overly verbose public errors, public feeds with PII attributes
4. **Low:** Docs gaps, unused premium toggles without UI warning
