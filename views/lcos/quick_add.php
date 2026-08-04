<?php
$old = $old ?? [];
$duplicates = $duplicates ?? [];
$val = static function (string $key, mixed $fallback = '') use ($old): mixed {
    return array_key_exists($key, $old) ? $old[$key] : $fallback;
};
$selectedServices = !empty($old['service_ids']) && is_array($old['service_ids']) ? $old['service_ids'] : [];
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0">Quick Add — First Call</h1>
        <p class="text-muted mb-0">Sirf general information: contact, PIN code, service area. Baaki details baad mein complete karein.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('lcos/full-create')) ?>" class="btn btn-outline-secondary btn-sm">Open full form</a>
        <a href="<?= e(base_url('lcos')) ?>" class="btn btn-outline-secondary btn-sm">Back to list</a>
    </div>
</div>

<div class="alert alert-info">
    <strong>2-part process:</strong>
    <ol class="mb-0 ps-3">
        <li><strong>Part 1 (yeh form):</strong> First call par naam, mobile, PIN, service area save karein — status <em>Lead</em>.</li>
        <li><strong>Part 2:</strong> Jab business/service confirm ho, profile se <em>Complete details</em> karke registration, network, documents add karein.</li>
    </ol>
</div>

<?php if ($duplicates): ?>
<div class="alert alert-warning">
    <strong>Possible duplicates found.</strong> Neeche matching records check karein. Continue ke liye confirm tick karein.
    <div class="table-responsive mt-2">
        <table class="table table-sm table-bordered bg-white mb-0">
            <thead><tr><th>Code</th><th>Company</th><th>Owner</th><th>Mobile</th><th>Email</th></tr></thead>
            <tbody>
            <?php foreach ($duplicates as $dup): ?>
                <tr>
                    <td><a href="<?= e(base_url('lcos/view/' . $dup['id'])) ?>" target="_blank"><?= e($dup['lco_code'] ?? '') ?></a></td>
                    <td><?= e($dup['company_name'] ?? '') ?></td>
                    <td><?= e($dup['owner_name'] ?? '') ?></td>
                    <td><?= e($dup['primary_mobile'] ?? '') ?></td>
                    <td><?= e($dup['email'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<form method="post" action="<?= e(base_url('lcos/quick-store')) ?>" class="js-once panel">
    <?= csrf_field() ?>
    <div class="panel-header">Basic first-call information</div>
    <div class="panel-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label required">LCO / company / trade name</label>
                <input type="text" name="company_name" class="form-control" required value="<?= e((string) $val('company_name')) ?>" placeholder="e.g. Shree Cable Network">
            </div>
            <div class="col-md-6">
                <label class="form-label required">Contact person name</label>
                <input type="text" name="contact_name" class="form-control" required value="<?= e((string) $val('contact_name', $val('owner_name'))) ?>" placeholder="Owner / manager name">
            </div>
            <div class="col-md-4">
                <label class="form-label">Designation</label>
                <input type="text" name="contact_designation" class="form-control" value="<?= e((string) $val('contact_designation', 'Owner')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label required">Mobile</label>
                <input type="text" name="primary_mobile" class="form-control" required maxlength="10" pattern="[6-9][0-9]{9}" value="<?= e((string) $val('primary_mobile')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">WhatsApp</label>
                <input type="text" name="whatsapp_number" class="form-control" maxlength="10" pattern="[6-9][0-9]{9}" value="<?= e((string) $val('whatsapp_number')) ?>" placeholder="Same as mobile if blank">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email (optional)</label>
                <input type="email" name="email" class="form-control" value="<?= e((string) $val('email')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label required">PIN code</label>
                <input type="text" name="pincode" class="form-control" required maxlength="6" pattern="[1-9][0-9]{5}" value="<?= e((string) $val('pincode')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Locality / colony (optional)</label>
                <input type="text" name="locality" class="form-control" value="<?= e((string) $val('locality')) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Existing service area</label>
                <select name="service_area_id" class="form-select">
                    <option value="">Select service area</option>
                    <?php foreach ($serviceAreas as $sa): ?>
                    <option value="<?= e((string) $sa['id']) ?>" <?= (string) $val('service_area_id') === (string) $sa['id'] ? 'selected' : '' ?>>
                        <?= e($sa['area_name']) ?><?= !empty($sa['pincode']) ? ' · ' . e($sa['pincode']) : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Or add new service area name</label>
                <input type="text" name="new_area_name" class="form-control" value="<?= e((string) $val('new_area_name')) ?>" placeholder="e.g. Indira Nagar Ward 5">
                <div class="form-text">Agar list mein area nahi hai to yahan naya naam likhein.</div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Approx. subscribers in area (optional)</label>
                <input type="number" min="0" name="approx_subscribers" class="form-control" value="<?= e((string) $val('approx_subscribers', '0')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Operator type (optional)</label>
                <select name="operator_type" class="form-select">
                    <?php
                    $ops = [
                        'independent_lco' => 'Independent LCO',
                        'mso_affiliated' => 'MSO affiliated',
                        'cable_tv' => 'Cable TV',
                        'isp' => 'Internet',
                        'cable_and_internet' => 'Cable + Internet',
                        'franchise' => 'Franchise',
                        'other' => 'Other',
                    ];
                    $cur = (string) $val('operator_type', 'independent_lco');
                    foreach ($ops as $k => $label):
                    ?>
                    <option value="<?= e($k) ?>" <?= $cur === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-select">
                    <?php foreach (['low','normal','high','urgent'] as $p): ?>
                    <option value="<?= e($p) ?>" <?= (string) $val('priority', 'normal') === $p ? 'selected' : '' ?>><?= e(ucfirst($p)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Interested services (optional)</label>
                <div class="row g-2">
                    <?php foreach ($services as $svc): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="service_ids[]" value="<?= e((string) $svc['id']) ?>" id="qs<?= e((string) $svc['id']) ?>"
                                <?= in_array((string) $svc['id'], array_map('strval', $selectedServices), true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="qs<?= e((string) $svc['id']) ?>"><?= e($svc['name']) ?></label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label">Call notes (optional)</label>
                <textarea name="remarks" class="form-control" rows="3" placeholder="First call summary, interest in internet/cable, follow-up hint..."><?= e((string) $val('remarks')) ?></textarea>
            </div>

            <?php if ($duplicates): ?>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="confirm_duplicate" value="1" id="confirm_dup" required>
                    <label class="form-check-label" for="confirm_dup">Maine duplicates check kar liye hain — phir bhi save karein</label>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="panel-header border-top d-flex justify-content-between">
        <span class="text-muted small">GST/PAN/bank/licence ab nahi maange jaayenge.</span>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i>Save basic LCO</button>
    </div>
</form>
