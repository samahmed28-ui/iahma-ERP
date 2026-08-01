# Database Map — `progretiontracker`

Source dump: `progretiontracker.sql` (phpMyAdmin / MariaDB 10.4.32, generated 2026-08-01).

Engine: InnoDB. Charsets mix `utf8` and `utf8mb4`. **No FOREIGN KEY constraints** and **no secondary/UNIQUE indexes** beyond primary keys (except tables missing PKs noted below).

Row counts below are approximate counts of `INSERT` value tuples in the dump (not live `COUNT(*)`).

---

## 1. Tables

### `bbtracker2` — circuit / site master (hub)

| Column | Type | Null | Notes |
|--------|------|------|-------|
| `srno` | int(10) | NOT NULL | **PK**, AUTO_INCREMENT (next=1216) |
| `CKTID` | varchar(20) | NULL | Logical circuit id (join hub) |
| `IDate` | date | NULL | Install / activation date |
| `CNAME` | varchar(100) | NULL | Customer name |
| `CADDRESS` | varchar(400) | NULL | Address |
| `City` | varchar(40) | NULL | |
| `pincode` | int(10) | NULL | Often `0` |
| `Plan` | varchar(11) | NULL | Bandwidth plan text |
| `POstatus` | varchar(20) | NOT NULL | **Misnamed**: usually stores PO/SO number (`SO/yy-yy/nnnn`), not a status |
| `lcname` | varchar(100) | NULL | Local contact name |
| `LCcontact` | varchar(20) | NOT NULL | Contact phone (overflow sentinel `2147483647` seen) |
| `checklist` | varchar(10) | NOT NULL | Flag text (`yes`/`YES`) |
| `company` | varchar(100) | NOT NULL | Billing entity (ARCAD / YTECH / IAHMA, inconsistent spelling) |
| `timestamp` | timestamp(6) | NOT NULL | `DEFAULT`/`ON UPDATE` current_timestamp(6) |

- **Indexes:** PRIMARY KEY (`srno`) only  
- **Approx rows:** 195  
- **Role:** Primary inventory of broadband circuits; most other tables join on `CKTID`/`cktid`.

---

### `checklist` — site technical checklist

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT (no next value in dump) |
| `sitename` | varchar(100) NOT NULL | |
| `prno` | varchar(20) NOT NULL | |
| `pono` | varchar(20) NOT NULL | PO number |
| `city` | varchar(100) NULL | |
| `caddress` | varchar(400) NOT NULL | |
| `spectraid` | varchar(20) NOT NULL | |
| `cname` | varchar(40) NOT NULL | |
| `cktid` | varchar(20) NOT NULL | → `bbtracker2.CKTID` |
| `company` | varchar(40) NOT NULL | |
| `scontactno1` / `scontactmail1` | varchar(30/100) NOT NULL | |
| `scontactno2` / `scontactmail2` | varchar(30/100) NOT NULL | |
| `linktype`, `cpetype`, `connectivitytype` | varchar(40) NOT NULL | |
| `plan`, `fup`, `fuplimit` | varchar(20) NOT NULL | |
| `wanip`, `wangateway`, `subnet`, `dns1`, `dns2` | varchar(40) NOT NULL | Network config |
| `bstartdate` | varchar(20) NOT NULL | Billing start (string, not `date`) |
| `bfrequency` | varchar(40) NOT NULL | |
| `linkstatus` | varchar(40) NOT NULL | |
| `pppoe` | varchar(100) NOT NULL | Likely PPPoE id/secret text |
| `wifi` | varchar(40) NOT NULL | |
| `timestamp` | timestamp(6) NOT NULL | auto update |

- **Approx rows:** 0 (schema only)

---

### `expanses` — per-circuit expense snapshot (typo: expenses)

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=56 |
| `cktid` | varchar(17) NULL | **Shorter than hub** (20) |
| `expenses` | varchar(15) NULL | Amount as string (also `"processing"`) |
| `futureexpenses` | varchar(15) NULL | Amount as string |
| `custumername` | varchar(100) NULL | Typo: customer |
| `city` | varchar(20) NULL | |
| `address` | varchar(400) NULL | |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 55

---

### `fepayment` — future / vendor expense payments

