<?php
declare(strict_types=1);

$pageTitle = 'Dashboard';
include('authentication.php');
require_once __DIR__ . '/includes/dashboard_queries.php';

// -----------------------------------------------------------------------
// Gather KPI data
// -----------------------------------------------------------------------
$fy = indian_fy();

$kpi = [
    'active_links'       => dq_active_links_count(),
    'pending_info'       => dq_pending_link_info_count(),
    'payments_due'       => dq_operator_payments_due_count(),
    'terminated'         => dq_terminated_links_count(),
    'po_renewals'        => dq_po_renewals_due_count(),
    'pending_invoices'   => dq_pending_invoices_count(),
    'unpaid_invoices'    => dq_unpaid_invoices_count(),
    'total_invoiced'     => dq_total_invoiced(),
    'total_received'     => dq_total_received(),
    'outstanding'        => dq_total_outstanding(),
    'month_expenses'     => dq_current_month_expenses(),
    'fy_revenue'         => dq_fy_revenue(),
    'fy_expenses'        => dq_fy_expenses(),
];

// Chart data
$chartData = dq_monthly_revenue_expenses();

// Detail tables
$poRenewals       = dq_upcoming_po_renewals(10);
$unpaidInvoices   = dq_unpaid_invoices(10);
$operatorPayments = dq_upcoming_operator_payments(10);

$role = auth_role();

