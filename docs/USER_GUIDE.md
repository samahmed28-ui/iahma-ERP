# User Guide (brief)

IAHMA Technology circuit & billing tracker. Sign in at `login.php`. Menus depend on your **role**.

---

## All roles

- **Dashboard** — KPIs for links, POs, invoices, receipts, expenses (what you see is role-relevant).
- **Search** (top bar) — find circuits, POs, invoices, payments.
- **Notifications** — upcoming PO renewals, unpaid invoices, operator payment dues.
- **Profile** — view account; change password (current password required).
- **Logout** — end session.

---

## Role 1 — Link operations & operators

| Task | Where |
|------|--------|
| Add a new circuit / link | Link Status → Add Record |
| Complete pending site info | Pending Info |
| View / edit links | All Records / All Links |
| Terminated sites | Terminated |
| Site shifting | Shifting |
| Operator pending / all | Operators menu |
| Edit operator | Edit from listing → Update Operator |

Focus: keep circuit inventory and last-mile operator data current.

---

## Role 2 — Finance (PO, invoice, payment, expense)

| Task | Where |
|------|--------|
| Add / pending / all POs | Purchase Orders |
| Renew a PO | PO Renewal / Renew form |
| Pending & all invoices; re-invoice | Invoices |
| Record customer receipts | Payments → receive flow |
| Operator / uplink payments | Pending Payment |
| Expenses | Expenses |
| Receivables ageing | Receivables Ageing |

Amounts display in ₹. GST defaults follow app settings (typically 18%). Upload supporting images/PDFs where the form offers a file field.

**Note:** PO image upload on Add PO may not store the file yet (known gap). Payment/expense uploads do.

---

## Role 3 — Reports & analytics

| Task | Where |
|------|--------|
| Month-wise reports | Reports → Month Wise |
| Invoice month-wise | Invoice Month Wise |
| Financial year | Financial Year (*page may be empty until implemented*) |
| Combined reports | All Reports / All Reports 2 |
| Charts | Charts (*stub until implemented*) |
| Ageing | Receivables Ageing |

Use reports for oversight; operational edits belong to roles 1–2.

---

## Tips

- Prefer the **Filter** box on large tables (DataTables).
- If login fails after a DB restore, confirm migrations ran and the email spelling is exact (one dump email contains a space).
- Never share passwords; change via Profile after first login.
