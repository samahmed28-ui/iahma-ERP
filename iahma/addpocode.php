<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['2']);

if (!is_post()) {
    redirect('postatus.php');
}

require_csrf();

$cktid       = trim($_POST['cktid']       ?? '');
$ponumber    = trim($_POST['ponumber']    ?? '');
$podate      = trim($_POST['podate']      ?? '');
$povalidity  = trim($_POST['povalidity']  ?? '');
$mrcvalue    = trim($_POST['mrcvalue']    ?? '');
$otcvalue    = trim($_POST['otcvalue']    ?? '');
$gst         = trim($_POST['gst']         ?? '');
$total       = trim($_POST['total']       ?? '');
$company     = trim($_POST['company']     ?? '');
$receivedate = trim($_POST['receivedate'] ?? '');
$po_id       = uniqid();

if ($cktid === '' || $ponumber === '') {
    flash_set('danger', 'CKT ID and PO Number are required.');
    redirect('postatus.php');
}

$pdo = db();

// Duplicate PO number check
$chk = $pdo->prepare('SELECT COUNT(*) FROM bbtracker2 WHERE postatus = ?');
$chk->execute([$ponumber]);
if ((int) $chk->fetchColumn() > 0) {
    flash_set('warning', 'PO Number already present.');
    redirect('postatus.php');
}

try {
    $pdo->beginTransaction();

    $pdo->prepare(
        'INSERT INTO porecord1
            (cktid, po_id, pono, podate, validityinmonth, mrcvalue, otcvalue, gst,
             gstvalue, company, po_receive_date, invoiceno, poimage)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, \'\', \'\')'
    )->execute([$cktid, $po_id, $ponumber, $podate, $povalidity, $mrcvalue, $otcvalue, $gst, $total, $company, $receivedate]);

    $pdo->prepare('UPDATE bbtracker2 SET POStatus = ? WHERE cktid = ?')
        ->execute([$ponumber, $cktid]);

    $pdo->commit();

    audit_log('add_po', 'porecord1', $po_id, ['cktid' => $cktid, 'pono' => $ponumber]);
    flash_set('success', 'PO record added successfully.');
    redirect('postatus.php');

} catch (\Throwable $e) {
    $pdo->rollBack();
    app_log('addpocode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to add PO. Please try again.');
    redirect('postatus.php');
}