include('includes/header.php');
?>
<div class="container-fluid px-4">

    <div class="page-header mt-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active"><?= e($fy['label']) ?> &mdash; <?= e(date('d M Y')) ?></li>
                    </ol>
                </nav>
            </div>
            <!-- Quick actions by role -->
            <div class="d-flex flex-wrap gap-2">
                <?php if ($role === '1'): ?>
                <a href="<?= url('addlink.php') ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Add Link
                </a>
                <a href="<?= url('linkpinfo.php') ?>" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-exclamation-circle me-1"></i>Pending Info
                </a>
                <?php elseif ($role === '2'): ?>
                <a href="<?= url('addpo.php') ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-file-earmark-plus me-1"></i>Add PO
                </a>
                <a href="<?= url('addinvoice.php') ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-receipt me-1"></i>Add Invoice
                </a>
                <a href="<?= url('receivepayment.php') ?>" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-cash me-1"></i>Receive Payment
                </a>
                <?php elseif ($role === '3'): ?>
                <a href="<?= url('monthwise.php') ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-bar-chart me-1"></i>Month Report
                </a>
                <a href="<?= url('chart.php') ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pie-chart me-1"></i>Charts
                </a>
                <?php endif; ?>
                <a href="<?= url('notifications.php') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-bell me-1"></i>Notifications
                </a>
            </div>
        </div>
    </div>

    <?php flash_render(); ?>

    <!-- ================================================================
         KPI CARDS — Row 1: Link & Operator metrics
         ================================================================ -->
    <div class="row g-3 mb-3">

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('linkstatus.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-blue"><i class="bi bi-link-45deg"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value"><?= number_format($kpi['active_links']) ?></div>
                        <div class="kpi-label">Active Links</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('linkpinfo.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-yellow"><i class="bi bi-exclamation-circle"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value"><?= number_format($kpi['pending_info']) ?></div>
                        <div class="kpi-label">Pending Link Info</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('index-recharge-legacy.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-red"><i class="bi bi-lightning-charge"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value"><?= number_format($kpi['payments_due']) ?></div>
                        <div class="kpi-label">Operator Payments Due</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('terminated.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-navy"><i class="bi bi-x-circle"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value"><?= number_format($kpi['terminated']) ?></div>
                        <div class="kpi-label">Terminated Links</div>
                    </div>
                </div>
            </a>
        </div>

    </div><!-- /row 1 -->

    <!-- KPI CARDS — Row 2: Finance -->
    <div class="row g-3 mb-3">

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('renewalstatus.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-yellow"><i class="bi bi-arrow-clockwise"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value"><?= number_format($kpi['po_renewals']) ?></div>
                        <div class="kpi-label">PO Renewals Due</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('invoicestatus.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-yellow"><i class="bi bi-file-earmark-text"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value"><?= number_format($kpi['pending_invoices']) ?></div>
                        <div class="kpi-label">Pending Invoices (no invoice #)</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('paymentstatus.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-red"><i class="bi bi-hourglass-split"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value"><?= number_format($kpi['unpaid_invoices']) ?></div>
                        <div class="kpi-label">Unpaid Invoices</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('viewallinvoice.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-green"><i class="bi bi-receipt-cutoff"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value amount" style="font-size:1.1rem"><?= e(format_inr($kpi['total_invoiced'])) ?></div>
                        <div class="kpi-label">Total Invoiced</div>
                    </div>
                </div>
            </a>
        </div>

    </div><!-- /row 2 -->

    <!-- KPI CARDS — Row 3: Revenue / Expenses -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('viewallpayment.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-green"><i class="bi bi-cash-stack"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value amount" style="font-size:1.1rem"><?= e(format_inr($kpi['total_received'])) ?></div>
                        <div class="kpi-label">Total Received</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="kpi-icon kpi-red"><i class="bi bi-graph-down-arrow"></i></div>
                <div class="kpi-body">
                    <div class="kpi-value amount" style="font-size:1.1rem"><?= e(format_inr($kpi['outstanding'])) ?></div>
                    <div class="kpi-label">Outstanding Balance</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('finicialyear.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-blue"><i class="bi bi-graph-up-arrow"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value amount" style="font-size:1.1rem"><?= e(format_inr($kpi['fy_revenue'])) ?></div>
                        <div class="kpi-label"><?= e($fy['label']) ?> Revenue</div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('viewallexpense.php') ?>" class="text-decoration-none">
                <div class="kpi-card">
                    <div class="kpi-icon kpi-red"><i class="bi bi-wallet2"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-value amount" style="font-size:1.1rem"><?= e(format_inr($kpi['fy_expenses'])) ?></div>
                        <div class="kpi-label"><?= e($fy['label']) ?> Expenses</div>
                    </div>
                </div>
            </a>
        </div>

    </div><!-- /row 3 -->

    <!-- ================================================================
         CHARTS ROW
         ================================================================ -->
    <div class="row g-3 mb-4">

        <!-- Revenue vs Expenses — Bar chart -->
        <div class="col-12 col-xl-8">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-bar-chart-line me-2"></i>Monthly Revenue vs Expenses (last 12 months)</span>
                </div>
                <div class="card-body">
                    <canvas id="chartRevExp" style="max-height:280px"></canvas>
                </div>
            </div>
        </div>

        <!-- Invoice breakdown — Doughnut -->
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-pie-chart me-2"></i>Invoice Status
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <canvas id="chartInvoice" style="max-height:240px;max-width:240px"></canvas>
                    <div class="mt-3 text-center small">
                        <span class="me-3">
                            <span class="badge" style="background:#28a745">&nbsp;</span>
                            Received: <strong class="amount"><?= e(format_inr($kpi['total_received'])) ?></strong>
                        </span>
                        <span>
                            <span class="badge" style="background:#dc3545">&nbsp;</span>
                            Outstanding: <strong class="amount"><?= e(format_inr($kpi['outstanding'])) ?></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /charts row -->

    <!-- ================================================================
         DETAIL TABLES
         ================================================================ -->
    <div class="row g-3">

        <!-- PO Renewals -->
        <div class="col-12 col-xl-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-arrow-clockwise me-2"></i>PO Renewals Due (install &gt; 330 days)</span>
                    <a href="<?= url('renewalstatus.php') ?>" class="btn btn-xs btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>CKT ID</th>
                                    <th>Customer</th>
                                    <th>City</th>
                                    <th>PO No.</th>
                                    <th>Age (d)</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($poRenewals)): ?>
                                <tr><td colspan="6" class="text-center text-muted py-3">No renewals due.</td></tr>
                            <?php else: ?>
                                <?php foreach ($poRenewals as $r): ?>
                                <tr>
                                    <td><?= e(strtoupper((string) ($r['CKTID'] ?? ''))) ?></td>
                                    <td><?= e((string) ($r['CNAME'] ?? '')) ?></td>
                                    <td><?= e((string) ($r['City'] ?? '')) ?></td>
                                    <td><?= e((string) ($r['POstatus'] ?? '')) ?></td>
                                    <td>
                                        <span class="badge <?= (int)($r['age_days'] ?? 0) > 365 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                            <?= (int) ($r['age_days'] ?? 0) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= url('renewpo.php?updateid=' . urlencode((string) ($r['CKTID'] ?? ''))) ?>"
                                           class="btn btn-sm btn-outline-primary btn-xs" title="Renew">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Unpaid Invoices -->
        <div class="col-12 col-xl-6">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-hourglass-split me-2"></i>Unpaid Invoices (payment not received)</span>
                    <a href="<?= url('paymentstatus.php') ?>" class="btn btn-xs btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Customer</th>
                                    <th>Valid Until</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($unpaidInvoices)): ?>
                                <tr><td colspan="6" class="text-center text-muted py-3">No unpaid invoices.</td></tr>
                            <?php else: ?>
                                <?php foreach ($unpaidInvoices as $inv):
                                    $validTs  = strtotime((string) ($inv['invvalid'] ?? ''));
                                    $overdue  = $validTs !== false && $validTs < time();
                                ?>
                                <tr class="<?= $overdue ? 'table-danger' : '' ?>">
                                    <td><?= e((string) ($inv['invoiceno'] ?? '')) ?></td>
                                    <td><?= e((string) ($inv['CNAME'] ?? '')) ?></td>
                                    <td><?= e(format_date((string) ($inv['invvalid'] ?? ''))) ?></td>
                                    <td class="amount"><?= e(format_inr($inv['invtotalamount'] ?? 0)) ?></td>
                                    <td>
                                        <?php if ($overdue): ?>
                                            <span class="badge badge-overdue">Overdue</span>
                                        <?php else: ?>
                                            <span class="badge badge-pending"><?= e((string) ($inv['invprocess'] ?? 'Pending')) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= url('receivepayment.php?updateid=' . urlencode((string) ($inv['invoiceno'] ?? ''))) ?>"
                                           class="btn btn-sm btn-outline-success btn-xs" title="Receive Payment">
                                            <i class="bi bi-cash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /detail row 1 -->

    <!-- Operator Payments Due -->
    <div class="row g-3 mt-0 mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-lightning-charge me-2"></i>Upcoming Operator Payments (next &lt;5 days, install &lt;355 days)</span>
                    <a href="<?= url('index-recharge-legacy.php') ?>" class="btn btn-xs btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>CKT ID</th>
                                    <th>Customer</th>
                                    <th>City / Plan</th>
                                    <th>Operator</th>
                                    <th>Next Payment</th>
                                    <th class="text-danger">Days Left</th>
                                    <th>MRC</th>
                                    <th>Contact</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($operatorPayments)): ?>
                                <tr><td colspan="9" class="text-center text-muted py-3">No operator payments due shortly.</td></tr>
                            <?php else: ?>
                                <?php foreach ($operatorPayments as $op):
                                    $daysLeft = (int) ($op['days_left'] ?? 0);
                                    $rowClass = $daysLeft <= 0 ? 'table-danger' : ($daysLeft <= 2 ? 'table-warning' : '');
                                ?>
                                <tr class="<?= $rowClass ?>">
                                    <td><?= e(strtoupper((string) ($op['CKTID'] ?? ''))) ?></td>
                                    <td><?= e((string) ($op['CNAME'] ?? '')) ?></td>
                                    <td><?= e((string) ($op['City'] ?? '')) ?>/<?= e((string) ($op['Plan'] ?? '')) ?></td>
                                    <td><?= e((string) ($op['operatorname'] ?? '')) ?></td>
                                    <td><?= e(format_date((string) ($op['npdate'] ?? ''))) ?></td>
                                    <td class="fw-bold <?= $daysLeft <= 0 ? 'text-danger' : 'text-warning' ?>">
                                        <?= $daysLeft <= 0 ? 'OVERDUE' : $daysLeft ?>
                                    </td>
                                    <td class="amount"><?= e((string) ($op['mrc'] ?? '')) ?></td>
                                    <td><?= e((string) ($op['contact'] ?? '')) ?></td>
                                    <td>
                                        <a href="<?= url('addpayment.php?updateid=' . urlencode((string) ($op['CKTID'] ?? ''))) ?>"
                                           class="btn btn-sm btn-outline-primary btn-xs" title="Add Payment">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /operator payments row -->

</div><!-- /container -->

<?php
// Chart.js data for inline script
$chartLabels  = json_encode($chartData['labels'],  JSON_UNESCAPED_UNICODE);
$chartRevenue = json_encode($chartData['revenue']);
$chartExp     = json_encode($chartData['expenses']);

$invoiceReceived    = (float) $kpi['total_received'];
$invoiceOutstanding = max(0.0, (float) $kpi['outstanding']);

$extraScripts = <<<HTML
<script>
(function () {
    'use strict';

    // Revenue vs Expenses — bar chart
    var ctxBar = document.getElementById('chartRevExp');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: {$chartLabels},
                datasets: [
                    {
                        label: 'Revenue',
                        data: {$chartRevenue},
                        backgroundColor: 'rgba(40,167,69,0.75)',
                        borderColor: '#28a745',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Expenses',
                        data: {$chartExp},
                        backgroundColor: 'rgba(220,53,69,0.7)',
                        borderColor: '#dc3545',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top', labels: { font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                var val = ctx.parsed.y || 0;
                                return ctx.dataset.label + ': \u20B9' + val.toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2});
                            }
                        }
                    }
                },
                scales: {
                    x: { ticks: { font: { size: 10 } } },
                    y: {
                        ticks: {
                            font: { size: 10 },
                            callback: function(v) {
                                if (v >= 100000) return '\u20B9' + (v/100000).toFixed(1) + 'L';
                                if (v >= 1000)   return '\u20B9' + (v/1000).toFixed(1) + 'k';
                                return '\u20B9' + v;
                            }
                        }
                    }
                }
            }
        });
    }

    // Invoice doughnut
    var ctxDonut = document.getElementById('chartInvoice');
    if (ctxDonut) {
        var received    = {$invoiceReceived};
        var outstanding = {$invoiceOutstanding};
        var hasData     = (received + outstanding) > 0;
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: ['Received', 'Outstanding'],
                datasets: [{
                    data: hasData ? [received, outstanding] : [1, 0],
                    backgroundColor: hasData
                        ? ['rgba(40,167,69,0.85)', 'rgba(220,53,69,0.85)']
                        : ['rgba(200,200,200,0.5)', 'rgba(200,200,200,0.1)'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                var val = ctx.parsed || 0;
                                return ctx.label + ': \u20B9' + val.toLocaleString('en-IN', {minimumFractionDigits:2});
                            }
                        }
                    }
                }
            }
        });
    }
})();
</script>
HTML;

include('includes/footer.php');
include('includes/scripts.php');
?>
