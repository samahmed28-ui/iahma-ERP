# Modernization Plan

**Status:** Foundation + secured write paths + dashboard/search/notifications delivered. Listing pages and mast/reports stubs remain progressive work.

## Principles

- Progressive refactor, not uncontrolled rewrite
- Preserve table/column names, stored values, and business calculations
- Keep server-rendered PHP + Bootstrap 5 + vanilla JS + MySQL
- Compatible with PHP 8.2, Apache/XAMPP, Windows subdirectory install (`/iahma/`)
- Migrations only under `database/migrations/` with rollback guidance

## Design direction

- Enterprise navy/slate + blue accent (`assets/css/app.css`)
- Status colours: green / amber / red
- Indian currency (₹) and readable dates (`01 Aug 2026`)
- Compact data-dense admin UI; cards only where interactive
- Locally bundled assets for offline XAMPP use

---

## Done

| Phase | Delivered |
|-------|-----------|
| Audit | Source under `iahma/`; dump mapped; integrity report |
| Config & DB | `config.example.php` / `config.local.php`, PDO + mysqli bridge, helpers |
| Auth / sessions / RBAC | Internal `login.php`, session hardening, role sidebar, password_hash + legacy upgrade |
| Design system & layout | Shared includes; local Bootstrap/icons/Chart.js |
| Navigation | Role-filtered sidebar (1/2/3) |
| Dashboard | Real KPIs + Chart.js on `index.php` |
| Write handlers | CSRF, prepared statements, transactions, role checks on `*code.php` forms |
| Search / notifications / profile / download | New/modern pages |
| Ageing report | `ageing.php` for roles 2 & 3 |
| Migrations | 001–004 (password width, audit_logs, last_login/settings, indexes) |
| Uploads | `store_upload()` + path-safe `download.php` |
| Docs | Installation, security, module map, testing, etc. |

## Remaining (ordered)

1. **XSS hardening** — wrap listing `echo`s with `e()` progressively (`view*`, `*status`, `all*`).
2. **Listing PDO** — migrate mysqli string SQL on read pages to prepared statements.
3. **Fix stubs** — implement `finicialyear.php` and `chart.php` using helpers + Chart.js.
4. **Auth gap** — gate `allreport1.php` with `authentication.php` (+ role 3).
5. **Audit column** — align `audit.php` with `meta_json` (and optional `user_agent`) from migration 002.
6. **PO image** — wire `store_upload` in `addpocode.php` for `poimage`.
7. **Data cleanup** — email typo, orphan `cktid`s, zero-dates (see DATA_INTEGRITY_REPORT).
8. **Mast module** — shared config/auth; drop hardcoded DB credentials; local icons.
9. **Operator secrets** — stop displaying `lpassword` on listings; encrypt or vault.
10. **Optional FKs / UNIQUE** — only after orphan cleanup.
11. **Housekeeping** — remove or archive root-level orphan files and unused `demo/` from deploy packages.

## Out of scope (for now)

- Full SPA rewrite
- Changing business table/column names
- Enforcing FKs on dirty historical data
