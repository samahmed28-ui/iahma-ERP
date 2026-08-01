<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['2']);

if (!is_post()) {
    redirect('paymentstatus.php');
}

require_csrf();

$cktid     = trim($_POST['cktid']     ?? '');
$invoiceno = trim($_POST['invoiceno'] ?? '');
$vwgst     = trim($_POST['vwgst']     ?? '');
$invgst    = trim($_POST['invgst']    ?? '');
$tvreceive = trim($_POST['tvreceive'] ?? '');
$tds       = trim($_POST['tds']       ?? '');
$balance   = trim($_POST['balance']   ?? '');
$rdate     = trim($_POST['rdate']     ?? '');
$ponumber  = trim($_POST['ponumber']  ?? '');

if ($cktid === '' || $invoiceno === '') {
    flash_set('danger', 'CKT ID and Invoice Number are required.');
    redirect('paymentstatus.php');
}

$pdo = db();

try {
    $pdo->beginTransaction();

    $pdo->prepare(
        'INSERT INTO paymentreceive
            (cktid, invoiceno, payment_receive, gst_receive, total_receive,
             tdsdeduction, balanceamount, receivingdate, pono)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    )->execute([$cktid, $invoiceno, $vwgst, $invgst, $tvreceive, $tds, $balance, $rdate, $ponumber]);

    $pdo->prepare("UPDATE invoicerecord1 SET receive_id = ? WHERE invoiceno = ?")
        ->execute([$vwgst, $invoiceno]);

    $pdo->commit();

    audit_log('receive_payment', 'paymentreceive', $invoiceno, ['cktid' => $cktid, 'total_receive' => $tvreceive]);
    flash_set('success', 'Payment received successfully.');
    redirect('paymentstatus.php');

} catch (\Throwable $e) {
    $pdo->rollBack();
    app_log('receivepaymentcode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to record payment. Please try again.');
    redirect('paymentstatus.php');
}
