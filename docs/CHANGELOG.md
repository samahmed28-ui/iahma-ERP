# Changelog

All notable modernization work for IAHMA TECHNOLOGY progression tracker / ERP.

## [Unreleased] — 2026-08-01

### Observed on `main` (user upload `5c654cb`)

- Layout/assets only: `db.php`, `header.php`, `navbar-top.php`, `sidebar.php`, `footer.php`, `scripts.php`, CSS/JS/DataTables/chart demos
- Still missing: application pages and `progretiontracker.sql`

### Added

- `docs/BLOCKER_MISSING_SOURCE.md` — inventory of partial upload + remaining gaps
- Audit document stubs:
  - `docs/CURRENT_SYSTEM_AUDIT.md`
  - `docs/MODULE_MAP.md`
  - `docs/DATABASE_MAP.md`
  - `docs/MODERNIZATION_PLAN.md`
  - `docs/SECURITY_FINDINGS.md`
  - `docs/KNOWN_ISSUES.md`
- `database/migrations/README.md` — migration conventions
- `.gitignore` — ignore local config, credentials, and upload content patterns
- `backups/.gitkeep` — reserved for pre-change checkpoints once source arrives

### Modified

- `README.md` — project orientation and current blocker status

### Not started (blocked)

- Application PHP modernization
- Design system / layout includes
- Dashboard, modules, security hardening
- Database migrations against production schema
- Testing and XAMPP installation runbooks (beyond stubs)
