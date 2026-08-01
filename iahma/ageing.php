<?php
declare(strict_types=1);

$pageTitle = 'Receivables Ageing';
include('authentication.php');
auth_require_role(['2', '3']);

$sql = "SELECT i.invoiceno, i.cktid, i.ponumber, i.invdate, i.invvalid, i.invtotalamount,
               COALESCE(pr.total_receive, 0) AS total_receive,
               COALESCE(pr.tdsdeduction, 0) AS tdsdeduction,
               COALESCE(pr.balanceamount, i.invtotalamount) AS balanceamount,
               b.CNAME, b.City, b.company,
               DATEDIFF(CURDATE(), i.invdate) AS age_days
        FROM invoicerecord1 i
        LEFT JOIN bbtracker2 b ON b.CKTID = i.cktid
        LEFT JOIN (
            SELECT invoiceno,
                   SUM(total_receive) AS total_receive,
                   SUM(tdsdeduction) AS tdsdeduction,
                   SUM(balanceamount) AS balanceamount
            FROM paymentreceive
            GROUP BY invoiceno
        ) pr ON pr.invoiceno = i.invoiceno
        WHERE (i.receive_id = '' OR i.receive_id IS NULL OR COALESCE(pr.balanceamount, i.invtotalamount) > 0)
        ORDER BY age_days DESC";

try {
    $rows = db()->query($sql)->fetchAll();
} catch (Throwable $e) {
    app_log('ageing query failed: ' . $e->getMessage());
    $rows = [];
}

$buckets = [
    '0-30' => ['label' => '0–30 days', 'rows' => [], 'total' => 0.0],
    '31-60' => ['label' => '31–60 days', 'rows' => [], 'total' => 0.0],
    '61-90' => ['label' => '61–90 days', 'rows' => [], 'total' => 0.0],
    '90+' => ['label' => 'More than 90 days', 'rows' => [], 'total' => 0.0],
];

foreach ($rows as $row) {
    $age = (int) ($row['age_days'] ?? 0);
    $bal = (float) ($row['balanceamount'] ?? 0);
    if ($bal <= 0) {
        continue;
    }
    if ($age <= 30) {
        $key = '0-30';
    } elseif ($age <= 60) {
        $key = '31-60';
    } elseif ($age <= 90) {
        $key = '61-90';
    } else {
        $key = '90+';
    }
    $buckets[$key]['rows'][] = $row;
    $buckets[$key]['total'] += $bal;
}

include('includes/header.php');
?>
<div class="container-fluid px-4">
    <div class="page-header mt-4">
        <h4><i class="bi bi-hourglass-split me-2"></i>Receivables Ageing</h4>
        <p class="text-muted mb-0">Outstanding invoices classified by age from invoice date.</p>
    </div>

    <?php flash_render(); ?>

    <div class="row g-3 mb-4">
        <?php foreach ($buckets as $key => $bucket): ?>
            <div class="col-md-3">
                <div class="kpi-card">
                    <div class="kpi-label"><?= e($bucket['label']) ?></div>
                    <div class="kpi-value"><?= e(format_inr($bucket['total'])) ?></div>
                    <div class="text-muted small"><?= count($bucket['rows']) ?> invoice(s)</div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php foreach ($buckets as $bucket): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><?= e($bucket['label']) ?></strong>
                <span class="badge text-bg-secondary"><?= e(format_inr($bucket['total'])) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0 align-middle">
                        <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>Invoice date</th>
                            <th>Age (days)</th>
                            <th class="text-end">Invoice amount</th>
                            <th class="text-end">Outstanding</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($bucket['rows'] === []): ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">No invoices in this bucket.</td></tr>
                        <?php else: ?>
                            <?php foreach ($bucket['rows'] as $row): ?>
                                <tr>
                                    <td><?= e((string) $row['invoiceno']) ?></td>
                                    <td><?= e((string) $row['cktid']) ?></td>
                                    <td><?= e((string) ($row['CNAME'] ?? '')) ?></td>
                                    <td><?= e(format_date((string) ($row['invdate'] ?? ''))) ?></td>
                                    <td><?= e((string) ($row['age_days'] ?? '0')) ?></td>
                                    <td class="text-end"><?= e(format_inr((float) ($row['invtotalamount'] ?? 0))) ?></td>
                                    <td class="text-end"><?= e(format_inr((float) ($row['balanceamount'] ?? 0))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php
include('includes/footer.php');
include('includes/scripts.php');
