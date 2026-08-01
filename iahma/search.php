<?php
declare(strict_types=1);

$pageTitle = 'Search';
include('authentication.php');

$q       = trim((string) ($_GET['q'] ?? ''));
$results = [];
$searched = false;

if ($q !== '') {
    $searched = true;
    $like     = '%' . $q . '%';
    $limit    = 50;

    // --- bbtracker2: CKTID / CNAME / City / company --------------------------
    try {
        $stmt = db()->prepare(
            "SELECT CKTID, CNAME, City, Plan, IDate, POstatus, company
               FROM bbtracker2
              WHERE CKTID LIKE ? OR CNAME LIKE ? OR City LIKE ? OR company LIKE ?
              LIMIT ?"
        );
        $stmt->execute([$like, $like, $like, $like, $limit]);
        $results['links'] = $stmt->fetchAll();
    } catch (\Throwable) {
        $results['links'] = [];
    }

    // --- porecord1: pono -------------------------------------------------------
    try {
        $stmt = db()->prepare(
            "SELECT p.cktid, p.pono, p.company, p.invoiceno, b.CNAME, b.City
               FROM porecord1 p
          LEFT JOIN bbtracker2 b ON b.CKTID = p.cktid
              WHERE p.pono LIKE ? OR p.company LIKE ?
              LIMIT ?"
        );
        $stmt->execute([$like, $like, $limit]);
        $results['po'] = $stmt->fetchAll();
    } catch (\Throwable) {
        $results['po'] = [];
    }

    // --- invoicerecord1: invoiceno ---------------------------------------------
    try {
        $stmt = db()->prepare(
            "SELECT i.invoiceno, i.cktid, i.ponumber, i.invdate, i.invtotalamount,
                    i.invprocess, i.receive_id, b.CNAME, b.City
               FROM invoicerecord1 i
          LEFT JOIN bbtracker2 b ON b.CKTID = i.cktid
              WHERE i.invoiceno LIKE ? OR i.ponumber LIKE ?
              LIMIT ?"
        );
        $stmt->execute([$like, $like, $limit]);
        $results['invoices'] = $stmt->fetchAll();
    } catch (\Throwable) {
        $results['invoices'] = [];
    }

    // --- operato: operatorname -------------------------------------------------
    try {
        $stmt = db()->prepare(
            "SELECT o.cktid, o.operatorname, o.ploginid, o.contact, o.paymentstatus,
                    o.npdate, b.CNAME, b.City
               FROM operato o
          LEFT JOIN bbtracker2 b ON b.CKTID = o.cktid
              WHERE o.operatorname LIKE ? OR o.ploginid LIKE ?
              LIMIT ?"
        );
        $stmt->execute([$like, $like, $limit]);
        $results['operators'] = $stmt->fetchAll();
    } catch (\Throwable) {
        $results['operators'] = [];
    }
}

$totalResults = array_sum(array_map('count', $results));

