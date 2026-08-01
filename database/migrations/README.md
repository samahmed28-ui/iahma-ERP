# Database migrations

Apply against database `progretiontracker` **after** importing `progretiontracker.sql`. Run in numeric order. Take a full backup first.

## Order

| # | File | Purpose |
|---|------|---------|
| 001 | `001_widen_user_password.sql` | Widen `user.password` to `VARCHAR(255)` so `password_hash()` fits. Required before login auto-upgrade. |
| 002 | `002_audit_logs.sql` | Create `audit_logs` table (indexes on user, action, record, created_at). |
| 003 | `003_user_last_login_and_settings.sql` | Add `user.last_login`; create `app_settings` with default company/currency/GST/timezone rows. |
| 004 | `004_performance_indexes.sql` | Non-unique indexes on `CKTID`, PO, invoice, payment, date columns used by listings/dashboard. |

## How to run (phpMyAdmin)

1. Select database `progretiontracker`.
2. Open each file in order → Import / SQL tab → Go.
3. Confirm no errors before starting the next file.

## How to run (mysql CLI)

```bash
mysql -u root -p progretiontracker < 001_widen_user_password.sql
mysql -u root -p progretiontracker < 002_audit_logs.sql
mysql -u root -p progretiontracker < 003_user_last_login_and_settings.sql
mysql -u root -p progretiontracker < 004_performance_indexes.sql
```

## Rollback

Each file includes commented rollback SQL. Prefer restore-from-backup over rolling back **001** after users have hashed passwords (rollback truncates hashes).

## Notes

- Migrations do **not** add foreign keys (orphan/duplicate data — see `docs/DATA_INTEGRITY_REPORT.md`).
- App code swallows audit insert failures if `audit_logs` is missing; still run **002**.
- Re-running **004** will error if indexes already exist — that is expected.
