# Implementation plan

## Folder structure (confirmed)

MVC-like PHP layout under `app/` (Config, Controllers, Models, Services, Helpers, Middleware, Validators), `views/`, `public/` front controller, `database/` SQL, `storage/` runtime files, browser `install.php`.

## Database

Normalized InnoDB/utf8mb4 schema in `database/schema.sql` covering users/roles/permissions, LCO core + related tables, masters, documents, interactions/follow-ups, import/export history, activity logs, settings, backups. Seed data in `database/seed.sql` (Indian states/UTs, roles, permissions, services, document categories, sample districts/cities/PINs).

## Key files created

- Bootstrap & config: `bootstrap/app.php`, `config.example.php`, `install.php`
- Core services: Auth, Session, Csrf, Router, Settings, AuditLog, FileUpload, LcoCodeGenerator, ErrorHandler
- Models: User, Master, Lco, Dashboard
- Controllers: Auth, Dashboard, Lco, Api, Document, Interaction, Followup, Report, User, Settings, Master, Import, Backup, Audit
- Views: layouts, auth, dashboard, lcos, users, settings, masters, reports, import, backup, audit, followups, errors
- Assets: `public/assets/css/app.css`, `public/assets/js/app.js` (+ jQuery/DataTables)

## Phase status

All six phases implemented and smoke-tested against MariaDB + PHP built-in server.
