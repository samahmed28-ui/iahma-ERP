<?php
$lco = $lco ?? [];
$address = $address ?? [];
$business = $business ?? [];
$network = $network ?? [];
$contacts = $contacts ?? [];
$serviceAreas = $serviceAreas ?? [];
$services = $services ?? [];
$canSensitive = !empty($canSensitive);
$appName = setting('app_name', 'LCO Management System');
?>
<div class="mb-3 border-bottom pb-2">
    <div class="text-muted small"><?= e($appName) ?></div>
    <h1 class="mb-0"><?= e($lco['company_name'] ?? '') ?></h1>
    <div><?= e($lco['lco_code'] ?? '') ?> · <?= e($lco['status_name'] ?? '') ?> · <?= e(ucfirst((string) ($lco['verification_status'] ?? ''))) ?></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6">
        <h2 class="h6 text-uppercase text-muted">Basic</h2>
        <table class="table table-sm table-borderless mb-0">
            <tr><th style="width:40%">Owner</th><td><?= e($lco['owner_name'] ?? '') ?></td></tr>
            <tr><th>Mobile</th><td><?= e($lco['primary_mobile'] ?? '') ?></td></tr>
            <tr><th>WhatsApp</th><td><?= e($lco['whatsapp_number'] ?? '') ?></td></tr>
            <tr><th>Email</th><td><?= e($lco['email'] ?? '') ?></td></tr>
            <tr><th>Operator type</th><td><?= e(str_replace('_', ' ', (string) ($lco['operator_type'] ?? ''))) ?></td></tr>
            <tr><th>MSO</th><td><?= e($lco['mso_name'] ?? $lco['mso_name_other'] ?? '') ?></td></tr>
            <tr><th>ISP</th><td><?= e($lco['isp_name'] ?? $lco['isp_name_other'] ?? '') ?></td></tr>
        </table>
    </div>
    <div class="col-6">
        <h2 class="h6 text-uppercase text-muted">Address</h2>
        <?php if ($address): ?>
        <div><?= e($address['address_line1'] ?? '') ?></div>
        <?php if (!empty($address['address_line2'])): ?><div><?= e($address['address_line2']) ?></div><?php endif; ?>
        <div><?= e(implode(', ', array_filter([
            $address['city_name'] ?? $address['city_other'] ?? '',
            $address['district_name'] ?? $address['district_other'] ?? '',
            $address['state_name'] ?? $address['state_other'] ?? '',
            $address['pincode'] ?? '',
        ]))) ?></div>
        <?php else: ?>
        <div class="text-muted">—</div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6">
        <h2 class="h6 text-uppercase text-muted">Registration</h2>
        <?php if ($business): ?>
        <table class="table table-sm table-borderless mb-0">
            <tr><th style="width:45%">GSTIN</th><td><?= e($business['gstin'] ?? '') ?></td></tr>
            <tr><th>PAN</th><td><?= e($canSensitive ? ($business['pan'] ?? '') : mask_sensitive($business['pan'] ?? '')) ?></td></tr>
            <tr><th>Registration no.</th><td><?= e($business['lco_registration_number'] ?? '') ?></td></tr>
            <tr><th>Reg. expiry</th><td><?= e(format_date($business['registration_expiry'] ?? null)) ?></td></tr>
            <tr><th>Licence no.</th><td><?= e($business['licence_number'] ?? '') ?></td></tr>
            <tr><th>Licence expiry</th><td><?= e(format_date($business['licence_expiry_date'] ?? null)) ?></td></tr>
        </table>
        <?php else: ?><div class="text-muted">—</div><?php endif; ?>
    </div>
    <div class="col-6">
        <h2 class="h6 text-uppercase text-muted">Network</h2>
        <?php if ($network): ?>
        <table class="table table-sm table-borderless mb-0">
            <tr><th style="width:45%">Headend</th><td><?= e($network['headend_name'] ?? '') ?></td></tr>
            <tr><th>Network type</th><td><?= e(str_replace('_', ' ', (string) ($network['network_type'] ?? ''))) ?></td></tr>
            <tr><th>Total subscribers</th><td><?= e((string) ($network['est_total_subscribers'] ?? '0')) ?></td></tr>
            <tr><th>Active / Inactive</th><td><?= e((string) ($network['active_connections'] ?? '0')) ?> / <?= e((string) ($network['inactive_connections'] ?? '0')) ?></td></tr>
        </table>
        <?php else: ?><div class="text-muted">—</div><?php endif; ?>
    </div>
</div>

<?php if ($services): ?>
<h2 class="h6 text-uppercase text-muted">Services</h2>
<p><?= e(implode(', ', array_column($services, 'name'))) ?></p>
<?php endif; ?>

<?php if ($serviceAreas): ?>
<h2 class="h6 text-uppercase text-muted">Service areas</h2>
<ul class="mb-3">
    <?php foreach ($serviceAreas as $sa): ?>
    <li><?= e($sa['area_name'] ?? '') ?><?= !empty($sa['is_primary']) ? ' (primary)' : '' ?></li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>

<?php if ($contacts): ?>
<h2 class="h6 text-uppercase text-muted">Contacts</h2>
<table class="table table-sm table-bordered">
    <thead><tr><th>Name</th><th>Type</th><th>Mobile</th><th>Email</th></tr></thead>
    <tbody>
    <?php foreach ($contacts as $c): ?>
        <tr>
            <td><?= e($c['name'] ?? '') ?></td>
            <td><?= e($c['contact_type'] ?? '') ?></td>
            <td><?= e($c['primary_mobile'] ?? '') ?></td>
            <td><?= e($c['email'] ?? '') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<div class="mt-4 small text-muted">Printed on <?= e(format_datetime(now())) ?></div>