| Column | Type | Null |
|--------|------|------|
| `srno` | int(6) NOT NULL | **No PRIMARY KEY / AUTO_INCREMENT in dump** |
| `vender` | varchar(100) NOT NULL | Typo: vendor |
| `particular` | varchar(400) NOT NULL | |
| `amount` | int(10) NOT NULL | |
| `date` | date NOT NULL | Payment date |
| `timestamp` | timestamp NOT NULL | auto update |

- **Approx rows:** 0  
- **Note:** Not linked by `cktid`.

---

### `fullrecord` — denormalized legacy circuit+PO+invoice view

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=213 |
| `cktid` | varchar(20) NULL | |
| `pono` | varchar(13) NULL | **Tight** vs real SO numbers elsewhere (varchar 20) |
| `podate` | varchar(15) NULL | Mixed date strings |
| `validity` | varchar(15) NULL | Months as text |
| `address` | varchar(400) NULL | |
| `value` | varchar(10) NULL | Base amount (string; commas/₹ appear) |
| `gst` | varchar(5) NULL | GST amount string (too short for formatted values) |
| `gstvalue` | varchar(11) NULL | Total with GST (string) |
| `company` / `cname` / `city` / `plan` | varchar | Denormalized customer fields |
| `pincode` | int(10) NULL | Invalid values seen (negative, truncated) |
| `invoiceno` / `invoicedate` / `invoicevalidity` | varchar(100) NOT NULL | |
| `paymentstatus` | varchar(100) NOT NULL | Free text status |
| `receivingdate` | varchar(100) NOT NULL | Often empty |
| `idate` | varchar(20) NOT NULL | Install date as string |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 198  
- **Role:** Older wide table; superseded in practice by `porecord1` + `invoicerecord1` + `paymentreceive`.

---

### `futureexpense` — numeric future expense by circuit

| Column | Type | Null |
|--------|------|------|
| `srno` | int(10) NOT NULL | PK, AUTO_INCREMENT=112 |
| `cktid` | varchar(20) NOT NULL | |
| `futureexpense` | int(10) NOT NULL | Can be negative |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 98

---

### `investor` — investor capital / returns (standalone)

| Column | Type | Null |
|--------|------|------|
| `srno` | int(11) NOT NULL | PK, AUTO_INCREMENT=11 |
| `idate` | date NOT NULL | Investment date |
| `investor` | varchar(100) NOT NULL | |
| `particular` | varchar(100) NOT NULL | |
| `iamount` | int(11) NOT NULL | Principal |
| `profit` | int(11) NOT NULL | |
| `returnmonth` | varchar(100) NOT NULL | Free text month |
| `returndate` | date NOT NULL | Expected return |
| `timestamp` | timestamp NOT NULL | |

- **Approx rows:** 9  
- **No `cktid`.**

---

### `invoicerecord1` — customer invoices

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=1078 |
| `inv_id` | varchar(20) NOT NULL | App-generated id (hex-like); near-unique |
| `cktid` | varchar(20) NOT NULL | → circuit |
| `invoiceno` | varchar(20) NOT NULL | e.g. `AR/22-23/INnnnn`, `YT/...` |
| `invmonth` | varchar(10) NOT NULL | |
| `invdate` | date NOT NULL | Invoice date |
| `invservicecharge` | int(10) NOT NULL | MRC / service |
| `invotc` | int(10) NOT NULL | One-time charge |
| `invgst` | int(10) NOT NULL | GST amount |
| `invtotalamount` | int(10) NOT NULL | Total |
| `invoiceperiod` | int(5) NOT NULL | Period (months) |
| `ponumber` | varchar(20) NOT NULL | → PO |
| `invvalid` | date NOT NULL | Invoice validity / period end |
| `invsubmit` | date NOT NULL | Submit date |
| `invprocess` | varchar(20) NOT NULL | Often empty or date-like text (misused) |
| `receive_id` | varchar(10) NOT NULL | Opaque receive grouping; **not** a reliable FK to `paymentreceive.srno` |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 1,071  
- **Natural keys (soft):** `invoiceno` unique in dump; `inv_id` nearly unique (1 duplicate).

---

