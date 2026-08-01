<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['1', '2']);

if (!is_post()) {
    redirect('operatorstatus.php');
}

require_csrf();

$operatorname     = trim($_POST['operator']   ?? '');
$cktid            = trim($_POST['cktid']      ?? '');
$contact          = trim($_POST['contact']    ?? '');
$mrc              = trim($_POST['mrc']        ?? '');
$otc              = trim($_POST['otc']        ?? '');
$sdeposite        = trim($_POST['deposite']   ?? '');
$ploginid         = trim($_POST['a_id']       ?? '');
$lpassword        = trim($_POST['password']   ?? '');  // operational credential — stored as-is, no hashing
$excilationmatrix = trim($_POST['excilation'] ?? '');

if ($cktid === '') {
    flash_set('danger', 'CKT ID is required.');
    redirect('operatorstatus.php');
}

try {
    db()->prepare(
        'UPDATE operato
         SET operatorname = ?, contact = ?, mrc = ?, otc = ?, sdeposite = ?,
             ploginid = ?, lpassword = ?, excilationmatrix = ?
         WHERE cktid = ?'
    )->execute([$operatorname, $contact, $mrc, $otc, $sdeposite, $ploginid, $lpassword, $excilationmatrix, $cktid]);

    audit_log('update_operator', 'operato', $cktid, ['operatorname' => $operatorname]);
    flash_set('success', 'Operator updated successfully.');
    redirect('operatorstatus.php');

} catch (\Throwable $e) {
    app_log('updateoperatorcode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to update operator. Please try again.');
    redirect('operatorstatus.php');
}
