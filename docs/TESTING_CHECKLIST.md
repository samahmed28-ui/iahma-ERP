# Testing Checklist

Manual checks for XAMPP after import + migrations 001–004 + `config.local.php`.

---

## A. Install & auth

- [ ] `login.php` loads (local CSS/JS, no CDN errors)
- [ ] Wrong password shows generic error; after 8 failures / 15 min IP is rate-limited
- [ ] Valid legacy plaintext login succeeds and password column becomes a bcrypt/argon hash
- [ ] Second login works with the **same** password (hash verify path)
- [ ] Invalid role / empty session redirects to login
- [ ] Logout clears session; protected URL redirects to login
- [ ] CSRF: submitting login without token fails safely

## B. Roles

| Check | Role 1 | Role 2 | Role 3 |
|-------|--------|--------|--------|
| Sees Dashboard | ☐ | ☐ | ☐ |
| Sees Link / Operator menus | ☐ | — | — |
| Sees PO / Invoice / Payment / Expense | — | ☐ | — |
| Sees Reports / Charts | — | — | ☐ |
| Profile + Notifications | ☐ | ☐ | ☐ |
| Role 1 cannot POST to `addpocode.php` | ☐ | | |
| Role 2 cannot open role-1-only write if enforced | | ☐ | |

## C. Dashboard / search / notifications

- [ ] `index.php` KPIs load without SQL errors
- [ ] Charts render (Chart.js local)
- [ ] Top search → `search.php` returns circuits / PO / invoice hits
- [ ] `notifications.php` lists renewals / unpaid / operator dues
- [ ] `profile.php` shows user; password change with wrong current password fails; with correct succeeds

## D. Role 1 workflows

- [ ] Add link (`addlink.php`) → success flash; row visible on listing
- [ ] Update operator; shifting form saves
- [ ] Listings: `linkstatus`, `alloperator`, `terminated` load DataTables

## E. Role 2 workflows

- [ ] Add PO → `porecord1` + `bbtracker2.POstatus` updated  
  - [ ] Note: image upload currently **not** persisted (`poimage` empty) — expected until fixed
- [ ] Renew PO
- [ ] Add invoice / re-invoice paths
- [ ] Receive payment; balance updates
- [ ] Add payment (operator) with image upload → file under `upload-image/`; download via `download.php`
- [ ] Add expense with upload
- [ ] `ageing.php` buckets show unpaid invoices

## F. Role 3 workflows

- [ ] `monthwise.php` / `allreport.php` load
- [ ] `finicialyear.php` / `chart.php` load but are stubs (empty content OK for now)
- [ ] **Known fail until fixed:** `allreport1.php` accessible without login — document as defect

## G. Security smoke

- [ ] Direct hit to a `*code.php` via GET redirects / no write
- [ ] Tampered CSRF on form POST rejected
- [ ] `download.php?f=../config.local.php` rejected
- [ ] With `APP_DEBUG=false`, DB errors do not dump credentials

## H. Mast (if used)

- [ ] `mastins` DB imported; page loads
- [ ] Expect separate auth until integrated — treat as known gap

## I. Regression notes

Record environment: PHP version, XAMPP version, browser, whether dump passwords or test hashes were used.