### `linkstatus` — circuit open/closed / termination

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=129 |
| `cktid` | varchar(20) NOT NULL | |
| `linkstatus` | varchar(20) NOT NULL | Typically `closed` |
| `date` | date NOT NULL | Status effective date (`0000-00-00` present) |
| `orderrcvby` | varchar(40) NOT NULL | Channel (e-mail) |
| `persondetails` | varchar(100) NOT NULL | |
| `termination_sr` | varchar(20) NOT NULL | Termination SR number |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 121

---

### `operato` — last-mile operator / uplink credentials & renewals

| Column | Type | Null |
|--------|------|------|
| `srno` | int(10) NOT NULL | PK, AUTO_INCREMENT=229 |
| `cktid` | varchar(20) NOT NULL | ~1:1 with circuits in dump |
| `operatorname` | varchar(100) NOT NULL | ISP / operator |
| `contact` | varchar(40) NOT NULL | |
| `sdeposite` | int(10) NOT NULL | Security deposit (sometimes polluted with pincode) |
| `city` | varchar(100) NOT NULL | |
| `mrc` | int(10) NOT NULL | Monthly recurring to operator |
| `otc` | int(10) NOT NULL | One-time to operator |
| `plan` | varchar(20) NOT NULL | |
| `psdate` | varchar(100) NOT NULL | Period start (mixed `YYYY-MM-DD` / `DD-MM-YYYY`) |
| `pedate` | date NOT NULL | Period end (**majority `0000-00-00`**) |
| `ploginid` | varchar(40) NOT NULL | **Operator portal / PPPoE login** |
| `lpassword` | varchar(40) NOT NULL | **Operator password (plaintext)** |
| `excilationmatrix` | varchar(100) NOT NULL | Escalation matrix text |
| `paymentstatus` | varchar(40) NOT NULL | Free text (`closed` / `recharge` / sometimes plan text) |
| `npdate` | date NOT NULL | **Next payment / renewal date** |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 196

---

### `payment1` — outbound payments (to operators)

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=2541 |
| `cktid` | varchar(20) NOT NULL | |
| `pono` | varchar(20) NOT NULL | Soft link to PO |
| `paymentdate` | date NOT NULL | |
| `particular` | varchar(400) NOT NULL | e.g. google pay |
| `amount` | int(10) NOT NULL | |
| `mode` | varchar(5) NOT NULL | Mostly `to` (direction?), rarely `by` |
| `image` | varchar(400) NOT NULL | Receipt path under `upload-image/` |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 2,522 (largest fact table)

---

### `paymentreceive` — inbound customer receipts (GST/TDS)

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=1136 |
| `cktid` | varchar(17) NULL | **Shorter than hub** |
| `invoiceno` | varchar(20) NULL | → `invoicerecord1.invoiceno` |
| `payment_receive` | int(10) NOT NULL | Taxable / net receive |
| `gst_receive` | int(10) NOT NULL | GST received |
| `total_receive` | int(10) NOT NULL | Total received |
| `tdsdeduction` | int(5) NULL | TDS |
| `balanceamount` | int(10) NOT NULL | Outstanding |
| `receivingdate` | date NOT NULL | (`0000-00-00` common) |
| `pono` | varchar(20) NOT NULL | → PO |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 1,132

---

### `photo` — circuit photos

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT (no next) |
| `cktid` | varchar(20) NOT NULL | |
| `image1`..`image4` | varchar(100) NOT NULL | Paths |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 0

---

### `porecord1` — purchase orders

| Column | Type | Null |
|--------|------|------|
| `srno` | int(6) NOT NULL | PK, AUTO_INCREMENT=1487 |
| `po_id` | varchar(20) NOT NULL | App id (hex-like); some duplicates |
| `cktid` | varchar(20) NULL | |
| `pono` | varchar(20) NULL | SO/PO number |
| `podate` | date NULL | |
| `validityinmonth` | int(10) NULL | PO validity months |
| `mrcvalue` | int(10) NULL | |
| `otcvalue` | int(10) NULL | |
| `gst` | int(10) NULL | GST amount |
| `gstvalue` | int(10) NULL | Total with GST |
| `company` | varchar(100) NULL | |
| `po_receive_date` | date NULL | |
| `invoiceno` | varchar(20) NOT NULL | Linked invoice no |
| `inv_id` | varchar(20) NOT NULL | → `invoicerecord1.inv_id` |
| `poimage` | varchar(100) NULL | |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 482