include('includes/header.php');
?>
<div class="container-fluid px-4">

    <div class="page-header mt-4">
        <h4><i class="bi bi-search me-2"></i>Search</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Search</li>
            </ol>
        </nav>
    </div>

    <!-- Search bar -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= url('search.php') ?>" role="search">
                <div class="input-group">
                    <input
                        type="search"
                        name="q"
                        class="form-control form-control-lg"
                        placeholder="Search by CKT ID, customer name, city, company, PO number, invoice number, operator&hellip;"
                        value="<?= e($q) ?>"
                        autofocus
                        aria-label="Search query"
                    >
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search me-1"></i>Search
                    </button>
                    <?php if ($q !== ''): ?>
                    <a href="<?= url('search.php') ?>" class="btn btn-outline-secondary">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if ($searched && $q !== ''): ?>

    <!-- Result summary -->
    <div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
        <span class="text-muted">Results for</span>
        <strong class="text-navy">&ldquo;<?= e($q) ?>&rdquo;</strong>
        <span class="badge bg-secondary"><?= $totalResults ?> total</span>
    </div>

    <!-- ====== LINKS (bbtracker2) ====== -->
    <?php if (!empty($results['links'])): ?>
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-link-45deg me-2"></i>Links / Circuits</span>
            <span class="badge bg-primary"><?= count($results['links']) ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>City</th>
                            <th>Plan</th>
                            <th>Install Date</th>
                            <th>PO No.</th>
                            <th>Company</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($results['links'] as $row): ?>
                    <tr>
                        <td><strong><?= e(strtoupper((string) ($row['CKTID'] ?? ''))) ?></strong></td>
                        <td><?= e((string) ($row['CNAME'] ?? '')) ?></td>
                        <td><?= e((string) ($row['City'] ?? '')) ?></td>
                        <td><?= e((string) ($row['Plan'] ?? '')) ?></td>
                        <td><?= e(format_date((string) ($row['IDate'] ?? ''))) ?></td>
                        <td><?= e((string) ($row['POstatus'] ?? '')) ?></td>
                        <td><?= e((string) ($row['company'] ?? '')) ?></td>
                        <td class="action-links">
                            <a href="<?= url('updateoperator.php?updateid=' . urlencode((string) ($row['CKTID'] ?? ''))) ?>"
                               title="View/Edit"><i class="bi bi-pencil"></i></a>
                            <a href="<?= url('addpo.php?updateid=' . urlencode((string) ($row['CKTID'] ?? ''))) ?>"
                               title="PO"><i class="bi bi-file-earmark-text"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ====== PURCHASE ORDERS (porecord1) ====== -->
    <?php if (!empty($results['po'])): ?>
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-file-earmark-text me-2"></i>Purchase Orders</span>
            <span class="badge bg-primary"><?= count($results['po']) ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>City</th>
                            <th>PO Number</th>
                            <th>Company</th>
                            <th>Invoice #</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($results['po'] as $row): ?>
                    <tr>
                        <td><?= e(strtoupper((string) ($row['cktid'] ?? ''))) ?></td>
                        <td><?= e((string) ($row['CNAME'] ?? '')) ?></td>
                        <td><?= e((string) ($row['City'] ?? '')) ?></td>
                        <td><strong><?= e((string) ($row['pono'] ?? '')) ?></strong></td>
                        <td><?= e((string) ($row['company'] ?? '')) ?></td>
                        <td>
                            <?php if (!empty($row['invoiceno'])): ?>
                                <span class="badge badge-active"><?= e((string) $row['invoiceno']) ?></span>
                            <?php else: ?>
                                <span class="badge badge-pending">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="action-links">
                            <a href="<?= url('addinvoice.php?updateid=' . urlencode((string) ($row['cktid'] ?? ''))) ?>"
                               title="Invoice"><i class="bi bi-receipt"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ====== INVOICES (invoicerecord1) ====== -->
    <?php if (!empty($results['invoices'])): ?>
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-receipt me-2"></i>Invoices</span>
            <span class="badge bg-primary"><?= count($results['invoices']) ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>City</th>
                            <th>PO Number</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($results['invoices'] as $row):
                        $isPaid = !empty($row['receive_id']);
                    ?>
                    <tr>
                        <td><strong><?= e((string) ($row['invoiceno'] ?? '')) ?></strong></td>
                        <td><?= e(strtoupper((string) ($row['cktid'] ?? ''))) ?></td>
                        <td><?= e((string) ($row['CNAME'] ?? '')) ?></td>
                        <td><?= e((string) ($row['City'] ?? '')) ?></td>
                        <td><?= e((string) ($row['ponumber'] ?? '')) ?></td>
                        <td><?= e(format_date((string) ($row['invdate'] ?? ''))) ?></td>
                        <td class="amount"><?= e(format_inr($row['invtotalamount'] ?? 0)) ?></td>
                        <td>
                            <?php if ($isPaid): ?>
                                <span class="badge badge-active">Paid</span>
                            <?php else: ?>
                                <span class="badge badge-pending"><?= e((string) ($row['invprocess'] ?? 'Pending')) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="action-links">
                            <a href="<?= url('receivepayment.php?updateid=' . urlencode((string) ($row['invoiceno'] ?? ''))) ?>"
                               title="Payment"><i class="bi bi-cash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ====== OPERATORS (operato) ====== -->
    <?php if (!empty($results['operators'])): ?>
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-building me-2"></i>Operators</span>
            <span class="badge bg-primary"><?= count($results['operators']) ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>CKT ID</th>
                            <th>Customer</th>
                            <th>City</th>
                            <th>Operator</th>
                            <th>Account ID</th>
                            <th>Contact</th>
                            <th>Next Payment</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($results['operators'] as $row): ?>
                    <tr>
                        <td><?= e(strtoupper((string) ($row['cktid'] ?? ''))) ?></td>
                        <td><?= e((string) ($row['CNAME'] ?? '')) ?></td>
                        <td><?= e((string) ($row['City'] ?? '')) ?></td>
                        <td><strong><?= e((string) ($row['operatorname'] ?? '')) ?></strong></td>
                        <td><?= e((string) ($row['ploginid'] ?? '')) ?></td>
                        <td><?= e((string) ($row['contact'] ?? '')) ?></td>
                        <td><?= e(format_date((string) ($row['npdate'] ?? ''))) ?></td>
                        <td>
                            <?php
                            $status = strtolower((string) ($row['paymentstatus'] ?? ''));
                            if ($status === 'closed'):
                            ?>
                                <span class="badge badge-closed">Closed</span>
                            <?php else: ?>
                                <span class="badge badge-active">Active</span>
                            <?php endif; ?>
                        </td>
                        <td class="action-links">
                            <a href="<?= url('updateoperator.php?updateid=' . urlencode((string) ($row['cktid'] ?? ''))) ?>"
                               title="Edit"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($totalResults === 0): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-search" style="font-size:3rem;color:var(--iahma-muted)"></i>
            <h5 class="mt-3 text-muted">No results found</h5>
            <p class="text-muted mb-0">
                No records matched <strong>&ldquo;<?= e($q) ?>&rdquo;</strong>.
                Try a different CKT ID, customer name, city, company, PO number, invoice number, or operator name.
            </p>
        </div>
    </div>
    <?php endif; ?>

    <?php elseif (!$searched): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-search" style="font-size:3rem;color:var(--iahma-muted)"></i>
            <h5 class="mt-3 text-muted">Enter a search term above</h5>
            <p class="text-muted mb-0">
                Search across circuits, purchase orders, invoices, and operators.
            </p>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php
include('includes/footer.php');
include('includes/scripts.php');
?>
