# Security Findings

**Status:** Preliminary — full review blocked until complete source and dump are available.

## Confirmed in partial upload

| Finding | Risk | Evidence |
|---------|------|----------|
| Hard-coded DB credentials in `db.php` | Credential leak in git | `root` / empty password / `localhost` / `progretiontracker` |
| `die()` with raw MySQLi connect error | Information disclosure | `db.php` |
| Absolute logout path `/logout.php` | Broken under `/iahma/` subfolder | `navbar-top.php` |
| CDN dependency for Bootstrap / Font Awesome / Chart.js | Offline XAMPP breakage | `header.php`, `scripts.php` |
| Unescaped session name in HTML | XSS if name ever attacker-controlled | `sidebar.php`, `navbar-top.php` |

## Known from task brief (not yet verified in application pages)

| Finding | Risk | Planned remediation |
|---------|------|---------------------|
| External login redirect to `../../iahmatech.php` may be missing | Auth broken / unclear session contract | Add compatible internal `login.php`; document dual support |
| `user.password` likely plaintext/legacy | Credential exposure | Backward-compatible verify → `password_hash` upgrade on login; widen column via migration |
| Operator credential fields present | Sensitive ops data | Mask by default; role-restrict; explicit reveal; do **not** auto-hash until workflow understood |
| Possible SQL built from request params | Injection | PDO prepared statements throughout |
| Unescaped HTML output of DB values | XSS | `e()` / htmlspecialchars helper on all output |
| File uploads (images, PDF, Excel) | RCE / path traversal | finfo MIME checks, extension allowlist, random names, size limits |
| Missing CSRF on state-changing forms | CSRF | Token helpers on all POST forms |
| Possible raw SQL/errors in UI | Information disclosure | Generic user errors; log details in development only |

## Pending verification after source arrives

- Session cookie flags and `session_regenerate_id`
- Authorization checks on every protected page (not link hiding only)
- Hard-coded credentials / Windows paths / absolute domains
- Login throttling
- Clickjacking / MIME sniffing headers
- Direct filesystem path exposure in download links