---

### `porenew` — PO renewal history

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=289 |
| `cktid` | varchar(20) NOT NULL | |
| `po_id` | varchar(20) NOT NULL | Often empty; when set → `porecord1.po_id` |
| `idate_old` | date NOT NULL | Prior install/renewal date |
| `idate_new` | date NOT NULL | New install/renewal date |
| `pono_old` | varchar(20) NOT NULL | Prior PO |
| `pono_new` | varchar(20) NOT NULL | New PO |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 284

---

### `progretion` — unused / test stub

| Column | Type | Null |
|--------|------|------|
| `srno` | int(10) NOT NULL | **No PK / AUTO_INCREMENT in dump** |
| `cktid` | varchar(100) NOT NULL | |
| `cname` | varchar(100) NOT NULL | |
| `caddress` | varchar(300) NOT NULL | |
| `city` | varchar(20) NOT NULL | |
| `plan` | varchar(10) NOT NULL | |
| `status` | varchar(300) NOT NULL | |
| `company` | varchar(20) NOT NULL | |

- **Approx rows:** 9 (identical junk rows, `srno=0`)

---

### `shifting` — address shift events

| Column | Type | Null |
|--------|------|------|
| `srno` | int(5) NOT NULL | PK, AUTO_INCREMENT=2 |
| `cktid` | varchar(20) NOT NULL | |
| `date` | date NOT NULL | Shift date |
| `old_address` / `address` | varchar(400) NOT NULL | |
| `city` | varchar(100) NOT NULL | |
| `pincode` | int(10) NOT NULL | |
| `postatus` | varchar(20) NOT NULL | |
| `checklist` | varchar(10) NOT NULL | |
| `user` | varchar(15) NOT NULL | Actor name (not FK to `user.id`) |
| `timestamp` | timestamp(6) NOT NULL | |

- **Approx rows:** 0

---

### `user` — application users

| Column | Type | Null |
|--------|------|------|
| `id` | int(4) NOT NULL | PK, AUTO_INCREMENT=8 |
| `fname` / `lname` | varchar(20) NOT NULL | |
| `email` | varchar(400) NOT NULL | Login identifier (no UNIQUE) |
| `password` | varchar(20) NOT NULL | **See security notes** |
| `role_as` | int(10) NOT NULL | Role code (1/2/3 observed) |
| `status` | varchar(20) NOT NULL | Status code as string; sometimes empty |
| `created_at` | timestamp(6) NOT NULL | Named created, but `ON UPDATE current_timestamp` |

- **Approx rows:** 7

---

## 2. Relationships (inferred; no declared FKs)

```text
bbtracker2.CKTID  <── soft ──  expanses.cktid
                  <── soft ──  futureexpense.cktid
                  <── soft ──  fullrecord.cktid
                  <── soft ──  operato.cktid          (~1 row per circuit)
                  <── soft ──  linkstatus.cktid
                  <── soft ──  porecord1.cktid
                  <── soft ──  porenew.cktid
                  <── soft ──  invoicerecord1.cktid
                  <── soft ──  payment1.cktid
                  <── soft ──  paymentreceive.cktid
                  <── soft ──  checklist/photo/shifting.cktid (empty tables)

porecord1.pono  ←→  invoicerecord1.ponumber  ←→  payment1.pono
                ←→  paymentreceive.pono
                ←→  porenew.pono_old / pono_new
                ←→  bbtracker2.POstatus (misused as current PO)
                ←→  checklist.pono / fullrecord.pono

porecord1.inv_id     →  invoicerecord1.inv_id     (strong soft match in dump)
porecord1.invoiceno  →  invoicerecord1.invoiceno
paymentreceive.invoiceno → invoicerecord1.invoiceno  (~1058/1061 overlap)

porenew.po_id  →  porecord1.po_id   (sparse; many blank po_id)

invoicerecord1.receive_id  ╌?  paymentreceive  (opaque; only ~6 values equal pr.srno)

investor, fepayment  — standalone (no circuit key)
user  — standalone auth; shifting.user is a name string, not user.id
```

