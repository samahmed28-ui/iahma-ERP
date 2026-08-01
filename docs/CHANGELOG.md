# Changelog

All notable modernization work for IAHMA TECHNOLOGY progression tracker / ERP.

## [Unreleased] — 2026-08-01

### Added

- `docs/BLOCKER_MISSING_SOURCE.md` — documents missing `iahma/` and `progretiontracker.sql`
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
