# IAHMA ERP / Progression Tracker

Business application for **IAHMA TECHNOLOGY** — telecom / connectivity operations, PO, invoicing, payments, expenses and reporting.

Stack target: **PHP 8.2 · MySQL/MariaDB · Apache/XAMPP · Bootstrap 5** (server-rendered PHP; no Laravel/React migration).

## Current status

**Blocked on missing source assets.**

This repository currently does not contain:

- the `iahma/` PHP application folder  
- the `progretiontracker.sql` MySQL dump  

Modernization cannot start safely until both are added. Details: [docs/BLOCKER_MISSING_SOURCE.md](docs/BLOCKER_MISSING_SOURCE.md).

## Documentation

| Document | Purpose |
|----------|---------|
| [docs/BLOCKER_MISSING_SOURCE.md](docs/BLOCKER_MISSING_SOURCE.md) | What to upload and why work is paused |
| [docs/CURRENT_SYSTEM_AUDIT.md](docs/CURRENT_SYSTEM_AUDIT.md) | Full system audit (pending source) |
| [docs/MODULE_MAP.md](docs/MODULE_MAP.md) | Page / module map |
| [docs/DATABASE_MAP.md](docs/DATABASE_MAP.md) | Schema map |
| [docs/MODERNIZATION_PLAN.md](docs/MODERNIZATION_PLAN.md) | Implementation order |
| [docs/SECURITY_FINDINGS.md](docs/SECURITY_FINDINGS.md) | Security findings |
| [docs/CHANGELOG.md](docs/CHANGELOG.md) | File-level changelog |
| [docs/KNOWN_ISSUES.md](docs/KNOWN_ISSUES.md) | Open issues |
| [database/migrations/README.md](database/migrations/README.md) | Migration conventions |

## How to provide the application

1. Push or attach the `iahma/` folder (full PHP app as used in production).  
2. Place `progretiontracker.sql` at the repository root (do not alter the dump).  
3. Re-run / continue the cloud agent modernization task.

After assets arrive, work proceeds: audit → backup → config/auth → shared layout → modules → security → tests → XAMPP docs.
