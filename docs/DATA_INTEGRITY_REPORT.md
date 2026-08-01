# Data Integrity Report — `progretiontracker`

Based on static analysis of `progretiontracker.sql` (MariaDB dump). No live DB queries were run. **Actual password values are not reproduced here.**

---

## Executive summary

The schema is a classic PHP/MySQL “soft join” design: surrogate `srno`/`id` primary keys, business keys (`CKTID`, PO numbers, invoice numbers) shared by convention, and **zero foreign keys**. Money and dates are inconsistently typed (int vs varchar; `date` vs string). Credentials for app users and last-mile operators are stored in plaintext-capable columns. Modernization should start with indexes + credential hashing + date/amount normalization; **enforce FKs only after orphan cleanup**.

---

## 1. Missing constraints

| Issue | Detail |
|-------|--------|
| No FOREIGN KEYs | All cross-table links are application-level |
| No UNIQUE keys | `CKTID`, `invoiceno`, `pono`, `email`, `inv_id`, `po_id` are not uniquely constrained |
| No secondary indexes | Every filter/join is a table scan at scale (`payment1` ~2.5k rows already) |
| `fepayment` has no PK / AI | Dump omits `ALTER ... PRIMARY KEY` and `AUTO_INCREMENT` |
| `progretion` has no PK / AI | Same; contains 9 identical junk rows with `srno=0` |
| Empty tables | `checklist`, `fepayment`, `photo`, `shifting` — schema present, no INSERT data |

---

## 2. Key / relationship integrity

### 2.1 Circuit id (`CKTID` / `cktid`) — hub key

- Hub: `bbtracker2.CKTID` (~194 unique / 195 rows). **One duplicate** in dump: `30153892292`.
- Strong coverage: `invoicerecord1`, `porecord1`, `payment1`, `porenew` unique `cktid`s all exist in hub.
- Weaker coverage / orphans:
  - `operato`: 3 of 196 `cktid`s not in hub
  - `paymentreceive`: 1 of 192 unique not in hub
  - `linkstatus`: 2 of 120 unique not in hub; 1 empty `cktid`
  - `fullrecord`: 13 of 193 unique not in hub
  - `expanses` / `futureexpense`: multiple orphans; whitespace/`\n`-prefixed `cktid` values break joins
- **Column width mismatch:** `expanses.cktid` and `paymentreceive.cktid` are `varchar(17)` while hub is `varchar(20)` — truncation risk for longer ids.
- Case/spacing inconsistent (`3384/vikas_yadav` vs `3384/ vikas_yadav`).

**Do not add FK `child.cktid → bbtracker2.CKTID` until orphans and duplicates are fixed.**

### 2.2 PO numbers

- Shared across `porecord1.pono`, `invoicerecord1.ponumber`, `payment1.pono`, `paymentreceive.pono`, `porenew.pono_*`, `bbtracker2.POstatus` (misused as current PO), `fullrecord.pono`, `checklist.pono`.
- `payment1.pono` ↔ `porecord1.pono`: 388/389 overlap (good soft link).
- `fullrecord.pono` polluted with `NA` / `yes` / `Na` (~29 rows) — not valid PO keys.
- `fullrecord.pono` is only `varchar(13)` vs `varchar(20)` elsewhere — silent truncation risk.
- `porenew.po_id` often blank (~170/284); renewals historically keyed by `pono_old`/`pono_new` instead.

### 2.3 Invoice numbers / ids

- `invoicerecord1.invoiceno`: unique across 1,071 rows in dump (good candidate for UNIQUE later).
- `invoicerecord1.inv_id`: 1,070 unique / 1,071 rows (one duplicate).
- `paymentreceive.invoiceno` ↔ invoices: 1,058/1,061 nonempty match.
- `porecord1.inv_id` ↔ `invoicerecord1.inv_id`: 477/477 match for nonempty set.
- `porecord1.invoiceno` ↔ invoices: 470/477 (7 mismatches / stale links).
- `invoicerecord1.receive_id`: 1,067 nonempty but only **161** distinct values; only ~6 equal `paymentreceive.srno`. Treat as opaque batch tag, **not** an FK.

