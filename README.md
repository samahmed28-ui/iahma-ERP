# LCO Management System

Production-ready PHP application for managing Local Cable Operators (LCOs), including contacts, service areas, services, documents, follow-ups, reports, CSV import/export, audit logs, backups, and role-based access control.

**Stack:** PHP 8.2+ · MySQL 8 / MariaDB · Bootstrap 5 · Vanilla JS · PDO · DataTables · Chart.js · Font Awesome  
**Target environment:** XAMPP (Apache + MySQL/MariaDB)

Application URL (XAMPP):

```text
http://localhost/lco-management/public
```

or, if the Apache document root / rewrite points at the project:

```text
http://localhost/lco-management/
```

---

## Features (Version 1)

- Secure login (username or email), password hashing, CSRF, sessions, login attempt tracking
- Roles: Super Admin, Admin, Data Entry, Viewer (database-driven permissions)
- LCO master with multi-step form, soft delete, status history, duplicate detection
- Many-to-many service areas and services
- Multiple contact persons (one primary)
- Document upload/verification with expiry alerts
- Notes, interactions, follow-ups, profile timeline
- Dashboard cards and Chart.js charts from live data
- Reports with CSV / Excel-compatible / print export
- Controlled CSV import with validation preview
- Master data (states, districts, cities, PIN, MSO, ISP, etc.)
- Application settings, backups/restore, immutable activity logs

---

## Project structure

```text
lco-management/
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   ├── Helpers/
│   ├── Middleware/
│   └── Validators/
├── public/                 # Web root
│   ├── index.php
│   ├── assets/
│   └── uploads/
├── views/
├── database/
│   ├── schema.sql
│   └── seed.sql
├── storage/
│   ├── logs/
│   ├── exports/
│   ├── imports/
│   └── backups/
├── docs/
├── bootstrap/app.php
├── config.example.php
├── config.local.php        # local only (gitignored)
├── install.php
├── .htaccess
└── README.md
```

---

## XAMPP installation

### 1. Prerequisites

- XAMPP with PHP **8.2+** (or 8.3), Apache, MySQL/MariaDB
- PHP extensions: `pdo_mysql`, `mbstring`, `json`, `fileinfo`, `openssl`, `session`, `gd` (recommended)

### 2. Place the project

Copy this project into your XAMPP `htdocs` folder as `lco-management`:

```text
C:\xampp\htdocs\lco-management\          (Windows)
/opt/lampp/htdocs/lco-management/        (Linux)
/Applications/XAMPP/htdocs/lco-management/ (macOS)
```

### 3. Create the database (optional if using installer)

1. Start Apache and MySQL from the XAMPP control panel.
2. Open phpMyAdmin → create database `lco_management` (utf8mb4_unicode_ci), **or**
3. Use the browser installer which can create it for you.

### 4. Browser installer (recommended)

1. Open: `http://localhost/lco-management/install.php`
2. Complete the steps:
   - Requirements check
   - Database / base URL configuration (writes `config.local.php`)
   - Schema + seed import
   - Super Admin account creation
3. After success, `.installed` is created and the installer is locked.
4. Log in and **change the Super Admin password immediately**.

### 5. Manual SQL setup (alternative)

```bash
# From MySQL / MariaDB client
CREATE DATABASE lco_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lco_management;
SOURCE database/schema.sql;
SOURCE database/seed.sql;
```

Copy configuration:

```bash
cp config.example.php config.local.php
```

Edit `config.local.php`:

```php
'db' => [
    'host' => '127.0.0.1',
    'port' => 3306,
    'name' => 'lco_management',
    'username' => 'root',
    'password' => '',           // XAMPP default is empty
],
'app' => [
    'base_url' => 'http://localhost/lco-management/public',
    'debug' => true,            // set false in production
],
```

Create the first Super Admin (example):

```sql
INSERT INTO users (role_id, username, email, password_hash, full_name, is_active, force_password_change)
VALUES (
  1,
  'superadmin',
  'admin@example.com',
  -- generate with: php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT);"
  '$2y$10$REPLACE_WITH_HASH',
  'Super Admin',
  1,
  1
);
```