### Overlap snapshot (dump)

| From | Key | To | Match quality |
|------|-----|----|---------------|
| `invoicerecord1` | `cktid` | `bbtracker2` | 193/193 unique ids present in hub |
| `porecord1` | `cktid` | `bbtracker2` | 193/193 |
| `operato` | `cktid` | `bbtracker2` | 193/196 |
| `payment1` | `cktid` | `bbtracker2` | 170/170 |
| `paymentreceive` | `invoiceno` | `invoicerecord1` | 1058 / 1061 |
| `porecord1` | `inv_id` | `invoicerecord1` | 477 / 477 nonempty |
| `payment1` | `pono` | `porecord1.pono` | 388 / 389 |

---

## 3. Password / credential storage

### `user.password`

- Column: **`varchar(20) NOT NULL`** — too short for bcrypt/argon2 hashes.
- Dump values: **plaintext-like** (ASCII, lengths 8–11). **Not** bcrypt (`$2y$…`), MD5/SHA hex, or other hash formats.
- Implication: app almost certainly compares passwords in cleartext (or reversible). Column size blocks proper password hashes without a migration.

### `operato` credential-like fields

| Field | Size | Observation |
|-------|------|-------------|
| `ploginid` | varchar(40) | Operator/ISP login; ~46 rows are literally `local`; nearly all rows nonempty |
| `lpassword` | varchar(40) | **Plaintext operator passwords** where present (~36 rows); ~85 `NA`-style placeholders; ~75 empty |
| `excilationmatrix` | varchar(100) | Free-text escalation contacts (PII) |
| `contact` | varchar(40) | Phone / person mixed into one field |

`checklist.pppoe` (varchar 100) is also credential-shaped but the table has no rows in this dump.

---

## 4. Key date columns (renewal / expiry / payment)

| Table | Column | Role |
|-------|--------|------|
| `bbtracker2` | `IDate` | Circuit install / go-live |
| `operato` | `psdate` | Operator service period start (string, mixed formats) |
| `operato` | `pedate` | Operator period end (mostly zero-date) |
| `operato` | `npdate` | **Next payment / recharge date** (primary renewal driver for uplink) |
| `porecord1` | `podate` | PO date |
| `porecord1` | `validityinmonth` | PO term length |
| `porecord1` | `po_receive_date` | PO received |
| `porenew` | `idate_old` / `idate_new` | Renewal date before/after |
| `invoicerecord1` | `invdate` | Invoice date |
| `invoicerecord1` | `invvalid` | Invoice / service validity end |
| `invoicerecord1` | `invsubmit` | Invoice submission |
| `payment1` | `paymentdate` | Outbound payment |
| `paymentreceive` | `receivingdate` | Inbound receipt |
| `fullrecord` | `podate`, `invoicedate`, `invoicevalidity`, `receivingdate`, `idate`, `validity` | Legacy string dates |
| `linkstatus` | `date` | Close / status date |
| `investor` | `idate`, `returndate` | Investment / return |
| `fepayment` | `date` | Vendor payment |
| `checklist` | `bstartdate` | Billing start (string) |
| `shifting` | `date` | Shift date |

---

## 5. Amount / GST / TDS columns

| Table | Columns | Storage |
|-------|---------|---------|
| `invoicerecord1` | `invservicecharge`, `invotc`, `invgst`, `invtotalamount` | int |
| `porecord1` | `mrcvalue`, `otcvalue`, `gst`, `gstvalue` | int |
| `paymentreceive` | `payment_receive`, `gst_receive`, `total_receive`, `tdsdeduction`, `balanceamount` | int (`tdsdeduction` nullable) |
| `payment1` | `amount` | int |
| `operato` | `sdeposite`, `mrc`, `otc` | int |
| `fullrecord` | `value`, `gst`, `gstvalue` | **varchar** (legacy; formatting artifacts) |
| `expanses` | `expenses`, `futureexpenses` | **varchar** |
| `futureexpense` | `futureexpense` | int |
| `investor` | `iamount`, `profit` | int |
| `fepayment` | `amount` | int |

Typical money flow:

