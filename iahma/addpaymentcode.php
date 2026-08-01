<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['2']);

if (!is_post()) {
    redirect('index.php');
}

require_csrf();

$cktid     = trim($_POST['cktid']      ?? '');
$pono      = trim($_POST['pono']       ?? '');
$pdate     = trim($_POST['pdate']      ?? '');
$particular = trim($_POST['particular'] ?? '');
$amount    = trim($_POST['amount']     ?? '');
$mode      = trim($_POST['mode']       ?? '');
$npdate    = trim($_POST['npdate']     ?? '');

if ($cktid === '') {
    flash_set('danger', 'CKT ID is required.');
    redirect('index.php');
}

if (!isset($_FILES['image'])) {
    flash_set('danger', 'Payment image is required.');
    redirect('index.php');
}

$upload = store_upload($_FILES['image'], ['jpg', 'jpeg', 'png', 'pdf'], 'upload-image');
if (!$upload['ok']) {
    flash_set('danger', $upload['error'] ?? 'File upload failed.');
    redirect('index.php');
}

$destfile = $upload['path'];
$pdo = db();

try {
    $pdo->beginTransaction();

    $pdo->prepare("UPDATE operato SET npdate = ? WHERE cktid = ?")
        ->execute([$npdate, $cktid]);

    $pdo->prepare(
        'INSERT INTO payment1 (cktid, pono, paymentdate, particular, amount, mode, image)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    )->execute([$cktid, $pono, $pdate, $particular, $amount, $mode, $destfile]);

    $pdo->commit();

    audit_log('add_payment', 'payment1', $cktid, ['pono' => $pono, 'amount' => $amount]);
    flash_set('success', 'Payment record added successfully.');
    redirect('index.php');

} catch (\Throwable $e) {
    $pdo->rollBack();
    app_log('addpaymentcode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to save payment. Please try again.');
    redirect('index.php');
}