Create lock file:

```bash
echo "installed" > .installed
```

### 6. Folder permissions

Ensure these are writable by Apache/PHP:

- `storage/logs`
- `storage/exports`
- `storage/imports`
- `storage/backups`
- `public/uploads` (and subfolders)

On Linux:

```bash
chmod -R 775 storage public/uploads
```

### 7. Apache notes

- `public/` is the intended document root / front controller.
- Root `.htaccess` rewrites into `public/` when `AllowOverride All` is enabled for `htdocs`.
- If rewrites are unavailable, use the `/public` URL directly.
- Uploaded files under `public/uploads` are blocked from PHP execution via `.htaccess`.

---

## Default login (after installer / demo setup)

| Field | Value |
|-------|--------|
| Username | `superadmin` |
| Password | the password you set in the installer |

**Change this password immediately after first login.**

Demo role accounts (if seeded by the development environment):

| Username | Password | Role |
|----------|----------|------|
| `admin` | `Admin@123` | Admin |
| `dataentry` | `Entry@123` | Data Entry |
| `viewer` | `Viewer@123` | Viewer |

Demo LCO records are marked with **DEMO DATA** in remarks and can be archived/deleted safely.

---

## How to test (XAMPP)

1. Open `http://localhost/lco-management/public/login`
2. Log in as Super Admin
3. Confirm dashboard cards/charts show real counts
4. **LCOs → Add LCO** — complete tabs, assign areas/services/contacts, save
5. Open the profile — upload a PDF/JPG document, add a note and follow-up
6. Try filters on the LCO list (state + status + mobile together)
7. Attempt duplicate save with an existing mobile — confirm warning appears
8. Log in as Viewer — confirm create/users/settings are blocked (403)
9. Run a report and export CSV
10. Use **CSV Import** with the downloadable template
11. Create a backup from **Backup**
12. Check **Activity Logs** for login/create/export events

---

## Security notes

- Passwords use `password_hash()` / `password_verify()` (never plain text)
- CSRF token required on all state-changing forms
- PDO prepared statements only
- Output escaping via `e()` helper
- Permission checks on every protected route
- Soft delete for LCOs; permanent delete restricted to Super Admin
- Sensitive fields (PAN/bank/Aadhaar category docs) gated by `lco.sensitive`
- Production: set `app.debug` to `false` and use a strong `app.key`

---

## Backup and restore

1. Super Admin / Admin: **Backup** → Generate backup (SQL dump under `storage/backups`)
2. Download from the backup list
3. Restore is **Super Admin only**, requires typing `RESTORE` and `YES`
4. Restore never runs silently — double confirmation is mandatory

---

## Troubleshooting

| Issue | Fix |
|-------|-----|
| Blank page / 500 | Check `storage/logs/php-error.log` and `app-error.log`; enable debug temporarily |
| Database connection failed | Verify MySQL is running; check `config.local.php` credentials |
| CSS/JS 404 | Confirm `base_url` ends with `/public` and assets exist under `public/assets` |
| Upload failed | Check `public/uploads` permissions and `upload_max_filesize` in `php.ini` |
| Installer locked | Delete `.installed` only if you intentionally need to reinstall |
| Permission denied (403) | User role lacks permission — adjust via Super Admin users/roles data |
| Rewrite not working | Use `http://localhost/lco-management/public/` directly |

---

## Development phases completed

1. Architecture, config, schema, installer, auth, roles, dashboard layout  
2. LCO master, addresses, location masters, list/search/filters/CRUD  
3. Service areas, services, contacts, status history  
4. Documents, notes, interactions, follow-ups, profile timeline  
5. Reports, CSV import/export, dashboard charts, audit logs  
6. Settings, backup/restore, security hardening, responsive UI, documentation  

---

## Licence / usage

Internal business application template. Adapt organization name, branding, and credentials before production use.
