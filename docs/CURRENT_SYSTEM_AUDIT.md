# Current System Audit

**Status:** BLOCKED — only layout/assets present; page PHP files and SQL dump still missing.

See [BLOCKER_MISSING_SOURCE.md](./BLOCKER_MISSING_SOURCE.md).

## Partial findings from uploaded layout

- Session: `auth_user`, `auth_role`, `auth_user.user_name`
- Roles: 1 Links/Operators · 2 PO/Invoice/Payment/Expense · 3 Reports
- DB: MySQLi to `progretiontracker` via root@localhost (empty password in `db.php`)
- Client-side GST: `((period * mrc) + otc) * 0.18` in `scripts.php`
- CDN: Font Awesome 6.3, Bootstrap 5.2.3, Chart.js 2.8.0
- Include paths expect `includes/`, `css/`, `js/` but upload flattened files to repo root

## Intended contents (to be completed after assets arrive)

- Complete inventory of PHP pages and purpose
- Entry / login flow
- Authentication and session flow
- Role-based permissions (roles 1, 2, 3)
- Common includes
- Navigation structure
- Database queries by module
- Form submissions
- File upload logic
- Entity relationships (customer ↔ circuit ↔ operator ↔ PO ↔ invoice ↔ expense ↔ payment)
- Dashboard calculations
- GST, TDS, balance and invoice calculations
- Date and renewal calculations
- External CDN dependencies
- Broken links / placeholder pages
- Duplicate CSS/JS
- Missing authentication dependency (`../../iahmatech.php`)
