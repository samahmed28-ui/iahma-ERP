# Database Map

**Status:** BLOCKED — awaiting `progretiontracker.sql`.

## Tables expected from task brief

| Table | Notes (from brief; verify against dump) |
|-------|------------------------------------------|
| `bbtracker2` | Likely broadband / link tracker |
| `checklist` | Checklist records |
| `expanses` | Expenses (legacy spelling — keep DB name) |
| `fepayment` | Future / FE payment related |
| `fullrecord` | Consolidated / full link record |
| `futureexpense` | Future expenses |
| `investor` | Investor records |
| `invoicerecord1` | Invoice records |
| `linkstatus` | Link status |
| `operato` | Operators (legacy spelling — keep DB name) |
| `payment1` | Payment records |
| `paymentreceive` | Payment receipt |
| `photo` | Uploaded photos / documents metadata |
| `porecord1` | Purchase order records |
| `porenew` | PO renewals |
| `progretion` | Progression / core tracker (legacy spelling) |
| `shifting` | Link shifting |
| `user` | Application users (password column present) |

After the dump is imported locally for analysis (non-destructive), this document will include columns, indexes, relationships, and integrity findings.
