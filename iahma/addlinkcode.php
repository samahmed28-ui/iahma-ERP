<?php
declare(strict_types=1);

include('authentication.php');
auth_require_role(['1', '2']);

if (!is_post()) {
    redirect('addlink.php');
}

require_csrf();

$idate       = trim($_POST['idate']       ?? '');
$cktid       = trim($_POST['cktid']       ?? '');
$cname       = trim($_POST['cname']       ?? '');
$caddress    = trim($_POST['caddress']    ?? '');
$city        = trim($_POST['city']        ?? '');
$pincode     = trim($_POST['pincode']     ?? '');
$lcname      = trim($_POST['lcname']      ?? '');
$plan        = trim($_POST['plan']        ?? '');
$postatus    = trim($_POST['postatus']    ?? '');
$lccontact   = trim($_POST['lccontact']   ?? '');
$checklist   = trim($_POST['checklist']   ?? '');
$company     = trim($_POST['company']     ?? '');

if ($cktid === '' || $idate === '') {
    flash_set('danger', 'CKT ID and Installation Date are required.');
    redirect('addlink.php');
}

$pdo = db();

// Duplicate CKTID check
$chk = $pdo->prepare('SELECT COUNT(*) FROM bbtracker2 WHERE cktid = ?');
$chk->execute([$cktid]);
if ((int) $chk->fetchColumn() > 0) {
    flash_set('warning', 'CKT ID already present.');
    redirect('addlink.php');
}

try {
    $pdo->beginTransaction();

    $pdo->prepare(
        'INSERT INTO bbtracker2
            (idate, cktid, cname, caddress, city, pincode, lccontact, plan, postatus, lcname, checklist, company)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, \'\', ?, ?, ?)'
    )->execute([$idate, $cktid, $cname, $caddress, $city, $pincode, $lccontact, $plan, $lcname, $checklist, $company]);

    $pdo->prepare(
        'INSERT INTO operato
            (cktid, operatorname, contact, sdeposite, city, mrc, otc, plan, psdate, pedate,
             ploginid, lpassword, excilationmatrix, paymentstatus, npdate)
         VALUES (?, \'\', \'\', ?, ?, \'\', \'\', ?, ?, \'\', \'\', \'\', \'\', \'\', ?)'
    )->execute([$cktid, $pincode, $city, $plan, $idate, $idate]);

    $pdo->prepare(
        'INSERT INTO fullrecord
            (cktid, pono, podate, validity, address, value, gst, gstvalue, company, cname,
             city, pincode, plan, invoiceno, invoicedate, invoicevalidity, paymentstatus,
             receivingdate, idate)
         VALUES (?, ?, \'\', \'\', ?, \'\', \'\', \'\', \'\', ?, ?, ?, ?, \'\', \'\', \'\', \'\', \'\', ?)'
    )->execute([$cktid, $postatus, $caddress, $cname, $city, $pincode, $plan, $idate]);

    $pdo->commit();

    audit_log('add_link', 'bbtracker2', $cktid, ['cname' => $cname, 'company' => $company]);
    flash_set('success', 'Link record added successfully.');
    redirect('addlink.php');

} catch (\Throwable $e) {
    $pdo->rollBack();
    app_log('addlinkcode error: ' . $e->getMessage());
    flash_set('danger', 'Failed to add record. Please try again.');
    redirect('addlink.php');
}
