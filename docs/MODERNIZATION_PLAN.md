# Modernization Plan

**Status:** Ready to execute after Phase 1 audit unblocks.

## Principles

- Progressive refactor, not uncontrolled rewrite
- Preserve table/column names, stored values, and business calculations
- Keep server-rendered PHP + Bootstrap 5 + vanilla JS + MySQL
- Compatible with PHP 8.2, Apache/XAMPP, Windows subdirectory install (`/iahma/`)
- Migrations only under `database/migrations/` with rollback guidance

## Ordered phases

1. **Audit** — inventory pages, auth, queries, uploads, CDNs, gaps  
2. **Config & DB layer** — PDO, env-based credentials, helpers  
3. **Auth / sessions / RBAC** — internal `login.php` if external login missing; password_hash migration  
4. **Design system & layout** — shared includes, local Bootstrap/icons/Chart.js  
5. **Navigation** — role-filtered sidebar sections  
6. **Dashboard** — real KPIs + charts  
7. **Links & operators** — listings, detail tabs, forms  
8. **PO module** — pending, renewals, expiry alerts  
9. **Invoice module** — create, re-invoice, status  
10. **Payments & expenses** — receivables, partial payments, TDS/GST  
11. **Reports** — monthly, Indian FY, ageing  
12. **Mast module**  
13. **Search, notifications, audit log, exports**  
14. **Security review**  
15. **PHP lint + workflow testing**  
16. **Installation & user documentation**

## Design direction (confirmed)

- Enterprise navy/slate + blue accent
- Status colours: green / amber / red
- Indian currency (₹) and readable dates (`01 Aug 2026`)
- Compact data-dense admin UI; cards only where interactive
- Locally bundled assets for offline XAMPP use
