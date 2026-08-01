<?php
declare(strict_types=1);

/**
 * Operator Payments Due — legacy recharge view.
 * (Preserved from the original index.php)
 */

$pageTitle = 'Operator Payments Due';
include('authentication.php');
include('includes/header.php');

$today = time();

$stmt = db()->query(
    "SELECT bbtracker2.CKTID, bbtracker2.CNAME, bbtracker2.City, bbtracker2.Plan,
            bbtracker2.IDate, bbtracker2.mrc,
            operato.operatorname, operato.ploginid, operato.contact, operato.npdate
       FROM operato
      INNER JOIN bbtracker2 ON operato.cktid = bbtracker2.CKTID
      WHERE operato.paymentstatus != 'closed'
        AND operato.checklist = 'yes'"
);
$rows  = $stmt->fetchAll();
$count = 0;
$dueRows = [];

foreach ($rows as $row) {
    $installTs  = strtotime((string) ($row['IDate'] ?? ''));
    $installAge = ($installTs !== false) ? (int) floor(($today - $installTs) / 86400) : 999;

    if ($installAge >= 355) {
        continue;
    }

    $npdateTs = strtotime((string) ($row['npdate'] ?? ''));
    $daysLeft = ($npdateTs !== false) ? (int) floor(($npdateTs - $today) / 86400) : 999;

    if ($daysLeft < 5) {
        $row['_days_left']   = $daysLeft;
        $row['_install_age'] = $installAge;
        $dueRows[] = $row;
        $count++;
    }
}

// Sort by days_left ascending (most urgent first)
usort($dueRows, fn($a, $b) => $a['_days_left'] <=> $b['_days_left']);
?>
<div class="container-fluid px-4">

    <div class="page-header mt-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4><i class="bi bi-lightning-charge me-2"></i><?= e($pageTitle) ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?= e($pageTitle) ?></li>
                </ol>
            </nav>
        </div>
        <a href="<?= url('index.php') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
        </a>
    </div>

    <?php flash_render(); ?>

    <?php if ($count === 0): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>No operator payments are due within the next 5 days.
    </div>
    <?php else: ?>
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong><?= $count ?></strong> operator payment<?= $count !== 1 ? 's' : '' ?> due within 5 days.
    </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-table me-1"></i>Operator Payments Due (install &lt; 355 days, next payment &lt; 5 days)</span>
            <span class="badge bg-warning text-dark"><?= $count ?> records</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="myDataTable" class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>CKT ID</th>
                            <th>Customer Name</th>
                            <th>City / Plan</th>
                            <th>Installation</th>
                            <th>Age (days)</th>
                            <th>Next Payment</th>
                            <th class="text-danger">Days Left</th>
                            <th>MRC</th>
                            <th>Operator</th>
                            <th>Account ID</th>
                            <th>Contact</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($dueRows)): ?>
                        <tr><td colspan="12" class="text-center text-muted py-3">No records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($dueRows as $row):
                            $daysLeft = (int) $row['_days_left'];
                            $rowClass = $daysLeft <= 0 ? 'table-danger' : ($daysLeft <= 2 ? 'table-warning' : '');
                        ?>
                        <tr class="<?= $rowClass ?>">
                            <td><?= e(strtoupper((string) ($row['CKTID'] ?? ''))) ?></td>
                            <td><?= e((string) ($row['CNAME'] ?? '')) ?></td>
                            <td><?= e((string) ($row['City'] ?? '')) ?>/<?= e((string) ($row['Plan'] ?? '')) ?></td>
                            <td><?= e(format_date((string) ($row['IDate'] ?? ''))) ?></td>
                            <td><?= (int) $row['_install_age'] ?></td>
                            <td><?= e(format_date((string) ($row['npdate'] ?? ''))) ?></td>
                            <td class="<?= $daysLeft <= 0 ? 'text-danger fw-bold' : 'text-warning fw-bold' ?>">
                                <?= $daysLeft <= 0 ? 'OVERDUE' : $daysLeft ?>
                            </td>
                            <td class="amount"><?= e((string) ($row['mrc'] ?? '')) ?></td>
                            <td><?= e((string) ($row['operatorname'] ?? '')) ?></td>
                            <td><?= e((string) ($row['ploginid'] ?? '')) ?></td>
                            <td><?= e((string) ($row['contact'] ?? '')) ?></td>
                            <td class="text-center">
                                <a href="<?= url('addpayment.php?updateid=' . urlencode((string) ($row['CKTID'] ?? ''))) ?>"
                                   class="btn btn-xs btn-primary btn-sm" title="Add Payment">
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
<?php
include('includes/footer.php');
include('includes/scripts.php');
?>
