<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['1', '2']);

if (!is_post()) {
    redirect('linkstatus.php');
}

require_csrf();

$date        = trim($_POST['date']      ?? '');
$cktid       = trim($_POST['cktid']     ?? '');
$old_address = trim($_POST['address']   ?? '');
$new_address = trim($_POST['naddress']  ?? '');
$city        = trim($_POST['city']      ?? '');
$pincode     = trim($_POST['pincode']   ?? '');
$postatus    = trim($_POST['postatus']  ?? '');
$checklist   = trim($_POST['checklist'] ?? '');

if ($cktid === '' || $date === '') {
    flash_set('danger', 'CKT ID and Date are required.');
    redirect('linkstatus.php');
}

$pdo = db();

// Duplicate shifting record check
$chk = $pdo->prepare('SELECT COUNT(*) FROM shifting WHERE cktid = ?');
$chk->execute([$cktid]);
if ((int) $chk->fetchColumn() > 0) {
    flash_set('warning', 'Shifting record for this CKT ID already present.');
    redirect('linkstatus.php');
}

try {
    $pdo->prepare(
        'INSERT INTO shifting (date, cktid, old_address, new_address, city, pincode, postatus, checklist)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    )->execute([$date, $cktid, $old_address, $new_address, $city, $pincode, $postatus, $checklist]);

    audit_log('add_shifting', 'shifting', $cktid, ['city' => $city, 'new_address' => $new_address]);
    flash_set('success', 'Shifting record added successfully.');
    redirect('linkstatus.php');

} catch (\Throwable $e) {
    app_log('shiftingcode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to add shifting record. Please try again.');
    redirect('linkstatus.php');
}
