# Blocker: Incomplete Source Upload

**Status:** Still blocked — only layout/assets uploaded; application pages and SQL dump missing  
**Date:** 2026-08-01 (re-check)  
**Repo:** `samahmed28-ui/iahma-ERP`  
**Latest upload commit:** `5c654cb` — “Add files via upload”

## What arrived (22 files on `main`)

These look like shared layout + vendor assets (paths flattened to repo root):

| File | Role |
|------|------|
| `db.php` | MySQLi connection to database `progretiontracker` (XAMPP defaults) |
| `header.php` | HTML head; includes `includes/navbar-top.php`, `includes/sidebar.php` |
| `navbar-top.php` | Top nav; session user; logout → `/logout.php` |
| `sidebar.php` | Role-based menu (roles 1 / 2 / 3) |
| `footer.php` | Footer close tags |
| `scripts.php` | jQuery/DataTables/Bootstrap CDN + GST/TDS/payment calc scripts |
| `styles.css`, `style.css`, `demo.css` | Styles (SB Admin style) |
| `jquery-3.7.1.min.js`, DataTables assets, chart demos, `script.js`, `scripts.js` | Front-end assets |

### Useful signals from these files

- App brand: **IAHMA TECHNOLOGY / IAHMA TECH**
- DB name: **`progretiontracker`**
- Session keys: `$_SESSION['auth_user']`, `$_SESSION['auth_role']`, `auth_user['user_name']`
- Roles: `1` = Links/Operators, `2` = PO/Invoice/Payment/Expense, `3` = Reports (+ Charts)
- Includes expected under `includes/` and assets under `css/`, `js/` (upload put them at root instead)
- Font Awesome + Bootstrap 5.2.3 + Chart.js loaded from CDN in layout

## Still missing (required)

### 1. Application PHP pages referenced by `sidebar.php` (none present)

**Core**
- `index.php` (Dashboard)
- `logout.php` (and login / `iahmatech.php` if used)

**Role 1 — Links / Operators**
- `addlink.php`
- `linkpinfo.php`
- `terminated.php`
- `linkstatus.php`
- `operatorstatus.php`
- `alloperator.php`
- (operator add currently points at placeholder `401.html`)

**Role 2 — PO / Invoice / Payment / Expense**
- `postatus.php`, `addpo.php`, `renewalstatus.php`, `renewpo.php`, `viewallpo.php`
- `invoicestatus.php`, `reinvoice.php`, `viewallinvoice.php`
- `paymentstatus.php`, `receivepayment.php`, `viewallpayment.php`
- `addexpensestatus.php` (also referenced as `addexpense.php` in one place), `viewallexpense.php`
- `addpayment.php` (dashboard active state)

**Role 3 — Reports**
- `monthwise.php`, `finicialyear.php`, `allreport.php`, `chart.php`

Also expected from the original brief but not yet in sidebar upload:
- Shifting, mast, pending link info variants, uploaded document handlers, etc. — upload the **entire** working `iahma` folder so nothing is omitted.

### 2. Database dump

- `progretiontracker.sql` — **not in the repository**

### 3. Folder structure / other assets

Upload the real project tree, for example:

```
iahma/
  index.php
  addlink.php
  ...all other pages...
  includes/          (header, sidebar, footer, scripts, db, …)
  css/
  js/
  uploads/           (optional; can omit real customer docs if private)
progretiontracker.sql
```

Prefer uploading a **zip of the full `iahma` folder** plus the SQL dump so GitHub web upload does not miss files.

## Why modernization still cannot start

Without the page PHP files and SQL dump we cannot:

- Preserve business calculations and workflows
- Audit queries, forms, uploads, GST/TDS logic beyond the shared JS snippets
- Create a truthful backup of the working application
- Keep existing URLs and production data relationships intact

## How to finish the upload

1. On your PC, zip the complete working application folder and the SQL dump.
2. Push to this repo (CLI preferred for many files):

```bash
git clone https://github.com/samahmed28-ui/iahma-ERP.git
cd iahma-ERP
# copy full iahma/ tree and progretiontracker.sql
git add iahma progretiontracker.sql
git commit -m "Add complete IAHMA application and database dump"
git push origin main
```

3. Reply here once the commit is visible on GitHub. The agent will re-check and begin Phase 1 audit immediately.
