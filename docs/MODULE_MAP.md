# Module Map — PHP pages

Paths relative to `iahma/`. Role hints match sidebar (`role_as` 1/2/3). “Gate” = uses `authentication.php` unless noted.

| File | Purpose | Role | Notes |
|------|---------|------|-------|
| `login.php` | Login form + rate limit | public | CSRF; upgrades plaintext passwords |
| `logout.php` | End session | any | |
| `authentication.php` | Bootstrap + require login + valid role | — | Included by gated pages |
| `index.php` | Main dashboard (KPIs, charts, alerts) | all | PDO via `dashboard_queries.php` |
| `dashboad1.php` | Legacy dashboard | all | Typo filename; mysqli |
| `index-recharge-legacy.php` | Legacy recharge dashboard view | all | Kept for reference |
| `profile.php` | User profile + password change | all | Escaped; CSRF |
| `search.php` | Global search (circuits, PO, invoice, payment) | all | PDO + `e()` |
| `notifications.php` | PO renewals, unpaid invoices, operator dues | all | PDO + `e()` |
| `download.php` | Safe file download from `upload-image/` | any auth | Path traversal guarded |

## Role 1 — Link operations & operators

| File | Purpose |
|------|---------|
| `addlink.php` / `addlinkcode.php` | Add circuit/link record |
| `linkpinfo.php` | Pending link info |
| `linkstatus.php` | All link status listing |
| `allrecord.php` | All links listing |
| `terminated.php` | Terminated links |
| `shifting.php` / `shiftingcode.php` | Site shifting |
| `operatorstatus.php` | Pending operator info |
| `alloperator.php` | All operators (shows login/password columns) |
| `updateoperator.php` / `updateoperatorcode.php` | Edit operator |

## Role 2 — Finance

| File | Purpose |
|------|---------|
| `addpo.php` / `addpocode.php` | Add purchase order (**poimage not saved**) |
| `postatus.php` | Pending POs |
| `viewallpo.php` | All POs |
| `renewpo.php` / `renewpocode.php` | Renew PO |
| `renewalstatus.php` | PO renewal list |
| `porenewcheck.php` | PO renew check helper |
| `addinvoice.php` / `addinvoicecode.php` | Create invoice |
| `addinvoice1.php` | Invoice form variant |
| `addinvoice2.php` / `addinvoice2code.php` | Second invoice path |
| `invoicestatus.php` | Pending invoices |
| `viewallinvoice.php` / `viewallinvoice1.php` | Invoice listings |
| `reinvoice.php` / `reinvoicecheck.php` / `reinvoicecopy.php` | Re-invoice flow |
| `addpayment.php` / `addpaymentcode.php` | Operator / uplink payment |
| `receivepayment.php` / `receivepaymentcode.php` | Customer payment receive |
| `paymentstatus.php` / `paymentstatus1.php` | Pending payment lists |
| `viewallpayment.php` | All payments |
| `addexpense.php` / `addexpensecode.php` | Add expense (+ upload) |
| `addexpensestatus.php` | Expense entry launcher |
| `viewallexpense.php` | All expenses |
| `ageing.php` | Receivables ageing buckets | also role 3 |

## Role 3 — Reports & charts

| File | Purpose |
|------|---------|
| `monthwise.php` | Month-wise report |
| `viewinvoicemonthwise.php` | Invoice month-wise |
| `finicialyear.php` | Financial year report — **stub** |
| `allreport.php` | Combined report |
| `allreport1.php` | Combined report 2 — **no auth include** |
| `chart.php` | Charts page — **stub** |
| `ageing.php` | Receivables ageing (shared with role 2) |

## Mast submodule (`mast/`)

| File | Purpose |
|------|---------|
| `viewallmastins.php` | Mast insurance listing (`mastins` DB) |
| `permission.php` / `permissioncode.php` | Permissions |
| `status.php` | Status |
| `invoice.php` | Invoice print/view |
| `includes/db.php` | Hardcoded mysqli to `mastins` |

Not in main sidebar RBAC; treat as separate app area until integrated.

## Demo / template

| Path | Purpose |
|------|---------|
| `demo/*` | SB Admin demo HTML/PHP — not production |

## Includes & assets (not pages)

| Path | Purpose |
|------|---------|
| `includes/*` | App framework + layout |
| `assets/*` | App CSS/JS + vendor bundles |
| `css/*`, `js/*` | DataTables / jQuery / legacy styles |
| `config.example.php` | Config template |
| `config.local.php` | Local secrets (gitignored) |
