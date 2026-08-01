<?php
declare(strict_types=1);

/**
 * Dashboard query helpers — all return scalars or arrays of rows.
 * Uses db() PDO. Silently returns safe defaults on error.
 */

// -----------------------------------------------------------------------
// KPI counts
// -----------------------------------------------------------------------

if (!function_exists('dq_active_links_count')) {
    /** Links in bbtracker2 that have NOT been terminated (not in linkstatus). */
    function dq_active_links_count(): int
    {
        try {
            $stmt = db()->query(
                'SELECT COUNT(*) FROM bbtracker2
                 WHERE CKTID NOT IN (SELECT cktid FROM linkstatus)'
            );
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}

if (!function_exists('dq_pending_link_info_count')) {
    /** Links missing LC name or LC contact in the operato table. */
    function dq_pending_link_info_count(): int
    {
        try {
            $stmt = db()->query(
                "SELECT COUNT(*) FROM operato
                  INNER JOIN bbtracker2 ON operato.cktid = bbtracker2.cktid
                  WHERE (lcname = '' OR lcname IS NULL
                     OR  LCcontact = '' OR LCcontact IS NULL)"
            );
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}

if (!function_exists('dq_operator_payments_due_count')) {
    /**
     * Count operator payments due:
     *   - paymentstatus != 'closed'
     *   - checklist = 'yes'
     *   - install age < 355 days
     *   - npdate within the next 5 days (from today)
     */
    function dq_operator_payments_due_count(): int
    {
        try {
            $stmt = db()->query(
                "SELECT COUNT(*) FROM operato
                  INNER JOIN bbtracker2 ON operato.cktid = bbtracker2.cktid
                  WHERE paymentstatus != 'closed'
                    AND checklist = 'yes'
                    AND DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) < 355
                    AND DATEDIFF(STR_TO_DATE(operato.npdate, '%Y-%m-%d'), NOW()) < 5"
            );
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}

if (!function_exists('dq_terminated_links_count')) {
    /** Links that appear in linkstatus (terminated). */
    function dq_terminated_links_count(): int
    {
        try {
            $stmt = db()->query('SELECT COUNT(*) FROM linkstatus');
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}

if (!function_exists('dq_po_renewals_due_count')) {
    /** Active POs whose link install date is > 330 days ago (renewal due). */
    function dq_po_renewals_due_count(): int
    {
        try {
            $stmt = db()->query(
                "SELECT COUNT(*) FROM operato
                  INNER JOIN bbtracker2 ON operato.cktid = bbtracker2.cktid
                  WHERE bbtracker2.POstatus != '' AND bbtracker2.POstatus IS NOT NULL
                    AND paymentstatus != 'closed'
                    AND DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) > 330"
            );
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}

if (!function_exists('dq_pending_invoices_count')) {
    /** PO records where invoice number has not been assigned. */
    function dq_pending_invoices_count(): int
    {
        try {
            $stmt = db()->query(
                "SELECT COUNT(*) FROM porecord1 WHERE invoiceno = '' OR invoiceno IS NULL"
            );
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}

if (!function_exists('dq_unpaid_invoices_count')) {
    /** Invoices not yet payment-received (receive_id empty). */
    function dq_unpaid_invoices_count(): int
    {
        try {
            $stmt = db()->query(
                "SELECT COUNT(*) FROM invoicerecord1 WHERE receive_id = '' OR receive_id IS NULL"
            );
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}

// -----------------------------------------------------------------------
// Financial totals
// -----------------------------------------------------------------------

if (!function_exists('dq_total_invoiced')) {
    function dq_total_invoiced(): float
    {
        try {
            $stmt = db()->query('SELECT COALESCE(SUM(invtotalamount), 0) FROM invoicerecord1');
            return (float) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0.0;
        }
    }
}

if (!function_exists('dq_total_received')) {
    function dq_total_received(): float
    {
        try {
            $stmt = db()->query('SELECT COALESCE(SUM(total_receive), 0) FROM paymentreceive');
            return (float) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0.0;
        }
    }
}

if (!function_exists('dq_total_outstanding')) {
    function dq_total_outstanding(): float
    {
        try {
            $stmt = db()->query(
                'SELECT COALESCE(SUM(balanceamount), 0) FROM paymentreceive'
            );
            return (float) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0.0;
        }
    }
}

if (!function_exists('dq_current_month_expenses')) {
    function dq_current_month_expenses(): float
    {
        try {
            $stmt = db()->query(
                'SELECT COALESCE(SUM(amount), 0) FROM payment1
                  WHERE MONTH(paymentdate) = MONTH(CURDATE())
                    AND YEAR(paymentdate)  = YEAR(CURDATE())'
            );
            return (float) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0.0;
        }
    }
}

if (!function_exists('dq_fy_revenue')) {
    /** Total payment received within the current Indian FY. */
    function dq_fy_revenue(): float
    {
        try {
            $fy   = indian_fy();
            $stmt = db()->prepare(
                'SELECT COALESCE(SUM(total_receive), 0) FROM paymentreceive
                  WHERE receivingdate BETWEEN ? AND ?'
            );
            $stmt->execute([$fy['start'], $fy['end']]);
            return (float) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0.0;
        }
    }
}

if (!function_exists('dq_fy_expenses')) {
    /** Total expenses within the current Indian FY. */
    function dq_fy_expenses(): float
    {
        try {
            $fy   = indian_fy();
            $stmt = db()->prepare(
                'SELECT COALESCE(SUM(amount), 0) FROM payment1
                  WHERE paymentdate BETWEEN ? AND ?'
            );
            $stmt->execute([$fy['start'], $fy['end']]);
            return (float) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0.0;
        }
    }
}

// -----------------------------------------------------------------------
// Chart data
// -----------------------------------------------------------------------

if (!function_exists('dq_monthly_revenue_expenses')) {
    /**
     * Return last 12 months of revenue + expenses.
     *
     * @return array{labels: string[], revenue: float[], expenses: float[]}
     */
    function dq_monthly_revenue_expenses(): array
    {
        $labels   = [];
        $revenue  = [];
        $expenses = [];

        try {
            // Revenue by month
            $stmtRev = db()->query(
                "SELECT DATE_FORMAT(receivingdate, '%Y-%m') AS ym,
                        COALESCE(SUM(total_receive), 0) AS total
                   FROM paymentreceive
                  WHERE receivingdate >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                  GROUP BY ym ORDER BY ym"
            );
            $revMap = [];
            foreach ($stmtRev->fetchAll() as $r) {
                $revMap[$r['ym']] = (float) $r['total'];
            }

            // Expenses by month
            $stmtExp = db()->query(
                "SELECT DATE_FORMAT(paymentdate, '%Y-%m') AS ym,
                        COALESCE(SUM(amount), 0) AS total
                   FROM payment1
                  WHERE paymentdate >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                  GROUP BY ym ORDER BY ym"
            );
            $expMap = [];
            foreach ($stmtExp->fetchAll() as $r) {
                $expMap[$r['ym']] = (float) $r['total'];
            }

            // Build last-12-months spine
            for ($i = 11; $i >= 0; $i--) {
                $ts     = strtotime("-{$i} month");
                $ym     = date('Y-m', $ts);
                $labels[] = date('M Y', $ts);
                $revenue[]  = $revMap[$ym]  ?? 0.0;
                $expenses[] = $expMap[$ym]  ?? 0.0;
            }
        } catch (\Throwable) {
            // Return empty spine so the chart still renders
            for ($i = 11; $i >= 0; $i--) {
                $ts     = strtotime("-{$i} month");
                $labels[] = date('M Y', $ts);
                $revenue[]  = 0.0;
                $expenses[] = 0.0;
            }
        }

        return compact('labels', 'revenue', 'expenses');
    }
}

// -----------------------------------------------------------------------
// Detail tables
// -----------------------------------------------------------------------

if (!function_exists('dq_upcoming_po_renewals')) {
    /**
     * Top N active links whose install date is > 330 days ago (PO renewal due).
     *
     * @return array<int, array<string, mixed>>
     */
    function dq_upcoming_po_renewals(int $limit = 10): array
    {
        try {
            $stmt = db()->prepare(
                "SELECT bbtracker2.CKTID, bbtracker2.CNAME, bbtracker2.City,
                        bbtracker2.Plan, bbtracker2.IDate, bbtracker2.POstatus,
                        bbtracker2.company,
                        DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) AS age_days
                   FROM bbtracker2
                  INNER JOIN operato ON operato.cktid = bbtracker2.CKTID
                  WHERE bbtracker2.POstatus != '' AND bbtracker2.POstatus IS NOT NULL
                    AND operato.paymentstatus != 'closed'
                    AND DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) > 330
                  ORDER BY age_days DESC
                  LIMIT ?"
            );
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('dq_unpaid_invoices')) {
    /**
     * Invoices with receive_id empty (payment not received).
     *
     * @return array<int, array<string, mixed>>
     */
    function dq_unpaid_invoices(int $limit = 10): array
    {
        try {
            $stmt = db()->prepare(
                "SELECT i.invoiceno, i.cktid, b.CNAME, b.City, b.Plan,
                        i.invdate, i.invvalid, i.invtotalamount, i.invprocess
                   FROM invoicerecord1 i
                  INNER JOIN bbtracker2 b ON i.cktid = b.CKTID
                  WHERE i.receive_id = '' OR i.receive_id IS NULL
                  ORDER BY i.invvalid ASC
                  LIMIT ?"
            );
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('dq_upcoming_operator_payments')) {
    /**
     * Upcoming operator payments (npdate within next 5 days, install < 355 days).
     *
     * @return array<int, array<string, mixed>>
     */
    function dq_upcoming_operator_payments(int $limit = 10): array
    {
        try {
            $stmt = db()->prepare(
                "SELECT bbtracker2.CKTID, bbtracker2.CNAME, bbtracker2.City,
                        bbtracker2.Plan, bbtracker2.IDate, bbtracker2.mrc,
                        operato.operatorname, operato.ploginid, operato.contact,
                        operato.npdate,
                        DATEDIFF(STR_TO_DATE(operato.npdate, '%Y-%m-%d'), NOW()) AS days_left,
                        DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d'))  AS age_days
                   FROM operato
                  INNER JOIN bbtracker2 ON operato.cktid = bbtracker2.CKTID
                  WHERE operato.paymentstatus != 'closed'
                    AND operato.checklist = 'yes'
                    AND DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) < 355
                    AND DATEDIFF(STR_TO_DATE(operato.npdate, '%Y-%m-%d'), NOW()) < 5
                  ORDER BY days_left ASC
                  LIMIT ?"
            );
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }
}

// -----------------------------------------------------------------------
// Notification helpers (used by notifications.php)
// -----------------------------------------------------------------------

if (!function_exists('dq_notif_po_renewals')) {
    /** POs with install age > 330 days. */
    function dq_notif_po_renewals(int $limit = 50): array
    {
        try {
            $stmt = db()->prepare(
                "SELECT bbtracker2.CKTID, bbtracker2.CNAME, bbtracker2.IDate,
                        bbtracker2.POstatus, bbtracker2.company,
                        DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) AS age_days
                   FROM bbtracker2
                  INNER JOIN operato ON operato.cktid = bbtracker2.CKTID
                  WHERE bbtracker2.POstatus != '' AND bbtracker2.POstatus IS NOT NULL
                    AND operato.paymentstatus != 'closed'
                    AND DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) > 330
                  ORDER BY age_days DESC
                  LIMIT ?"
            );
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('dq_notif_expiring_invoices')) {
    /** Invoices with invvalid in the past or within 7 days, and still unpaid. */
    function dq_notif_expiring_invoices(int $limit = 50): array
    {
        try {
            $stmt = db()->prepare(
                "SELECT i.invoiceno, i.cktid, b.CNAME, i.invvalid,
                        i.invtotalamount, i.invprocess,
                        DATEDIFF(STR_TO_DATE(i.invvalid, '%Y-%m-%d'), CURDATE()) AS days_left
                   FROM invoicerecord1 i
                  INNER JOIN bbtracker2 b ON i.cktid = b.CKTID
                  WHERE (i.receive_id = '' OR i.receive_id IS NULL)
                    AND i.invvalid != '' AND i.invvalid IS NOT NULL
                    AND DATEDIFF(STR_TO_DATE(i.invvalid, '%Y-%m-%d'), CURDATE()) <= 7
                  ORDER BY days_left ASC
                  LIMIT ?"
            );
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('dq_notif_operator_payments')) {
    /** Operator payments with npdate within 7 days. */
    function dq_notif_operator_payments(int $limit = 50): array
    {
        try {
            $stmt = db()->prepare(
                "SELECT bbtracker2.CKTID, bbtracker2.CNAME, bbtracker2.mrc,
                        operato.operatorname, operato.npdate,
                        DATEDIFF(STR_TO_DATE(operato.npdate, '%Y-%m-%d'), NOW()) AS days_left
                   FROM operato
                  INNER JOIN bbtracker2 ON operato.cktid = bbtracker2.CKTID
                  WHERE operato.paymentstatus != 'closed'
                    AND operato.checklist = 'yes'
                    AND DATEDIFF(NOW(), STR_TO_DATE(bbtracker2.IDate, '%Y-%m-%d')) < 355
                    AND DATEDIFF(STR_TO_DATE(operato.npdate, '%Y-%m-%d'), NOW()) <= 7
                  ORDER BY days_left ASC
                  LIMIT ?"
            );
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('dq_notif_outstanding_payments')) {
    /** Customers with outstanding (balanceamount > 0) in paymentreceive. */
    function dq_notif_outstanding_payments(int $limit = 50): array
    {
        try {
            $stmt = db()->prepare(
                "SELECT pr.cktid, b.CNAME, pr.invoiceno, pr.balanceamount, pr.receivingdate
                   FROM paymentreceive pr
                  INNER JOIN bbtracker2 b ON pr.cktid = b.CKTID
                  WHERE pr.balanceamount > 0
                  ORDER BY pr.balanceamount DESC
                  LIMIT ?"
            );
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }
}
