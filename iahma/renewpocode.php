<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['2']);

if (!is_post()) {
    redirect('renewalstatus.php');
}

require_csrf();

$oldpo       = trim($_POST['oldpo']       ?? '');
$oldidate    = trim($_POST['olddate']     ?? '');
$newidate    = trim($_POST['newdate']     ?? '');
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
    redirect('renewalstatus.php');
}

$pdo = db();

try {
    $pdo->beginTransaction();

    $pdo->prepare(
        'INSERT INTO porecord1
            (cktid, po_id, pono, podate, validityinmonth, mrcvalue, otcvalue, gst,
             gstvalue, company, po_receive_date, invoiceno, poimage)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, \'\', \'\')'
    )->execute([$cktid, $po_id, $ponumber, $podate, $povalidity, $mrcvalue, $otcvalue, $gst, $total, $company, $receivedate]);

    $pdo->prepare(
        'INSERT INTO porenew (cktid, po_id, idate_old, idate_new, pono_old, pono_new)
         VALUES (?, ?, ?, ?, ?, ?)'
    )->execute([$cktid, $po_id, $oldidate, $newidate, $oldpo, $ponumber]);

    $pdo->prepare("UPDATE bbtracker2 SET IDate = ?, POStatus = ? WHERE cktid = ?")
        ->execute([$newidate, $ponumber, $cktid]);

    $pdo->commit();

    audit_log('renew_po', 'porecord1', $po_id, ['cktid' => $cktid, 'pono_new' => $ponumber, 'pono_old' => $oldpo]);
    flash_set('success', 'PO renewed successfully.');
    redirect('renewalstatus.php');

} catch (\Throwable $e) {
    $pdo->rollBack();
    app_log('renewpocode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to renew PO. Please try again.');
    redirect('renewalstatus.php');
}
