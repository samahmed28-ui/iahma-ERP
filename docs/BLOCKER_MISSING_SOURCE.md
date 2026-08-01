# Blocker: Missing Source Application and Database Dump

**Status:** Phase 1 audit cannot proceed  
**Date:** 2026-08-01  
**Agent run:** Iahma software modernization

## What was expected

The task states that the following were provided:

1. PHP application folder named `iahma`
2. MySQL database dump named `progretiontracker.sql`

## What is actually present

Workspace / GitHub repository `samahmed28-ui/iahma-ERP` currently contains only:

```
README.md   (# iahma-ERP)
```

Searches completed with no matches:

- `/workspace` — no `iahma/` directory, no `.sql` dump, no PHP application files
- Local filesystem (`/tmp`, `/home`, `/opt`, `/var`) — no matching uploads
- GitHub repo contents / releases / issues — empty beyond README
- Cloud agent attachments / artifacts — none found

## Why work is blocked

Safe modernization requires inspecting the real production code and schema first. Without those assets it is impossible to:

- Map every PHP page, include, and role check
- Preserve existing URLs, form posts, and business calculations (GST, TDS, balances, renewals)
- Keep uploaded customer images/PDFs/Excel/invoices/PO/expense documents intact
- Create a truthful backup/checkpoint before edits
- Write reversible migrations against the real schema
- Avoid inventing workflows that diverge from the live IAHMA TECHNOLOGY system

Building a greenfield ERP from the module/table list alone would violate the project rules (do not rewrite blindly; preserve production data and relationships).

## How to unblock

Please provide **both** of the following in this repository (or as a follow-up attachment to the cloud agent):

### 1. Application source

Preferred layout after upload:

```
iahma/
  *.php
  includes/ or equivalent shared files
  css/, js/, images/, uploads/ (as present in production)
  ...
```

A zip is fine if the folder structure is preserved. Include:

- All PHP pages used in production
- Shared includes / connection files
- CSS, JS, and local assets currently used
- Upload directories with sample/non-sensitive placeholder files if real customer documents must stay off GitHub
- Any external login dependency referenced as `../../iahmatech.php` if available; if not, note that clearly

### 2. Database dump

```
progretiontracker.sql
```

Place at repository root (or document the exact path). Do **not** redact table/column names. If credentials in dump users are sensitive, that is acceptable for a private modernization repo; the agent will not expose them in UI.

Optional but helpful:

- Whether the app is served from `http://localhost/iahma/`
- PHP / MySQL / XAMPP versions currently used
- Confirmation of roles `1`, `2`, `3` meanings (admin / ops / accounts, etc.)
- Whether operator credential fields are used for app login or only as operational notes

## What will happen after assets arrive

1. Full Phase 1 audit → `docs/CURRENT_SYSTEM_AUDIT.md` and related maps  
2. Full backup/checkpoint under `backups/`  
3. Progressive modernization per the stated phases (config/auth → layout → dashboard → modules → security → docs)  
4. Migrations only under `database/migrations/`  
5. PR updates with changelog, test results, and installation guide  

## Intentionally not started

- No invented replacement PHP application
- No fabricated dashboard/sample data
- No schema redesign without the real dump
- No credential or business-logic guesses beyond what the prompt already documents as missing (`../../iahmatech.php`)
