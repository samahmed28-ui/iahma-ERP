# Security Findings & Remediations

Based on code under `iahma/` and dump `progretiontracker.sql`. Passwords from the dump are **not** reproduced here.

---

## Critical / High — remediated

| Finding | Was | Remediation applied |
|---------|-----|---------------------|
| Plaintext app passwords + `varchar(20)` | Dump stores short plaintext; bcrypt cannot fit | Migration **001** widens to 255; `auth_attempt()` verifies hash or plaintext then upgrades via `password_hash` |
| External / missing login | Auth was session-only without a reliable login surface | Internal `login.php` with CSRF, rate limit (8/IP/15m), session regenerate |
| Open write endpoints | POST handlers trusted input | `auth_require_role`, `require_csrf`, PDO prepared statements, transactions on multi-write |
| Session cookies | Default PHP session | HttpOnly, SameSite=Lax, Secure on HTTPS, custom name |
| Upload risks | Unvalidated moves | `store_upload()` — blocked script extensions, allow-list MIME, size cap |
| Arbitrary file read | Direct links to uploads | `download.php` realpath containment under `upload-image/` |
| Credential leakage in config | Hardcoded DB in old includes | `config.local.php` gitignored; example template only |
| Missing security headers | None | `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy` in bootstrap |
| No audit trail | None | Migration **002** + `audit_log()` on login/logout/mutations |

---

## High / Medium — still open

| Finding | Risk | Recommended fix |
|---------|------|-----------------|
| Listing pages echo unescaped DB fields | Stored XSS | Progressive `e()` on all `view*` / `*status` / `all*` tables |
| Legacy mysqli concatenated SQL on listings | SQLi if filters/params grow | PDO prepared statements |
| `allreport1.php` skips `authentication.php` | Unauthenticated data exposure | Add auth + `auth_require_role(['3'])` |
| Operator passwords shown on `alloperator.php` | Credential disclosure to any role-1 user | Mask/remove column; encrypt at rest |
| Mast `includes/db.php` hardcoded root/empty password + DB `mastins` | Credential exposure; separate attack surface | Use shared config; require main auth |
| Mast / demo CDN (Font Awesome / jsDelivr) | Supply-chain / offline failure | Bundle locally like main app |
| `audit.php` inserts column `meta` but migration defines `meta_json` | Audits silently fail (caught) | Align INSERT with schema; add `user_agent` if desired |
| Dump emails/passwords in SQL file | Credential leak if dump shared | Restrict dump access; rotate after import |
| User email with embedded space | Login failure / account lockout for that user | Fix row in DB (see KNOWN_ISSUES) |
| `APP_DEBUG=true` in local example | Info disclosure if used in prod | Set `APP_ENV=production`, `APP_DEBUG=false` on deploy |

---

## Low / hygiene

| Finding | Notes |
|---------|-------|
| Orphan root PHP with CDN scripts | Not served if only `iahma/` is in htdocs; delete from packages |
| `demo/` template CDN | Exclude from production deploy |
| No CSRF on GET mutation patterns | Prefer POST-only for state changes (most writes already POST) |
| Rate limit file-backed | Fine for XAMPP; consider Redis/DB for multi-server |
| `operato.lpassword` plaintext in DB | Historical ISP secrets — vault or encrypt in a later phase |

---

## Password go-live rules

1. Run migration **001** before any login that upgrades hashes.
2. On first successful login with a legacy plaintext password, the app upgrades it to `password_hash`.
3. Agent/test environments may have reset all users to a shared test hash — **production must use original dump passwords or an admin SQL reset before go-live**. Do not document or commit production passwords.
4. After go-live, prefer password changes via `profile.php` (or controlled SQL with `password_hash` output).
