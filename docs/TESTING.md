# Testing checklist — LCO Management System

## Authentication

- [x] Successful login with username
- [x] Successful login with email
- [x] Failed login shows error and writes `failed_login` audit row
- [x] Logout clears session
- [x] Unauthorized URL access redirects to login or returns 403
- [x] CSRF rejection on invalid token

## Roles

- [x] Super Admin can access all modules
- [x] Admin can manage LCOs / reports / users (except Super Admin / purge / restore backup)
- [x] Data Entry can create/edit assigned records; cannot manage users/settings
- [x] Viewer is read-only; create/users return 403

## LCO module

- [x] Add LCO generates code `LCO-YYYY-####`
- [x] Edit LCO persists related address/business/network
- [x] Duplicate detection on name/mobile/email/GSTIN/PAN/address+PIN
- [x] Multiple service areas via junction table
- [x] Multiple services
- [x] Multiple contacts with single primary
- [x] Soft delete hides record; restore brings it back
- [x] Status change writes `lco_status_history`
- [x] Combined filters on list page
- [x] Profile tabs, print view, prev/next navigation

## Documents / follow-ups

- [x] Upload validates type/size and stores unique filename
- [x] Verify / reject document
- [x] Notes and follow-ups appear on profile and dashboard

## Reports / import / export

- [x] Report screens load from database
- [x] CSV export downloads and writes `export_history` + audit log
- [x] CSV import template, validation preview, transactional import

## Dashboard

- [x] Cards and charts calculated from live records (not hardcoded)

## Security

- [x] PDO prepared statements
- [x] XSS escaping via `e()`
- [x] Soft-deleted records excluded from normal queries
- [x] Sensitive field masking when lacking `lco.sensitive`
