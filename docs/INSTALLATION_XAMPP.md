# Installation — Windows XAMPP

Target: PHP 8.x + Apache + MySQL/MariaDB under XAMPP. App URL: `http://localhost/iahma/`.

---

## 1. Prerequisites

- XAMPP with Apache + MySQL running
- PHP extensions enabled: `mysqli`, `pdo_mysql`, `mbstring`, `fileinfo`, `json`, `session`, `openssl`
- Browser access to `http://localhost`

---

## 2. Copy application

1. Copy the entire `iahma` folder to `C:\xampp\htdocs\iahma`
   - Result: `C:\xampp\htdocs\iahma\login.php`, `includes\`, etc.
2. Do **not** deploy orphan files from the repo root as the app; only the `iahma/` tree is required.

---

## 3. Create database and import dump

1. Open phpMyAdmin → create database `progretiontracker` (utf8mb4).
2. Import `/workspace/progretiontracker.sql` (or the copy shipped with the project).
3. Confirm tables such as `bbtracker2`, `user`, `invoicerecord1` exist.

---

## 4. Run migrations (order matters)

From `database/migrations/`, run in phpMyAdmin SQL tab (or mysql CLI) **in order**:

1. `001_widen_user_password.sql`
2. `002_audit_logs.sql`
3. `003_user_last_login_and_settings.sql`
4. `004_performance_indexes.sql`

See `database/migrations/README.md`.

---

## 5. Local config

1. Copy `iahma/config.example.php` → `iahma/config.local.php`
2. Set at least:

```php
'DB_HOST' => 'localhost',
'DB_NAME' => 'progretiontracker',
'DB_USER' => 'root',
'DB_PASS' => '',           // your MySQL password
'APP_ENV' => 'local',
'APP_DEBUG' => true,       // false in production
```

3. Never commit `config.local.php`.

---

## 6. Writable directories

Ensure Apache/PHP can write:

- `iahma/upload-image/` (uploaded images/PDFs)
- `iahma/storage/logs/` (app.log, login_attempts.json)

On Windows XAMPP, default permissions are usually enough; if uploads fail, check folder exists and is not read-only.

Optional: place an empty `.gitkeep` under `upload-image/` to preserve the folder in git without committing binaries.

---

## 7. Login

Open: **http://localhost/iahma/login.php**

### Passwords (development)

- After migrations, the **first successful login with a legacy plaintext password** from the original dump auto-upgrades that account to `password_hash`.
- Ensure migration **001** ran first (`password` → `VARCHAR(255)`).
- In the agent test environment, passwords were reset to a shared test hash (`TestLogin1`) for all users — that is **for testing only**.
- **Production must use original dump passwords OR an admin SQL reset before go-live.** Do not put real production passwords in documentation.
- Fix the known email typo (`arcadassoc iates` with a space) in the `user` table if that account must log in.

---

## 8. Mast module (optional)

`iahma/mast/` expects a separate database named `mastins` (credentials currently hardcoded in `mast/includes/db.php`). Import that schema separately if the module is used; it is not covered by `progretiontracker.sql`.

---

## 9. Smoke check

- [ ] Login succeeds and lands on dashboard
- [ ] Sidebar matches role
- [ ] DataTables load on a listing page
- [ ] Create one PO/invoice/payment (role 2) without CSRF errors
- [ ] `storage/logs/app.log` writable
- [ ] Logout returns to login