1. **PO** (`porecord1`) defines MRC/OTC/GST for a circuit.  
2. **Invoice** (`invoicerecord1`) bills customer (service + OTC + GST).  
3. **Receipt** (`paymentreceive`) records payment, GST received, **TDS**, balance.  
4. **Outbound** (`payment1` + `operato.mrc/otc/npdate`) tracks operator payouts / renewals.

---

## 6. Suggested indexes for modernization

Add indexes that match existing join/filter patterns. **Do not add hard FKs** until orphan `cktid` / invoice / PO values are cleaned (see integrity report).

```sql
-- Circuit hub lookups
CREATE INDEX idx_bbtracker2_cktid ON bbtracker2 (CKTID);

-- High-traffic child tables
CREATE INDEX idx_operato_cktid ON operato (cktid);
CREATE INDEX idx_operato_npdate ON operato (npdate);
CREATE INDEX idx_linkstatus_cktid ON linkstatus (cktid);
CREATE INDEX idx_linkstatus_date ON linkstatus (date);

CREATE INDEX idx_porecord1_cktid ON porecord1 (cktid);
CREATE INDEX idx_porecord1_pono ON porecord1 (pono);
CREATE INDEX idx_porecord1_po_id ON porecord1 (po_id);
CREATE INDEX idx_porecord1_inv_id ON porecord1 (inv_id);
CREATE INDEX idx_porecord1_invoiceno ON porecord1 (invoiceno);

CREATE INDEX idx_invoicerecord1_cktid ON invoicerecord1 (cktid);
CREATE INDEX idx_invoicerecord1_invoiceno ON invoicerecord1 (invoiceno);
CREATE INDEX idx_invoicerecord1_inv_id ON invoicerecord1 (inv_id);
CREATE INDEX idx_invoicerecord1_ponumber ON invoicerecord1 (ponumber);
CREATE INDEX idx_invoicerecord1_invdate ON invoicerecord1 (invdate);
CREATE INDEX idx_invoicerecord1_invvalid ON invoicerecord1 (invvalid);

CREATE INDEX idx_paymentreceive_cktid ON paymentreceive (cktid);
CREATE INDEX idx_paymentreceive_invoiceno ON paymentreceive (invoiceno);
CREATE INDEX idx_paymentreceive_pono ON paymentreceive (pono);
CREATE INDEX idx_paymentreceive_receivingdate ON paymentreceive (receivingdate);

CREATE INDEX idx_payment1_cktid ON payment1 (cktid);
CREATE INDEX idx_payment1_pono ON payment1 (pono);
CREATE INDEX idx_payment1_paymentdate ON payment1 (paymentdate);

CREATE INDEX idx_porenew_cktid ON porenew (cktid);
CREATE INDEX idx_porenew_pono_new ON porenew (pono_new);
CREATE INDEX idx_porenew_idate_new ON porenew (idate_new);

CREATE INDEX idx_expanses_cktid ON expanses (cktid);
CREATE INDEX idx_futureexpense_cktid ON futureexpense (cktid);
CREATE INDEX idx_fullrecord_cktid ON fullrecord (cktid);

-- Auth
CREATE UNIQUE INDEX uq_user_email ON user (email);  -- only after dedupe (currently unique in dump)
```

Optional later (after data cleanup): unique on `invoicerecord1.invoiceno`, unique on `bbtracker2.CKTID`, unique on `operato.cktid`.

---

## 7. Entity relationship (logical)

```mermaid
erDiagram
  bbtracker2 ||--o| operato : cktid
  bbtracker2 ||--o{ porecord1 : cktid
  bbtracker2 ||--o{ invoicerecord1 : cktid
  bbtracker2 ||--o{ payment1 : cktid
  bbtracker2 ||--o{ paymentreceive : cktid
  bbtracker2 ||--o{ porenew : cktid
  bbtracker2 ||--o{ linkstatus : cktid
  bbtracker2 ||--o{ expanses : cktid
  bbtracker2 ||--o{ futureexpense : cktid
  porecord1 ||--o{ invoicerecord1 : pono_ponumber
  porecord1 ||--o{ porenew : po_id
  invoicerecord1 ||--o{ paymentreceive : invoiceno
  porecord1 ||--o{ payment1 : pono
  user ||--o{ shifting : "name only, not FK"
```
