# Known Issues

Remaining gaps after the 2026-08 modernization pass. Track here until closed.

---

## Application

| Issue | Detail |
|-------|--------|
| Listing XSS | Most `view*`, `*status`, `all*` pages still `echo` row fields without `e()`. Escape progressively. |
| Listing SQL | Same pages use mysqli string queries; not parameterized. |
| `finicialyear.php` | Stub only (empty card). Indian FY helpers exist in `helpers.php` but unused here. |
| `chart.php` | Stub only. Chart.js is bundled; dashboard charts live on `index.php` instead. |
| `allreport1.php` auth | Includes header/db only — **no** `authentication.php`. Anyone who can hit the URL may see joined finance data. |
| PO image not saved | `addpo.php` has `poimage` file input; `addpocode.php` inserts `poimage` as `''` and never calls `store_upload`. Historical rows also often empty. |
| Audit column mismatch | Migration `002` creates `meta_json` (+ `user_agent`); `includes/audit.php` inserts into `meta`. Failures are swallowed — audit rows may never appear until fixed. |
| Mast separate DB | `mast/includes/db.php` connects to `mastins` with hardcoded `root`/empty password; not on main auth/RBAC. |
| Mast / demo CDN | Font Awesome / jsDelivr still remote in mast + demo includes. |
| Font Awesome icons on legacy pages | Listings still use `fa fa-*` classes while main shell uses Bootstrap Icons — icons may render blank. |
| Orphan repo-root files | Loose PHP/CSS/JS at `/workspace` root (zip extract) are not part of the app tree. |
| `dashboad1.php` typo | Legacy filename kept for bookmarks. |

---

## Data (from dump)

| Issue | Detail |
|-------|--------|
| Email typo in user data | `user.id=1` email contains a space: `arcad.account@arcadassoc iates.in` — login with the intended address will fail until corrected. |
| Plaintext / test passwords | Dump has legacy plaintext. After migration 001, first login upgrades. Test envs may have replaced hashes — do not assume test passwords in production. |
| Duplicate / orphan `CKTID` | See `DATA_INTEGRITY_REPORT.md` — blocks safe FK creation. |
| Zero dates `0000-00-00` | Common on `operato.pedate`, some receive dates. |
| Money/date typing | Mixed varchar/int/date; `bbtracker2.POstatus` holds PO number, not status. |
| Operator credentials in clear | `operato.ploginid` / `lpassword` — also displayed on `alloperator.php`. |

---

## Config / ops

| Issue | Detail |
|-------|--------|
| Writable dirs | App needs write access to `upload-image/` and `storage/logs/`. |
| Index re-run | Re-applying migration **004** fails if indexes already exist. |
| PHP extensions | Need `mysqli`, `pdo_mysql`, `mbstring`, `fileinfo`, `json`, `session`. |

---

## Suggested next fixes (smallest first)

1. Add `authentication.php` + role check to `allreport1.php`.
2. Fix `audit.php` column names to match migration 002.
3. Correct the spaced user email in DB.
4. Call `store_upload` from `addpocode.php` for `poimage`.
5. Escape outputs on highest-traffic listing pages.
6. Implement FY + chart stubs or hide their sidebar links until ready.
