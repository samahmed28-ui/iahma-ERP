# Deployment Checklist

Use before promoting a build beyond local XAMPP.

---

## Pre-deploy

- [ ] Full DB backup (schema + data)
- [ ] Backup current `iahma/` tree (or use `backups/`)
- [ ] Confirm deploy package is the `iahma/` app only (exclude `demo/`, orphan root files)
- [ ] `progretiontracker.sql` + migrations 001–004 available
- [ ] Review `KNOWN_ISSUES.md` / `SECURITY_FINDINGS.md` for accept/defer decisions

## Database

- [ ] Import dump on target (or restore backup of cleaned DB)
- [ ] Apply migrations **001 → 004** in order
- [ ] Fix user email typo if that account is needed
- [ ] Confirm password strategy:
  - [ ] Original dump plaintext (users log in once → auto-hash), **or**
  - [ ] Admin-set hashes via SQL using `password_hash` output
  - [ ] **Do not** ship agent test hashes to production
- [ ] Verify `audit_logs` and `app_settings` exist; note audit column mismatch until code fix

## Application config

- [ ] `config.local.php` present (not in git); credentials correct
- [ ] `APP_ENV=production`, `APP_DEBUG=false`
- [ ] `APP_URL` set if auto-detect is wrong behind reverse proxy
- [ ] `APP_TIMEZONE=Asia/Kolkata` (or site preference)
- [ ] Upload max size matches PHP `upload_max_filesize` / `post_max_size`

## Filesystem

- [ ] `upload-image/` writable by web user
- [ ] `storage/logs/` writable
- [ ] No world-writable `config.local.php`
- [ ] PHP extensions: mysqli, pdo_mysql, mbstring, fileinfo, json, openssl

## Apache / PHP

- [ ] Document root or alias points at `iahma/`
- [ ] HTTPS preferred; session Secure cookie activates on HTTPS
- [ ] Directory listing disabled
- [ ] Consider denying web access to `storage/logs/` and `config.local.php` via Apache rules

## Smoke test (production)

- [ ] Login / logout
- [ ] Role sidebar correct for one user per role
- [ ] One write path per major module (PO, invoice, payment)
- [ ] Upload + download
- [ ] Dashboard KPIs non-zero or zero without errors
- [ ] Logs writing; no password material in logs

## Post-deploy

- [ ] Rotate any credentials that were in shared dumps
- [ ] Schedule DB backups
- [ ] Monitor `storage/logs/app.log` for first 24–48h
- [ ] Plan remediation for open items: `allreport1` auth, listing `e()`, PO image, audit column, mast integration

## Rollback

1. Restore previous `iahma/` files.
2. Restore DB backup (preferred over reverse-migrating 001 after hashes exist).
3. Clear sessions / ask users to re-login.
