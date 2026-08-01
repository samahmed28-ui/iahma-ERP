<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['2']);

if (!is_post()) {
    redirect('invoicestatus.php');
}

require_csrf();

$cktid            = trim($_POST['cktid']            ?? '');
$invoiceno        = trim($_POST['invoiceno']         ?? '');
$invmonth         = trim($_POST['invmonth']          ?? '');
$invdate          = trim($_POST['invdate']           ?? '');
$invservicecharge = trim($_POST['invservicecharge']  ?? '');
$otc              = trim($_POST['otc']               ?? '');
$invgst           = trim($_POST['invgst']            ?? '');
$invtotalamount   = trim($_POST['invtotalamount']    ?? '');
$invoiceperiod    = trim($_POST['invoiceperiod']     ?? '');
$ponumber         = trim($_POST['pono']              ?? '');
$company          = trim($_POST['invvalid']          ?? '');
$invsubmit        = trim($_POST['invsubmit']         ?? '');
$inv_id           = uniqid();

if ($cktid === '' || $invoiceno === '') {
    flash_set('danger', 'CKT ID and Invoice Number are required.');
    redirect('invoicestatus.php');
}

$pdo = db();

// Duplicate invoice number check
$chk = $pdo->prepare('SELECT COUNT(*) FROM invoicerecord1 WHERE invoiceno = ?');
$chk->execute([$invoiceno]);
if ((int) $chk->fetchColumn() > 0) {
    flash_set('warning', 'Invoice Number already present.');
    redirect('invoicestatus.php');
}

try {
    $pdo->beginTransaction();

    $pdo->prepare(
        'INSERT INTO invoicerecord1
            (inv_id, cktid, invoiceno, invmonth, invdate, invservicecharge, invotc,
             invgst, invtotalamount, invoiceperiod, ponumber, invvalid, invsubmit)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    )->execute([$inv_id, $cktid, $invoiceno, $invmonth, $invdate, $invservicecharge, $otc,
                $invgst, $invtotalamount, $invoiceperiod, $ponumber, $company, $invsubmit]);

    $pdo->prepare("UPDATE porecord1 SET invoiceno = ?, inv_id = ? WHERE pono = ?")
        ->execute([$invoiceno, $inv_id, $ponumber]);

    $pdo->commit();

    audit_log('add_invoice', 'invoicerecord1', $inv_id, ['cktid' => $cktid, 'invoiceno' => $invoiceno]);
    flash_set('success', 'Invoice added successfully.');
    redirect('invoicestatus.php');

} catch (\Throwable $e) {
    $pdo->rollBack();
    app_log('addinvoicecode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to add invoice. Please try again.');
    redirect('invoicestatus.php');
}
