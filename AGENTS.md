# AGENTS.md

## Cursor Cloud specific instructions

### Project status (read first)
This repository is currently **documentation-only and blocked on missing source assets**.
The real application folder `iahma/` (PHP pages) and the MySQL dump `progretiontracker.sql`
are **not present** — see `docs/BLOCKER_MISSING_SOURCE.md`. Until those arrive there is no
application code to lint/test/build. The items below describe the **target dev stack** so the
environment is ready the moment the source is added.

### Target stack
Server-rendered **PHP 8.2** · **MariaDB/MySQL** · **Bootstrap 5** (Apache/XAMPP in production;
subdirectory install at `/iahma/`). No Laravel/React. See `README.md` and `docs/MODERNIZATION_PLAN.md`.

### What the startup update script already installs
The update script installs (idempotently) `php8.2` + extensions (`mysql`, `mbstring`, `xml`,
`curl`, `gd`, `zip`, `intl`, `bcmath`), `mariadb-server`, `mariadb-client`, `composer`, and runs
`composer install` **only if** a `composer.json` exists. It does **not** start services.

### Starting services (not done by the update script)
- MariaDB has no systemd in this container. Start it directly, e.g.:
  `sudo install -d -o mysql -g mysql /var/run/mysqld` then
  `sudo mariadbd-safe --datadir=/var/lib/mysql &` (or run inside a tmux session).
  Verify with `sudo mariadb -e "SELECT VERSION();"`.
- For development, prefer the **PHP built-in server** over Apache:
  `php -S 0.0.0.0:8080 -t <app-docroot>`. Apache's post-install reload warns in this container
  and is unnecessary for local dev.
- Root MariaDB access is via unix-socket auth: use `sudo mariadb ...` (no password needed locally).

### When the real source arrives
- Import the dump non-destructively into a local DB (default name `progretiontracker`):
  `sudo mariadb progretiontracker < progretiontracker.sql`.
- Point the app's DB config at `127.0.0.1` / `localhost`. A dev DB user `iahma` /
  `iahma_dev` on `progretiontracker` is created during setup for convenience (dev only).
- Follow `database/migrations/README.md` conventions; never edit the original dump.

### Lint / test (once code exists)
- Syntax lint any PHP file: `php -l path/to/file.php` (there is no build step for plain PHP).
- No automated test suite exists yet; if PHPUnit is introduced it will come via `composer.json`.
