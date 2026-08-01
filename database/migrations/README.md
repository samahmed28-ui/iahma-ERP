# Database Migrations

## Rules

1. Never edit or delete the original dump `progretiontracker.sql`.
2. Every schema change lives in a numbered file: `001_description.sql`, `002_...`.
3. Do not rename production tables/columns solely to fix spelling (`expanses`, `operato`, `progretion`, etc.).
4. Prefer additive, reversible changes. Avoid foreign keys until a data-integrity report confirms feasibility.
5. Do not run destructive migrations against live production data during development.

## Required sections in every migration file

```sql
-- Purpose:
-- Preconditions:
-- Backup warning: Take a full DB backup before applying.
--
-- ========== FORWARD ==========
-- ... SQL ...
--
-- ========== ROLLBACK ==========
-- ... SQL or clear instructions ...
```

## Planned migrations (after dump analysis)

| ID | Tentative purpose |
|----|-------------------|
| 001 | Widen `user.password` for `password_hash` (e.g. VARCHAR(255)) |
| 002 | Create `audit_logs` table |
| 003 | Optional `user.last_login` / settings table |
| 004+ | Performance indexes (CKT ID, PO, invoice, dates) after query review |

Exact SQL will be authored only after inspecting `progretiontracker.sql`.