### 2.4 `operato` cardinality

- 196 rows, 196 unique `cktid` — intended 1:1 with circuits, but 3 ids missing from hub and hub has circuits without `operato` rows.

---

## 3. Credential storage (security)

### 3.1 `user` table

| Observation | Detail |
|-------------|--------|
| Storage | **Plaintext-like** passwords (not hash-formatted) |
| Column | `password varchar(20)` — cannot hold bcrypt (60) / argon2 |
| Lengths in dump | 8–11 characters |
| Email | `varchar(400)`, no UNIQUE; 7/7 unique in dump |
| Other | `status` sometimes empty string; `created_at` updates on every row change |

**Remediation:** widen column (≥255), hash with password_hash/bcrypt/argon2, force reset, add UNIQUE(email).

### 3.2 `operato` credentials

| Field | Finding |
|-------|---------|
| `ploginid` varchar(40) | ISP/portal logins in cleartext; many `local` |
| `lpassword` varchar(40) | **~36 plaintext passwords**, ~85 placeholders (`NA`), ~75 empty |
| `contact` / `excilationmatrix` | PII mixed with free text |

These are third-party operator credentials. Even empty/NA rows show the app was built to store secrets in cleartext. Prefer a secrets vault or at least app-level encryption; never commit dumps with live passwords.

---

## 4. Date / renewal integrity

| Problem | Where |
|---------|-------|
| Zero dates `0000-00-00` | `operato.pedate` (~153/196), `operato.npdate` (1), `linkstatus.date` (7), `paymentreceive.receivingdate` (~90), some timestamps |
| Mixed formats in one column | `operato.psdate` varchar: ~119 ISO, ~61 `DD-MM-YYYY` |
| Dates stored as varchar | `fullrecord.*`, `checklist.bstartdate`, parts of legacy fields |
| Misused status/process fields | `invoicerecord1.invprocess` often empty or holds date strings (`27/03/24`), not process state |
| `bbtracker2.POstatus` | Holds PO number, not renewal status |
| Renewal source of truth split | Customer PO term: `porecord1.validityinmonth` + `porenew.idate_*`; operator recharge: `operato.npdate` |

For reporting “what renews when,” prefer `operato.npdate` (uplink) and `porenew.idate_new` / `invoicerecord1.invvalid` (customer) after cleaning zero-dates.

---

## 5. Amount / GST / TDS integrity

| Problem | Where |
|---------|-------|
| Money as varchar | `fullrecord.value/gst/gstvalue`, `expanses.expenses/futureexpenses` |
| Formatting inside numeric strings | `fullrecord` contains comma / ₹ artifacts (~10 field instances) |
| Overflow-prone widths | `fullrecord.gst varchar(5)` truncates formatted GST |
| Non-numeric text in amount fields | `expanses.expenses = 'processing'` |
| Negative expenses | `futureexpense.futureexpense` has negatives |
| `operato.sdeposite` pollution | Some values look like pincodes, not deposits |
| TDS only on receive side | `paymentreceive.tdsdeduction` — no matching TDS field on invoice table |
| No check constraints | Totals not enforced (`payment_receive + gst_receive ≈ total_receive`, etc.) |

Typed int columns on `invoicerecord1`, `porecord1`, `paymentreceive`, `payment1` are the healthier money model; migrate legacy varchar amounts toward those.

---

## 6. Nullability & duplicate-prone fields

### Overly loose NULL

- Hub business key `bbtracker2.CKTID` is nullable.
- `porecord1.cktid`, `pono`, money fields nullable while `invoiceno`/`inv_id` are NOT NULL (can be empty string).
- `paymentreceive.cktid` / `invoiceno` nullable.

### Overly strict NOT NULL with empty strings

Many “NOT NULL” varchar columns use `''` instead of NULL (`linkstatus` contact fields, `operato.lpassword`, invoice `invprocess`, etc.), which defeats nullability signaling.

### Duplicate-prone (no UNIQUE)

