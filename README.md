# IAHMA Technology — Circuit / Billing Tracker

PHP + MySQL (MariaDB) application for broadband circuit inventory, purchase orders, invoicing, payments, expenses, and role-based reporting. Stack: server-rendered PHP 8.x, Bootstrap 5, jQuery/DataTables, Chart.js, MySQL via mysqli (legacy pages) and PDO (modernized paths).

## Quick start (XAMPP / Windows)

1. Copy the `iahma/` folder into `C:\xampp\htdocs\iahma`.
2. Import `progretiontracker.sql` into MySQL (database name `progretiontracker`).
3. Run SQL migrations **001 → 004** in order from `database/migrations/`.
4. Copy `iahma/config.example.php` → `iahma/config.local.php` and set DB credentials.
5. Ensure `iahma/upload-image/` and `iahma/storage/logs/` are writable.
6. Open **http://localhost/iahma/login.php**.

Full steps: **[docs/INSTALLATION_XAMPP.md](docs/INSTALLATION_XAMPP.md)**.

## Documentation

| Doc | Purpose |
|-----|---------|
| [docs/INSTALLATION_XAMPP.md](docs/INSTALLATION_XAMPP.md) | Windows XAMPP install |
| [docs/CURRENT_SYSTEM_AUDIT.md](docs/CURRENT_SYSTEM_AUDIT.md) | Auth, modules, includes, CDN, gaps |
| [docs/MODULE_MAP.md](docs/MODULE_MAP.md) | PHP pages → purpose |
| [docs/DATABASE_MAP.md](docs/DATABASE_MAP.md) | Schema / joins from SQL dump |
| [docs/DATA_INTEGRITY_REPORT.md](docs/DATA_INTEGRITY_REPORT.md) | Data quality findings |
| [docs/MODERNIZATION_PLAN.md](docs/MODERNIZATION_PLAN.md) | Done vs remaining |
| [docs/SECURITY_FINDINGS.md](docs/SECURITY_FINDINGS.md) | Findings + remediations |
| [docs/KNOWN_ISSUES.md](docs/KNOWN_ISSUES.md) | Remaining gaps |
| [docs/CHANGELOG.md](docs/CHANGELOG.md) | File inventory of changes |
| [docs/TESTING_CHECKLIST.md](docs/TESTING_CHECKLIST.md) | Manual test checklist |
| [docs/DEPLOYMENT_CHECKLIST.md](docs/DEPLOYMENT_CHECKLIST.md) | Go-live checklist |
| [docs/USER_GUIDE.md](docs/USER_GUIDE.md) | Roles 1 / 2 / 3 |
| [database/migrations/README.md](database/migrations/README.md) | Migration order |

## Layout

```
iahma/                 Application root (deploy this folder)
  includes/            Bootstrap, auth, CSRF, PDO/mysqli, layout
  assets/              Local Bootstrap, icons, Chart.js, app CSS/JS
  mast/                Separate mast-insurance submodule (DB `mastins`)
  upload-image/        Uploaded files
  storage/logs/        App + login-attempt logs
database/migrations/   Ordered SQL migrations
progretiontracker.sql  Reference dump (do not ignore in git)
docs/                  Project documentation
```

## Roles (summary)

| `role_as` | Focus |
|-----------|--------|
| `1` | Link operations & operators |
| `2` | PO, invoices, payments, expenses, ageing |
| `3` | Reports & charts |

See [docs/USER_GUIDE.md](docs/USER_GUIDE.md).

## Passwords (important)

On first successful login with a **legacy plaintext** password (from the original dump), the app upgrades it to `password_hash`. Migration **001** must run first (`password` → `VARCHAR(255)`).

Agent/test environments may have reset hashes for local testing. **Production must use the original dump passwords (or an admin SQL reset) before go-live** — do not rely on test hashes. Never commit real production passwords.
