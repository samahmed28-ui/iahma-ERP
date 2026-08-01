<?php
declare(strict_types=1);

$pageTitle = 'Notifications';
include('authentication.php');
require_once __DIR__ . '/includes/dashboard_queries.php';

// Gather all notification data
$poRenewals      = dq_notif_po_renewals(50);
$expiringInv     = dq_notif_expiring_invoices(50);
$operatorDue     = dq_notif_operator_payments(50);
$pendingInfoCnt  = dq_pending_link_info_count();
$outstanding     = dq_notif_outstanding_payments(50);

$totalBadge = count($poRenewals)
            + count($expiringInv)
            + count($operatorDue)
            + ($pendingInfoCnt > 0 ? 1 : 0)
            + count($outstanding);

include('includes/header.php');
?>
<div class="container-fluid px-4">

    <div class="page-header mt-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4>
                <i class="bi bi-bell me-2"></i>Notifications
                <?php if ($totalBadge > 0): ?>
                <span class="badge bg-danger ms-1" style="font-size:0.7rem;vertical-align:middle"><?= $totalBadge ?></span>
                <?php endif; ?>
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Notifications</li>
                </ol>
            </nav>
        </div>
        <a href="<?= url('index.php') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>

    <?php flash_render(); ?>

    <?php if ($totalBadge === 0): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill me-2"></i>
        All clear! No pending notifications at this time.
    </div>
    <?php endif; ?>

    <!-- ============================================================
         1. PO Renewals Due
         ============================================================ -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-arrow-clockwise me-2"></i>PO Renewals Due (install &gt; 330 days)</span>
            <div class="d-flex align-items-center gap-2">
                <span class="badge <?= count($poRenewals) > 0 ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                    <?= count($poRenewals) ?>
                </span>
                <a href="<?= url('renewalstatus.php') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($poRenewals)): ?>
            <div class="p-3 text-muted text-center">No PO renewals currently due.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>Company</th>
                            <th>PO No.</th>
                            <th>Install Date</th>
                            <th>Age (days)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($poRenewals as $r):
                        $age = (int) ($r['age_days'] ?? 0);
                    ?>
                    <tr>
                        <td><strong><?= e(strtoupper((string) ($r['CKTID'] ?? ''))) ?></strong></td>
                        <td><?= e((string) ($r['CNAME'] ?? '')) ?></td>
                        <td><?= e((string) ($r['company'] ?? '')) ?></td>
                        <td><?= e((string) ($r['POstatus'] ?? '')) ?></td>
                        <td><?= e(format_date((string) ($r['IDate'] ?? ''))) ?></td>
                        <td>
                            <span class="badge <?= $age > 365 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                <?= $age ?>d
                            </span>
                        </td>
                        <td class="action-links">
                            <a href="<?= url('renewpo.php?updateid=' . urlencode((string) ($r['CKTID'] ?? ''))) ?>"
                               title="Renew PO"><i class="bi bi-pencil"></i> Renew</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============================================================
         2. Expiring / Overdue Invoices
         ============================================================ -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-calendar-x me-2"></i>Invoice Valid Date &mdash; Expired or within 7 Days (Unpaid)</span>
            <div class="d-flex align-items-center gap-2">
                <span class="badge <?= count($expiringInv) > 0 ? 'bg-danger' : 'bg-secondary' ?>">
                    <?= count($expiringInv) ?>
                </span>
                <a href="<?= url('paymentstatus.php') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($expiringInv)): ?>
            <div class="p-3 text-muted text-center">No expiring invoices.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>Valid Until</th>
                            <th>Days Left</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($expiringInv as $inv):
                        $daysLeft = (int) ($inv['days_left'] ?? 0);
                        $rowClass = $daysLeft < 0 ? 'table-danger' : ($daysLeft <= 3 ? 'table-warning' : '');
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td><strong><?= e((string) ($inv['invoiceno'] ?? '')) ?></strong></td>
                        <td><?= e(strtoupper((string) ($inv['cktid'] ?? ''))) ?></td>
                        <td><?= e((string) ($inv['CNAME'] ?? '')) ?></td>
                        <td><?= e(format_date((string) ($inv['invvalid'] ?? ''))) ?></td>
                        <td>
                            <?php if ($daysLeft < 0): ?>
                                <span class="badge bg-danger">Expired <?= abs($daysLeft) ?>d ago</span>
                            <?php elseif ($daysLeft === 0): ?>
                                <span class="badge bg-danger">Today</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?= $daysLeft ?>d left</span>
                            <?php endif; ?>
                        </td>
                        <td class="amount"><?= e(format_inr($inv['invtotalamount'] ?? 0)) ?></td>
                        <td>
                            <span class="badge badge-pending"><?= e((string) ($inv['invprocess'] ?? 'Pending')) ?></span>
                        </td>
                        <td class="action-links">
                            <a href="<?= url('receivepayment.php?updateid=' . urlencode((string) ($inv['invoiceno'] ?? ''))) ?>"
                               title="Receive Payment"><i class="bi bi-cash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============================================================
         3. Operator Payments Due (within 7 days)
         ============================================================ -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-lightning-charge me-2"></i>Operator Payments Due within 7 Days</span>
            <div class="d-flex align-items-center gap-2">
                <span class="badge <?= count($operatorDue) > 0 ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                    <?= count($operatorDue) ?>
                </span>
                <a href="<?= url('index-recharge-legacy.php') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($operatorDue)): ?>
            <div class="p-3 text-muted text-center">No operator payments due within 7 days.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>Operator</th>
                            <th>Next Payment</th>
                            <th>Days Left</th>
                            <th>MRC</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($operatorDue as $op):
                        $daysLeft = (int) ($op['days_left'] ?? 0);
                        $rowClass = $daysLeft <= 0 ? 'table-danger' : ($daysLeft <= 2 ? 'table-warning' : '');
                    ?>
                    <tr class="<?= $rowClass ?>">
                        <td><strong><?= e(strtoupper((string) ($op['CKTID'] ?? ''))) ?></strong></td>
                        <td><?= e((string) ($op['CNAME'] ?? '')) ?></td>
                        <td><?= e((string) ($op['operatorname'] ?? '')) ?></td>
                        <td><?= e(format_date((string) ($op['npdate'] ?? ''))) ?></td>
                        <td>
                            <?php if ($daysLeft <= 0): ?>
                                <span class="badge bg-danger">OVERDUE</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?= $daysLeft ?>d</span>
                            <?php endif; ?>
                        </td>
                        <td class="amount"><?= e((string) ($op['mrc'] ?? '')) ?></td>
                        <td class="action-links">
                            <a href="<?= url('addpayment.php?updateid=' . urlencode((string) ($op['CKTID'] ?? ''))) ?>"
                               title="Add Payment"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============================================================
         4. Pending Link Info
         ============================================================ -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-exclamation-circle me-2"></i>Pending Link Information (missing LC name / contact)</span>
            <div class="d-flex align-items-center gap-2">
                <span class="badge <?= $pendingInfoCnt > 0 ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                    <?= $pendingInfoCnt ?>
                </span>
                <a href="<?= url('linkpinfo.php') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
        </div>
        <div class="card-body">
            <?php if ($pendingInfoCnt === 0): ?>
            <p class="text-muted mb-0">All link information is complete.</p>
            <?php else: ?>
            <p class="mb-0">
                <span class="badge bg-warning text-dark me-2"><?= $pendingInfoCnt ?></span>
                link<?= $pendingInfoCnt !== 1 ? 's are' : ' is' ?> missing LC name or LC contact.
                <a href="<?= url('linkpinfo.php') ?>" class="ms-2">View &amp; fill in missing info &rarr;</a>
            </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============================================================
         5. Outstanding Customer Payments
         ============================================================ -->
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-wallet2 me-2"></i>Outstanding Customer Payments (balance &gt; 0)</span>
            <div class="d-flex align-items-center gap-2">
                <span class="badge <?= count($outstanding) > 0 ? 'bg-danger' : 'bg-secondary' ?>">
                    <?= count($outstanding) ?>
                </span>
                <a href="<?= url('viewallpayment.php') ?>" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($outstanding)): ?>
            <div class="p-3 text-muted text-center">No outstanding payments.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>Invoice #</th>
                            <th>Last Payment</th>
                            <th>Balance</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($outstanding as $row): ?>
                    <tr>
                        <td><?= e(strtoupper((string) ($row['cktid'] ?? ''))) ?></td>
                        <td><?= e((string) ($row['CNAME'] ?? '')) ?></td>
                        <td><?= e((string) ($row['invoiceno'] ?? '')) ?></td>
                        <td><?= e(format_date((string) ($row['receivingdate'] ?? ''))) ?></td>
                        <td class="amount text-danger fw-bold"><?= e(format_inr($row['balanceamount'] ?? 0)) ?></td>
                        <td class="action-links">
                            <a href="<?= url('receivepayment.php?updateid=' . urlencode((string) ($row['invoiceno'] ?? ''))) ?>"
                               title="Receive Payment"><i class="bi bi-cash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php
include('includes/footer.php');
include('includes/scripts.php');
?>
