# IAHMA ERP / Progression Tracker

Business application for **IAHMA TECHNOLOGY** — telecom / connectivity operations, PO, invoicing, payments, expenses and reporting.

Stack target: **PHP 8.2 · MySQL/MariaDB · Apache/XAMPP · Bootstrap 5** (server-rendered PHP; no Laravel/React migration).

## Current status

**Partially unblocked, still incomplete.**

`main` now has layout/include fragments and front-end assets (`db.php`, `header.php`, `sidebar.php`, CSS/JS, etc.), but is **missing**:

- Almost all application PHP pages (`index.php`, `addlink.php`, PO/invoice/payment pages, …)
- `progretiontracker.sql`

See [docs/BLOCKER_MISSING_SOURCE.md](docs/BLOCKER_MISSING_SOURCE.md) for the exact inventory.

## Documentation

| Document | Purpose |
|----------|---------|
| [docs/BLOCKER_MISSING_SOURCE.md](docs/BLOCKER_MISSING_SOURCE.md) | What arrived vs what is still needed |
| [docs/CURRENT_SYSTEM_AUDIT.md](docs/CURRENT_SYSTEM_AUDIT.md) | Full system audit (pending complete source) |
| [docs/MODULE_MAP.md](docs/MODULE_MAP.md) | Page / module map |
| [docs/DATABASE_MAP.md](docs/DATABASE_MAP.md) | Schema map |
| [docs/MODERNIZATION_PLAN.md](docs/MODERNIZATION_PLAN.md) | Implementation order |
| [docs/SECURITY_FINDINGS.md](docs/SECURITY_FINDINGS.md) | Security findings |
| [docs/CHANGELOG.md](docs/CHANGELOG.md) | File-level changelog |
| [docs/KNOWN_ISSUES.md](docs/KNOWN_ISSUES.md) | Open issues |

## Next step

Upload the **complete** `iahma/` application folder and `progretiontracker.sql`, then continue the cloud agent task.
