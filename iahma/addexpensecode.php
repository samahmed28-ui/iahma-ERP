<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['2']);

if (!is_post()) {
    redirect('addexpensestatus.php');
}

require_csrf();

$cktid      = trim($_POST['cktid']       ?? '');
$pdate      = trim($_POST['pdate']       ?? '');
$pono       = trim($_POST['pono']        ?? '');
$particular = trim($_POST['particular']  ?? '');
$amount     = trim($_POST['amount']      ?? '');
$mode       = trim($_POST['mode']        ?? '');

if ($cktid === '') {
    flash_set('danger', 'CKT ID is required.');
    redirect('addexpensestatus.php');
}

if (!isset($_FILES['image'])) {
    flash_set('danger', 'Expense image is required.');
    redirect('addexpensestatus.php');
}

$upload = store_upload($_FILES['image'], ['jpg', 'jpeg', 'png', 'pdf'], 'upload-image');
if (!$upload['ok']) {
    flash_set('danger', $upload['error'] ?? 'File upload failed.');
    redirect('addexpensestatus.php');
}

$destfile = $upload['path'];
$pdo = db();

try {
    $pdo->prepare(
        'INSERT INTO payment1 (cktid, pono, paymentdate, particular, amount, mode, image)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    )->execute([$cktid, $pono, $pdate, $particular, $amount, $mode, $destfile]);

    audit_log('add_expense', 'payment1', $cktid, ['pono' => $pono, 'amount' => $amount]);
    flash_set('success', 'Expense record added successfully.');
    redirect('addexpensestatus.php');

} catch (\Throwable $e) {
    app_log('addexpensecode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to save expense. Please try again.');
    redirect('addexpensestatus.php');
}