| Field | Risk |
|-------|------|
| `bbtracker2.CKTID` | 1 duplicate already |
| `porecord1.po_id` | 4 duplicate ids / 482 rows |
| `invoicerecord1.inv_id` | 1 duplicate |
| `user.email` | no UNIQUE (ok in current dump) |
| `progretion` | 9 full-row duplicates |
| Customer/company names | Free text; heavy spelling variants (`arcad saolution…`) break grouping |

### Type / domain smells

- `pincode` as `int` — leading zeros lost; invalid ints (`0`, negative, 7+ digit errors).
- `LCcontact varchar(20)` holding `2147483647` (INT max) — likely bad cast from phone.
- `payment1.mode varchar(5)` values `to`/`by` — unclear domain; almost all `to`.
- `user.status` varchar holding numeric-looking codes; empty allowed.
- Charset mix (`utf8` vs `utf8mb4`) across related tables.

---

## 7. Suggested modernization order (safe)

1. **Security:** hash `user.password`; encrypt or remove `operato.lpassword`; rotate exposed credentials; stop shipping plaintext dumps.
2. **Indexes only** (see `DATABASE_MAP.md` §6) — no FKs yet.
3. **Normalize keys:** trim `cktid`; unify aliases; fix the known duplicate `CKTID`; widen `varchar(17)` cktid columns to 20+.
4. **Dates:** convert zero-dates to NULL; normalize `operato.psdate` to `date`; stop putting dates in `invprocess`.
5. **Money:** keep int-based invoice/PO/receive tables as canonical; deprecate `fullrecord` / varchar expense fields for reporting.
6. **Soft uniqueness:** UNIQUE(`invoicerecord1.invoiceno`), UNIQUE(`bbtracker2.CKTID`), UNIQUE(`operato.cktid`) after cleanup.
7. **FKs last (optional):** only where orphan rate is zero, e.g. consider  
   - `paymentreceive.invoiceno → invoicerecord1.invoiceno` after fixing ~3 orphans  
   - `porecord1.inv_id → invoicerecord1.inv_id` after ensuring parent uniqueness  
   - **Avoid** FK on `cktid` until expanses/fullrecord/linkstatus orphans and hub duplicate are resolved  
   - **Avoid** FK on `receive_id` (not a real parent key)

---

## 8. What would break if FKs were added naively

| Proposed FK | Why it breaks on current data |
|-------------|-------------------------------|
| `*.cktid → bbtracker2.CKTID` | Orphans in expanses, futureexpense, fullrecord, linkstatus, operato; hub duplicate; whitespace variants; nullable hub key |
| `payment1.pono → porecord1.pono` | ≥1 orphan pono; `pono` not unique on parent |
| `paymentreceive.invoiceno → invoicerecord1.invoiceno` | ~3 orphan invoice numbers; nullable child column |
| `porenew.po_id → porecord1.po_id` | Majority blank `po_id`; parent `po_id` not unique |
| `invoicerecord1.receive_id → paymentreceive.srno` | Types/meaning mismatch; almost no value overlap |
| `shifting.user → user.id` | Child stores names, not ids; table empty today |

---

## 9. Row-count reference (INSERT tuples in dump)

| Table | Rows | PK / AI |
|-------|------|---------|
| `bbtracker2` | 195 | `srno` AI→1216 |
| `checklist` | 0 | `srno` AI |
| `expanses` | 55 | `srno` AI→56 |
| `fepayment` | 0 | **none** |
| `fullrecord` | 198 | `srno` AI→213 |
| `futureexpense` | 98 | `srno` AI→112 |
| `investor` | 9 | `srno` AI→11 |
| `invoicerecord1` | 1,071 | `srno` AI→1078 |
| `linkstatus` | 121 | `srno` AI→129 |
| `operato` | 196 | `srno` AI→229 |
| `payment1` | 2,522 | `srno` AI→2541 |
| `paymentreceive` | 1,132 | `srno` AI→1136 |
| `photo` | 0 | `srno` AI |
| `porecord1` | 482 | `srno` AI→1487 |
| `porenew` | 284 | `srno` AI→289 |
| `progretion` | 9 | **none** |
| `shifting` | 0 | `srno` AI→2 |
| `user` | 7 | `id` AI→8 |
