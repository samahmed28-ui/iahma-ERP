# Changelog — IAHMA modernization

Inventory from repo scan (2026-08). Paths relative to workspace root unless noted.

---

## Added

### Application (`iahma/`)

| Path | Notes |
|------|-------|
| `config.example.php` | Deployable config template |
| `login.php` | Internal login + rate limit |
| `logout.php` | Session destroy |
| `authentication.php` | Bootstrap gate (rewritten) |
| `download.php` | Safe upload download |
| `profile.php` | Profile + password change |
| `search.php` | Global search |
| `notifications.php` | Operational alerts |
| `ageing.php` | Receivables ageing |
| `index-recharge-legacy.php` | Preserved legacy dashboard |
| `includes/bootstrap.php` | App stack init |
| `includes/config.php` | Config loader |
| `includes/db.php` | mysqli + PDO |
| `includes/auth.php` | Auth helpers |
| `includes/csrf.php` | CSRF helpers |
| `includes/flash.php` | Flash messages |
| `includes/audit.php` | Audit logger |
| `includes/helpers.php` | `e()`, INR, FY, urls |
| `includes/upload.php` | Secure uploads |
| `includes/dashboard_queries.php` | Dashboard SQL |
| `includes/status.php` | Status badges |
| `includes/header.php` | Layout head (local assets) |
| `includes/footer.php` | Layout close |
| `includes/navbar-top.php` | Top nav + search |
| `includes/sidebar.php` | Role-filtered nav |
| `includes/scripts.php` | Local JS bundle includes |
| `assets/css/app.css` | App theme |
| `assets/js/app.js` | UI behaviours |
| `assets/js/calculations.js` | GST/TDS helpers |
| `assets/vendor/bootstrap/**` | Bootstrap 5 |
| `assets/vendor/bootstrap-icons/**` | Icons |
| `assets/vendor/chartjs/chart.umd.min.js` | Chart.js |
| `storage/logs/.gitkeep` | Log directory placeholder |
| `.gitignore` (under `iahma/`) | Ignores `config.local.php`, logs |

### Database / docs / repo

| Path | Notes |
|------|-------|
| `database/migrations/001_widen_user_password.sql` | |
| `database/migrations/002_audit_logs.sql` | |
| `database/migrations/003_user_last_login_and_settings.sql` | |
| `database/migrations/004_performance_indexes.sql` | |
| `database/migrations/README.md` | |
| `docs/*.md` | Audit, maps, security, install, etc. |
| `.gitignore` (repo root) | config.local, logs, backups, vendor |
| `progretiontracker.sql` | Reference dump (tracked) |
| `backups/iahma-pre-modernization-20260801/` | Pre-change snapshot (ignored contents preferred) |

---

## Modified (hardened / modernized)

| Path | Change |
|------|--------|
| `iahma/index.php` | Real dashboard KPIs/charts |
| `iahma/addlink.php`, `addlinkcode.php` | CSRF + role + PDO handler |
| `iahma/addpo.php`, `addpocode.php` | CSRF + role + PDO (image still not saved) |
| `iahma/renewpo.php`, `renewpocode.php` | Same pattern |
| `iahma/addinvoice.php`, `addinvoicecode.php` | Same |
| `iahma/addinvoice2.php`, `addinvoice2code.php` | Same |
| `iahma/addpayment.php`, `addpaymentcode.php` | Same + `store_upload` |
| `iahma/receivepayment.php`, `receivepaymentcode.php` | Same |
| `iahma/addexpense.php`, `addexpensecode.php` | Same + `store_upload` |
| `iahma/updateoperator.php`, `updateoperatorcode.php` | Same |
| `iahma/shifting.php`, `shiftingcode.php` | Same |

Layout includes (`header`/`sidebar`/`scripts`/etc.) replaced to use local assets and role nav (files may overwrite prior include copies).

---

## Unchanged but still in use (legacy listings)

These remain largely original mysqli + unescaped output; gated by `authentication.php` unless noted:

`addexpensestatus.php`, `addinvoice1.php`, `alloperator.php`, `allrecord.php`, `allreport.php`, **`allreport1.php` (no auth)**, `chart.php` (stub), `dashboad1.php`, `finicialyear.php` (stub), `invoicestatus.php`, `linkpinfo.php`, `linkstatus.php`, `monthwise.php`, `operatorstatus.php`, `paymentstatus.php`, `paymentstatus1.php`, `porenewcheck.php`, `postatus.php`, `reinvoice.php`, `reinvoicecheck.php`, `reinvoicecopy.php`, `renewalstatus.php`, `terminated.php`, `viewallexpense.php`, `viewallinvoice.php`, `viewallinvoice1.php`, `viewallpayment.php`, `viewallpo.php`, `viewinvoicemonthwise.php`

---

## Deprecated / do not deploy as app root

| Path | Notes |
|------|-------|
| `/workspace/*.php`, `*.css`, `*.js` (outside `iahma/`) | Orphan extract of includes/assets — superseded by `iahma/includes` + `iahma/assets` |
| `iahma/demo/**` | SB Admin demo; CDN deps; not production |
| Legacy CDN Font Awesome on mast/demo | Prefer Bootstrap Icons locally |

`iahma/mast/**` — still present and functional against `mastins`; treat as separate until integrated (not deleted).

---

## Gitignored / local-only

| Path | Notes |
|------|-------|
| `iahma/config.local.php` | Secrets |
| `iahma/storage/logs/*.log`, `login_attempts.json` | Runtime |
| `backups/**` contents | Snapshots |

Optional: `iahma.zip` may exist as a bulk archive; not required for XAMPP install from the `iahma/` tree.
