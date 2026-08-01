# Current System Audit — IAHMA

Audit date: 2026-08-01. Based on `/workspace/iahma` and `/workspace/progretiontracker.sql`.

---

## 1. Stack

| Layer | Reality |
|-------|---------|
| Runtime | PHP 8.x (`declare(strict_types=1)` on modernized files) |
| Web | Apache / XAMPP subdirectory `/iahma/` |
| DB | MySQL/MariaDB `progretiontracker` (mysqli `$conn` + PDO `db()`) |
| UI | Bootstrap 5 SB Admin layout, Bootstrap Icons, DataTables, Chart.js |
| Assets | **Local** under `iahma/assets/vendor/` and `iahma/css|js/` for main app includes |
| Config | `config.example.php` → `config.local.php` via `includes/config.php` |

---

## 2. Auth & sessions

| Item | Detail |
|------|--------|
| Entry | `login.php` (internal; rate-limited 8 attempts / IP / 15 min via `storage/logs/login_attempts.json`) |
| Gate | `authentication.php` → `includes/bootstrap.php` + `auth_require()` + role ∈ {1,2,3} |
| Session keys | `authentication`, `auth_role`, `auth_user` (`user_id`, `user_name`, `user_email`, `user_fullname`) |
| Cookie | HttpOnly, SameSite=Lax, Secure when HTTPS; name `iahma_session` |
| Passwords | `password_verify` for bcrypt/argon; legacy plaintext compare then **auto-upgrade** to `password_hash` |
| Logout | `logout.php` → `auth_logout()` + audit |
| Profile | `profile.php` — view info, change password (CSRF + current password check) |
| RBAC | Sidebar filtered by role; write handlers use `auth_require_role([...])` |

**Gap:** `allreport1.php` does **not** include `authentication.php` (unauthenticated if reachable). Mast module uses its own DB/session patterns and is not wired to main auth.

---

## 3. Shared includes (`iahma/includes/`)

| File | Role |
|------|------|
| `bootstrap.php` | Loads config, helpers, db, csrf, flash, audit, auth, upload; `auth_boot()`; security headers |
| `config.php` | Loads local/example config; `app_base_path()`, `app_web_base()` |
| `db.php` | Global mysqli `$conn` + PDO `db()` |
| `auth.php` | Login, require, role, logout |
| `csrf.php` | Token field + `require_csrf()` |
| `flash.php` | One-shot messages |
| `audit.php` | Best-effort `audit_logs` insert |
| `helpers.php` | `e()`, `url()`, `asset()`, `format_inr()`, Indian FY, `app_log()` |
| `upload.php` | `store_upload()` — ext/MIME/size checks |
| `dashboard_queries.php` | KPI / chart / alert queries for dashboard & notifications |
| `status.php` | Status badge HTML |
| `header.php` / `footer.php` / `navbar-top.php` / `sidebar.php` / `scripts.php` | Layout shell |

Security headers from bootstrap: `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`.

---

## 4. CDN / offline assets

| Area | Status |
|------|--------|
| Main `includes/header.php` + `scripts.php` | Local Bootstrap 5, Bootstrap Icons, jQuery, DataTables, Chart.js — **no CDN** |
| `login.php` | Local Bootstrap + app CSS |
| `iahma/demo/*` | Still references jsDelivr / Font Awesome CDN (template leftovers) |
| `iahma/mast/includes/header.php` | Still loads Font Awesome from CDN |
| Repo root loose files (`/workspace/header.php`, `scripts.php`, etc.) | Orphaned extract leftovers with CDNs — **not** used by `iahma/` app |

---

## 5. Modules (functional)

| Module | Pages (representative) | Modernization |
|--------|------------------------|---------------|
| Dashboard | `index.php`, legacy `dashboad1.php`, `index-recharge-legacy.php` | Real KPIs/charts on `index.php` |
| Links | `addlink*`, `linkstatus`, `linkpinfo`, `terminated`, `allrecord`, `shifting*` | Forms/handlers hardened; listings still legacy mysqli + unescaped echo |
| Operators | `alloperator`, `operatorstatus`, `updateoperator*` | Handler secured; listing shows operator passwords in clear |
| PO | `addpo*`, `postatus`, `viewallpo`, `renewpo*`, `renewalstatus`, `porenewcheck` | Handlers CSRF/PDO; **PO image not stored** (empty `poimage`) |
| Invoices | `addinvoice*`, `invoicestatus`, `viewallinvoice*`, `reinvoice*` | Handlers secured; listings legacy |
| Payments | `addpayment*`, `receivepayment*`, `paymentstatus*`, `viewallpayment` | Handlers secured; uploads via `store_upload` on expense/payment images |
| Expenses | `addexpense*`, `addexpensestatus`, `viewallexpense` | Handler secured |
| Reports | `monthwise`, `viewinvoicemonthwise`, `allreport`, `allreport1`, `finicialyear`, `ageing` | `ageing.php` new/modern; FY + chart stubs empty; `allreport1` auth gap |
| Search / alerts | `search.php`, `notifications.php` | Modern PDO + escaping |
| Downloads | `download.php` | Path-safe serve from `upload-image/` |
| Mast | `mast/*` | Separate DB `mastins`; not integrated |

---

## 6. Write-path security (done)

POST `*code.php` handlers and key forms:

- `auth_require_role`
- `require_csrf` / `csrf_field` on forms
- PDO prepared statements + transactions where multi-write
- `audit_log` on mutations
- Secure uploads on payment/expense images

---

## 7. Gaps (summary)

1. Most listing/status pages still `echo` DB fields without `e()` (XSS risk).
2. Most listings still use raw mysqli SQL (injection risk if filters become dynamic).
3. `finicialyear.php` and `chart.php` are empty stubs.
4. `allreport1.php` missing auth include.
5. Mast module: hardcoded credentials, separate DB, CDN Font Awesome.
6. `audit.php` INSERT column `meta` vs migration column `meta_json` (audit may silently no-op).
7. User email typo in dump: space in `arcad.account@arcadassoc iates.in`.
8. Operator credentials displayed on `alloperator.php`.
9. No FKs / unique constraints; data integrity issues documented separately.
10. Root-level orphan PHP/CSS/JS outside `iahma/` (zip extract noise).

Details: `KNOWN_ISSUES.md`, `SECURITY_FINDINGS.md`, `DATA_INTEGRITY_REPORT.md`.
