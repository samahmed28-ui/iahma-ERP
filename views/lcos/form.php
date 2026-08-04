<?php
$isEdit = ($mode ?? 'create') === 'edit';
$old = $old ?? [];
$lco = $lco ?? [];
$address = $address ?? [];
$business = $business ?? [];
$network = $network ?? [];
$contacts = $contacts ?? [];
$serviceAreasLinked = $serviceAreasLinked ?? [];
$servicesLinked = $servicesLinked ?? [];
$duplicates = $duplicates ?? [];

$val = static function (string $key, mixed $fallback = '') use ($old, $lco, $address, $business, $network): mixed {
    if (array_key_exists($key, $old)) {
        return $old[$key];
    }
    if (is_array($lco) && array_key_exists($key, $lco) && $lco[$key] !== null) {
        return $lco[$key];
    }
    if (is_array($address) && array_key_exists($key, $address) && $address[$key] !== null) {
        return $address[$key];
    }
    if (is_array($business) && array_key_exists($key, $business) && $business[$key] !== null) {
        return $business[$key];
    }
    if (is_array($network) && array_key_exists($key, $network) && $network[$key] !== null) {
        return $network[$key];
    }
    return $fallback;
};

$action = $isEdit
    ? base_url('lcos/update/' . (int) ($lco['id'] ?? 0))
    : base_url('lcos/store');
$isBasicProfile = $isEdit && (($lco['profile_stage'] ?? '') === 'basic');

$operatorTypes = [
    'independent_lco' => 'Independent LCO',
    'mso_affiliated' => 'MSO affiliated',
    'cable_tv' => 'Cable TV',
    'isp' => 'ISP',
    'cable_and_internet' => 'Cable and Internet',
    'franchise' => 'Franchise',
    'other' => 'Other',
];
$networkTypes = [
    'coaxial' => 'Coaxial',
    'optical_fibre' => 'Optical fibre',
    'hybrid_fibre_coaxial' => 'Hybrid fibre coaxial',
    'wireless' => 'Wireless',
    'mixed' => 'Mixed',
];
$contactTypes = [
    'owner' => 'Owner',
    'manager' => 'Manager',
    'technical' => 'Technical',
    'accounts' => 'Accounts',
    'billing' => 'Billing',
    'field_support' => 'Field support',
    'emergency' => 'Emergency',
    'other' => 'Other',
];

if (!empty($old['contacts']) && is_array($old['contacts'])) {
    $contactRows = $old['contacts'];
} elseif ($contacts) {
    $contactRows = $contacts;
} else {
    $contactRows = [['name' => '', 'primary_mobile' => '', 'contact_type' => 'owner', 'is_primary' => 1]];
}

if (!empty($old['service_areas']) && is_array($old['service_areas'])) {
    $areaRows = $old['service_areas'];
} elseif ($serviceAreasLinked) {
    $areaRows = $serviceAreasLinked;
} else {
    $areaRows = [['service_area_id' => '', 'is_primary' => 1, 'approx_subscribers' => '']];
}

$selectedServices = !empty($old['service_ids']) && is_array($old['service_ids'])
    ? $old['service_ids']
    : $servicesLinked;

$stateId = (string) $val('state_id', '');
$districtId = (string) $val('district_id', '');
$cityId = (string) $val('city_id', '');
$districtLabel = (string) ($address['district_name'] ?? $old['district_other'] ?? 'Selected district');
$cityLabel = (string) ($address['city_name'] ?? $old['city_other'] ?? 'Selected city');
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0"><?= e($title ?? ($isEdit ? 'Edit LCO' : 'Add Full LCO Details')) ?></h1>
        <p class="text-muted mb-0">
            <?php if ($isBasicProfile): ?>
                <?= e((string) ($lco['lco_code'] ?? '')) ?> — Part 2: business / registration / network details complete karein
            <?php elseif ($isEdit): ?>
                <?= e((string) ($lco['lco_code'] ?? '')) ?>
            <?php else: ?>
                Full detailed LCO form. First call ke liye <a href="<?= e(base_url('lcos/quick-add')) ?>">Quick Add</a> use karein.
            <?php endif; ?>
        </p>
    </div>
    <a href="<?= e(base_url('lcos')) ?>" class="btn btn-outline-secondary">Back to list</a>
</div>

<?php if ($isBasicProfile): ?>
<div class="alert alert-info">
    Yeh record pehle first-call (basic) stage mein save hua tha. Is form ko save karne par yeh <strong>Detailed</strong> stage mein chala jayega.
</div>
<?php endif; ?>

<?php if ($duplicates): ?>
<div class="alert alert-warning">
    <strong>Possible duplicates found.</strong> Review the matching records below. Tick “Confirm duplicate” to save anyway.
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

<form method="post" action="<?= e($action) ?>" class="js-once" id="lcoForm">
    <?= csrf_field() ?>

    <ul class="nav nav-tabs mb-3" role="tablist">
        <?php
        $tabs = [
            'basic' => 'Basic',
            'address' => 'Address',
            'business' => 'Business',
            'areas' => 'Service Areas',
            'services' => 'Services',
            'network' => 'Network',
            'contacts' => 'Contacts',
            'status' => 'Status/Notes',
            'review' => 'Review',
        ];
        $i = 0;
        foreach ($tabs as $id => $label):
        ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?= $i === 0 ? 'active' : '' ?>" id="tab-<?= e($id) ?>" data-bs-toggle="tab" data-bs-target="#pane-<?= e($id) ?>" type="button" role="tab"><?= e($label) ?></button>
        </li>
        <?php $i++; endforeach; ?>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="pane-basic" role="tabpanel">
            <div class="panel"><div class="panel-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Company / LCO name</label>
                        <input type="text" name="company_name" class="form-control" required value="<?= e((string) $val('company_name')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Legal name</label>
                        <input type="text" name="legal_name" class="form-control" value="<?= e((string) $val('legal_name')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label required">Owner name</label>
                        <input type="text" name="owner_name" class="form-control" required value="<?= e((string) $val('owner_name')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Primary contact name</label>
                        <input type="text" name="primary_contact_name" class="form-control" value="<?= e((string) $val('primary_contact_name')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact designation</label>
                        <input type="text" name="contact_designation" class="form-control" value="<?= e((string) $val('contact_designation')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label required">Primary mobile</label>
                        <input type="text" name="primary_mobile" class="form-control" required maxlength="15" value="<?= e((string) $val('primary_mobile')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Alternate mobile</label>
                        <input type="text" name="alternate_mobile" class="form-control" maxlength="15" value="<?= e((string) $val('alternate_mobile')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">WhatsApp number</label>
                        <input type="text" name="whatsapp_number" class="form-control" maxlength="15" value="<?= e((string) $val('whatsapp_number')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Landline</label>
                        <input type="text" name="landline_number" class="form-control" value="<?= e((string) $val('landline_number')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= e((string) $val('email')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Alternate email</label>
                        <input type="email" name="alternate_email" class="form-control" value="<?= e((string) $val('alternate_email')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Website</label>
                        <input type="url" name="website" class="form-control" value="<?= e((string) $val('website')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Preferred communication</label>
                        <select name="preferred_communication" class="form-select">
                            <?php foreach (['mobile','whatsapp','email','landline'] as $pc): ?>
                            <option value="<?= e($pc) ?>" <?= (string) $val('preferred_communication', 'mobile') === $pc ? 'selected' : '' ?>><?= e(ucfirst($pc)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Operator type</label>
                        <select name="operator_type" class="form-select">
                            <?php foreach ($operatorTypes as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= (string) $val('operator_type', 'independent_lco') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Assigned to</label>
                        <select name="assigned_to" class="form-select">
                            <option value="">Select user</option>
                            <?php foreach ($users as $u): ?>
                            <option value="<?= e((string) $u['id']) ?>" <?= (string) $val('assigned_to') === (string) $u['id'] ? 'selected' : '' ?>><?= e($u['full_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">MSO company</label>
                        <select name="mso_id" class="form-select">
                            <option value="">None</option>
                            <?php foreach ($msoCompanies as $m): ?>
                            <option value="<?= e((string) $m['id']) ?>" <?= (string) $val('mso_id') === (string) $m['id'] ? 'selected' : '' ?>><?= e($m['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">MSO other (if not listed)</label>
                        <input type="text" name="mso_name_other" class="form-control" value="<?= e((string) $val('mso_name_other')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ISP company</label>
                        <select name="isp_id" class="form-select">
                            <option value="">None</option>
                            <?php foreach ($ispCompanies as $isp): ?>
                            <option value="<?= e((string) $isp['id']) ?>" <?= (string) $val('isp_id') === (string) $isp['id'] ? 'selected' : '' ?>><?= e($isp['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ISP other (if not listed)</label>
                        <input type="text" name="isp_name_other" class="form-control" value="<?= e((string) $val('isp_name_other')) ?>">
                    </div>
                </div>
            </div></div>
        </div>

        <div class="tab-pane fade" id="pane-address" role="tabpanel">
            <div class="panel"><div class="panel-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label required">Address line 1</label>
                        <input type="text" name="address_line1" class="form-control" required value="<?= e((string) $val('address_line1')) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Address line 2</label>
                        <input type="text" name="address_line2" class="form-control" value="<?= e((string) $val('address_line2')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Landmark</label>
                        <input type="text" name="landmark" class="form-control" value="<?= e((string) $val('landmark')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Locality</label>
                        <input type="text" name="locality" class="form-control" value="<?= e((string) $val('locality')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Village / town</label>
                        <input type="text" name="village_town" class="form-control" value="<?= e((string) $val('village_town')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">State</label>
                        <select name="state_id" id="form_state_id" class="form-select"
                                data-state-select
                                data-district-target="#form_district_id"
                                data-city-target="#form_city_id">
                            <option value="">Select state</option>
                            <?php foreach ($states as $st): ?>
                            <option value="<?= e((string) $st['id']) ?>" <?= $stateId === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">District</label>
                        <select name="district_id" id="form_district_id" class="form-select">
                            <option value="">Select district</option>
                            <?php if ($districtId !== ''): ?>
                            <option value="<?= e($districtId) ?>" selected><?= e($districtLabel) ?></option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <select name="city_id" id="form_city_id" class="form-select">
                            <option value="">Select city</option>
                            <?php if ($cityId !== ''): ?>
                            <option value="<?= e($cityId) ?>" selected><?= e($cityLabel) ?></option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">State other</label>
                        <input type="text" name="state_other" class="form-control" value="<?= e((string) $val('state_other')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">District other</label>
                        <input type="text" name="district_other" class="form-control" value="<?= e((string) $val('district_other')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City other</label>
                        <input type="text" name="city_other" class="form-control" value="<?= e((string) $val('city_other')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Block</label>
                        <input type="text" name="block_name" class="form-control" value="<?= e((string) $val('block_name')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">PIN code</label>
                        <input type="text" name="pincode" class="form-control" maxlength="6" value="<?= e((string) $val('pincode')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-control" value="<?= e((string) $val('country', 'India')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Maps URL</label>
                        <input type="url" name="maps_url" class="form-control" value="<?= e((string) $val('maps_url')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="latitude" class="form-control" value="<?= e((string) $val('latitude')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="longitude" class="form-control" value="<?= e((string) $val('longitude')) ?>">
                    </div>
                </div>
            </div></div>
        </div>

        <div class="tab-pane fade" id="pane-business" role="tabpanel">
            <div class="panel"><div class="panel-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Business type</label>
                        <select name="business_type_id" class="form-select">
                            <option value="">Select</option>
                            <?php foreach ($businessTypes as $bt): ?>
                            <option value="<?= e((string) $bt['id']) ?>" <?= (string) $val('business_type_id') === (string) $bt['id'] ? 'selected' : '' ?>><?= e($bt['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Year started</label>
                        <input type="number" name="year_started" class="form-control" min="1950" max="<?= e(date('Y')) ?>" value="<?= e((string) $val('year_started')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">GST registered</label>
                        <select name="gst_registered" class="form-select">
                            <option value="0" <?= (string) $val('gst_registered', '0') === '0' ? 'selected' : '' ?>>No</option>
                            <option value="1" <?= (string) $val('gst_registered', '0') === '1' ? 'selected' : '' ?>>Yes</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">GSTIN</label>
                        <input type="text" name="gstin" class="form-control" maxlength="15" value="<?= e((string) $val('gstin')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">PAN</label>
                        <input type="text" name="pan" class="form-control" maxlength="10" value="<?= e((string) $val('pan')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">TAN</label>
                        <input type="text" name="tan" class="form-control" value="<?= e((string) $val('tan')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Udyam number</label>
                        <input type="text" name="udyam_number" class="form-control" value="<?= e((string) $val('udyam_number')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">LCO registration number</label>
                        <input type="text" name="lco_registration_number" class="form-control" value="<?= e((string) $val('lco_registration_number')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Postal registration number</label>
                        <input type="text" name="postal_registration_number" class="form-control" value="<?= e((string) $val('postal_registration_number')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Registration authority</label>
                        <input type="text" name="registration_authority" class="form-control" value="<?= e((string) $val('registration_authority')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Registration date</label>
                        <input type="date" name="registration_date" class="form-control" value="<?= e((string) $val('registration_date')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Registration expiry</label>
                        <input type="date" name="registration_expiry" class="form-control" value="<?= e((string) $val('registration_expiry')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Licence number</label>
                        <input type="text" name="licence_number" class="form-control" value="<?= e((string) $val('licence_number')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Licence issue date</label>
                        <input type="date" name="licence_issue_date" class="form-control" value="<?= e((string) $val('licence_issue_date')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Licence expiry date</label>
                        <input type="date" name="licence_expiry_date" class="form-control" value="<?= e((string) $val('licence_expiry_date')) ?>">
                    </div>
                    <?php if ((int) setting('enable_bank_fields', 1)): ?>
                    <div class="col-12"><div class="form-section-title">Banking</div></div>
                    <div class="col-md-4">
                        <label class="form-label">Billing name</label>
                        <input type="text" name="billing_name" class="form-control" value="<?= e((string) $val('billing_name')) ?>">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Billing address</label>
                        <input type="text" name="billing_address" class="form-control" value="<?= e((string) $val('billing_address')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Account name</label>
                        <input type="text" name="bank_account_name" class="form-control" value="<?= e((string) $val('bank_account_name')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bank name</label>
                        <input type="text" name="bank_name" class="form-control" value="<?= e((string) $val('bank_name')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Account number</label>
                        <input type="text" name="bank_account_number" class="form-control" value="<?= e((string) $val('bank_account_number')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">IFSC</label>
                        <input type="text" name="bank_ifsc" class="form-control" value="<?= e((string) $val('bank_ifsc')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Branch</label>
                        <input type="text" name="bank_branch" class="form-control" value="<?= e((string) $val('bank_branch')) ?>">
                    </div>
                    <?php endif; ?>
                </div>
            </div></div>
        </div>

        <div class="tab-pane fade" id="pane-areas" role="tabpanel">
            <div class="panel">
                <div class="panel-header">
                    <span>Service areas</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addAreaRow"><i class="fa-solid fa-plus me-1"></i>Add area</button>
                </div>
                <div class="panel-body" id="areaRows">
                    <?php foreach ($areaRows as $idx => $ar): ?>
                    <div class="row g-2 align-items-end mb-2 area-row">
                        <div class="col-md-5">
                            <label class="form-label">Service area</label>
                            <select name="service_areas[<?= e((string) $idx) ?>][service_area_id]" class="form-select">
                                <option value="">Select area</option>
                                <?php foreach ($serviceAreas as $sa): ?>
                                <option value="<?= e((string) $sa['id']) ?>" <?= (string) ($ar['service_area_id'] ?? '') === (string) $sa['id'] ? 'selected' : '' ?>><?= e($sa['area_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Approx. subscribers</label>
                            <input type="number" min="0" name="service_areas[<?= e((string) $idx) ?>][approx_subscribers]" class="form-control" value="<?= e((string) ($ar['approx_subscribers'] ?? '')) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Start date</label>
                            <input type="date" name="service_areas[<?= e((string) $idx) ?>][service_start_date]" class="form-control" value="<?= e((string) ($ar['service_start_date'] ?? '')) ?>">
                        </div>
                        <div class="col-md-2">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="service_areas[<?= e((string) $idx) ?>][is_primary]" value="1" <?= !empty($ar['is_primary']) ? 'checked' : '' ?>>
                                <label class="form-check-label">Primary</label>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-outline-danger btn-sm remove-area-row"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pane-services" role="tabpanel">
            <div class="panel"><div class="panel-body">
                <div class="row g-2">
                    <?php foreach ($services as $sv): ?>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="service_ids[]" value="<?= e((string) $sv['id']) ?>" id="svc_<?= e((string) $sv['id']) ?>"
                                <?= in_array((string) $sv['id'], array_map('strval', $selectedServices), true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="svc_<?= e((string) $sv['id']) ?>">
                                <?= e($sv['name']) ?><?php if (!empty($sv['category'])): ?> <small class="text-muted">(<?= e($sv['category']) ?>)</small><?php endif; ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (!$services): ?>
                    <div class="text-muted">No services configured. Add them under Masters.</div>
                    <?php endif; ?>
                </div>
            </div></div>
        </div>

        <div class="tab-pane fade" id="pane-network" role="tabpanel">
            <div class="panel"><div class="panel-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Headend name</label>
                        <input type="text" name="headend_name" class="form-control" value="<?= e((string) $val('headend_name')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Network type</label>
                        <select name="network_type" class="form-select">
                            <option value="">Select</option>
                            <?php foreach ($networkTypes as $k => $label): ?>
                            <option value="<?= e($k) ?>" <?= (string) $val('network_type') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Monthly turnover range</label>
                        <input type="text" name="monthly_turnover_range" class="form-control" value="<?= e((string) $val('monthly_turnover_range')) ?>">
                    </div>
                    <?php if ((int) setting('enable_subscriber_fields', 1)): ?>
                    <div class="col-md-3">
                        <label class="form-label">Est. cable subscribers</label>
                        <input type="number" min="0" name="est_cable_subscribers" class="form-control" value="<?= e((string) $val('est_cable_subscribers', 0)) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Est. broadband subscribers</label>
                        <input type="number" min="0" name="est_broadband_subscribers" class="form-control" value="<?= e((string) $val('est_broadband_subscribers', 0)) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Est. total subscribers</label>
                        <input type="number" min="0" name="est_total_subscribers" class="form-control" value="<?= e((string) $val('est_total_subscribers', 0)) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Active connections</label>
                        <input type="number" min="0" name="active_connections" class="form-control" value="<?= e((string) $val('active_connections', 0)) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Inactive connections</label>
                        <input type="number" min="0" name="inactive_connections" class="form-control" value="<?= e((string) $val('inactive_connections', 0)) ?>">
                    </div>
                    <?php endif; ?>
                    <div class="col-md-3">
                        <label class="form-label">Employees</label>
                        <input type="number" min="0" name="employee_count" class="form-control" value="<?= e((string) $val('employee_count', 0)) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Field teams</label>
                        <input type="number" min="0" name="field_teams" class="form-control" value="<?= e((string) $val('field_teams', 0)) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Office opening</label>
                        <input type="time" name="office_opening_time" class="form-control" value="<?= e((string) $val('office_opening_time')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Office closing</label>
                        <input type="time" name="office_closing_time" class="form-control" value="<?= e((string) $val('office_closing_time')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Emergency contact</label>
                        <input type="text" name="emergency_contact" class="form-control" value="<?= e((string) $val('emergency_contact')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Support number</label>
                        <input type="text" name="service_support_number" class="form-control" value="<?= e((string) $val('service_support_number')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Billing cycle</label>
                        <input type="text" name="billing_cycle" class="form-control" value="<?= e((string) $val('billing_cycle')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Collection method</label>
                        <input type="text" name="collection_method" class="form-control" value="<?= e((string) $val('collection_method')) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Network remarks</label>
                        <textarea name="network_remarks" class="form-control" rows="3"><?= e((string) ($old['network_remarks'] ?? $network['remarks'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div></div>
        </div>

        <div class="tab-pane fade" id="pane-contacts" role="tabpanel">
            <div class="panel">
                <div class="panel-header">
                    <span>Additional contacts</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addContactRow"><i class="fa-solid fa-plus me-1"></i>Add contact</button>
                </div>
                <div class="panel-body" id="contactRows">
                    <?php foreach ($contactRows as $idx => $c): ?>
                    <div class="border rounded p-3 mb-2 contact-row">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="contacts[<?= e((string) $idx) ?>][name]" class="form-control" value="<?= e((string) ($c['name'] ?? '')) ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Type</label>
                                <select name="contacts[<?= e((string) $idx) ?>][contact_type]" class="form-select">
                                    <?php foreach ($contactTypes as $k => $label): ?>
                                    <option value="<?= e($k) ?>" <?= (string) ($c['contact_type'] ?? 'other') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Designation</label>
                                <input type="text" name="contacts[<?= e((string) $idx) ?>][designation]" class="form-control" value="<?= e((string) ($c['designation'] ?? '')) ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Mobile</label>
                                <input type="text" name="contacts[<?= e((string) $idx) ?>][primary_mobile]" class="form-control" value="<?= e((string) ($c['primary_mobile'] ?? '')) ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">WhatsApp</label>
                                <input type="text" name="contacts[<?= e((string) $idx) ?>][whatsapp_number]" class="form-control" value="<?= e((string) ($c['whatsapp_number'] ?? '')) ?>">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-contact-row"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="contacts[<?= e((string) $idx) ?>][email]" class="form-control" value="<?= e((string) ($c['email'] ?? '')) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Department</label>
                                <input type="text" name="contacts[<?= e((string) $idx) ?>][department]" class="form-control" value="<?= e((string) ($c['department'] ?? '')) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Alternate mobile</label>
                                <input type="text" name="contacts[<?= e((string) $idx) ?>][alternate_mobile]" class="form-control" value="<?= e((string) ($c['alternate_mobile'] ?? '')) ?>">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="contacts[<?= e((string) $idx) ?>][is_primary]" value="1" <?= !empty($c['is_primary']) ? 'checked' : '' ?>>
                                    <label class="form-check-label">Primary contact</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="pane-status" role="tabpanel">
            <div class="panel"><div class="panel-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status_id" class="form-select">
                            <option value="">Select status</option>
                            <?php foreach ($statuses as $st): ?>
                            <option value="<?= e((string) $st['id']) ?>" <?= (string) $val('status_id') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Verification status</label>
                        <select name="verification_status" class="form-select">
                            <?php foreach (['pending','verified','rejected'] as $vs): ?>
                            <option value="<?= e($vs) ?>" <?= (string) $val('verification_status', 'pending') === $vs ? 'selected' : '' ?>><?= e(ucfirst($vs)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Risk level</label>
                        <select name="risk_level" class="form-select">
                            <?php foreach (['low','medium','high'] as $rl): ?>
                            <option value="<?= e($rl) ?>" <?= (string) $val('risk_level', 'low') === $rl ? 'selected' : '' ?>><?= e(ucfirst($rl)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <?php foreach (['low','normal','high','urgent'] as $pr): ?>
                            <option value="<?= e($pr) ?>" <?= (string) $val('priority', 'normal') === $pr ? 'selected' : '' ?>><?= e(ucfirst($pr)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Status reason</label>
                        <input type="text" name="status_reason" class="form-control" value="<?= e((string) $val('status_reason')) ?>">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="4"><?= e((string) ($old['remarks'] ?? $lco['remarks'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div></div>
        </div>

        <div class="tab-pane fade" id="pane-review" role="tabpanel">
            <div class="panel"><div class="panel-body">
                <p class="mb-3">Review the information across tabs, then save. Required fields: company name, owner name, primary mobile, and address line 1.</p>
                <?php if ($duplicates): ?>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="confirm_duplicate" value="1" id="confirm_duplicate" required>
                    <label class="form-check-label" for="confirm_duplicate">I confirm this is not an unintended duplicate and wish to save anyway.</label>
                </div>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fa-solid fa-floppy-disk me-1"></i><?= e($isEdit ? 'Update LCO' : 'Create LCO') ?>
                </button>
                <a href="<?= e(base_url('lcos')) ?>" class="btn btn-outline-secondary btn-lg">Cancel</a>
            </div></div>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-3 sticky-bottom bg-white border rounded p-2">
        <button type="button" class="btn btn-outline-secondary" id="prevTabBtn">Previous tab</button>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary" id="nextTabBtn">Next tab</button>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i>Save</button>
        </div>
    </div>
</form>

<template id="contactRowTpl">
    <div class="border rounded p-3 mb-2 contact-row">
        <div class="row g-2">
            <div class="col-md-3"><label class="form-label">Name</label><input type="text" name="contacts[__IDX__][name]" class="form-control"></div>
            <div class="col-md-2">
                <label class="form-label">Type</label>
                <select name="contacts[__IDX__][contact_type]" class="form-select">
                    <?php foreach ($contactTypes as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">Designation</label><input type="text" name="contacts[__IDX__][designation]" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">Mobile</label><input type="text" name="contacts[__IDX__][primary_mobile]" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">WhatsApp</label><input type="text" name="contacts[__IDX__][whatsapp_number]" class="form-control"></div>
            <div class="col-md-1 d-flex align-items-end"><button type="button" class="btn btn-outline-danger btn-sm remove-contact-row"><i class="fa-solid fa-xmark"></i></button></div>
            <div class="col-md-3"><label class="form-label">Email</label><input type="email" name="contacts[__IDX__][email]" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Department</label><input type="text" name="contacts[__IDX__][department]" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Alternate mobile</label><input type="text" name="contacts[__IDX__][alternate_mobile]" class="form-control"></div>
            <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="contacts[__IDX__][is_primary]" value="1"><label class="form-check-label">Primary contact</label></div></div>
        </div>
    </div>
</template>
<template id="areaRowTpl">
    <div class="row g-2 align-items-end mb-2 area-row">
        <div class="col-md-5">
            <label class="form-label">Service area</label>
            <select name="service_areas[__IDX__][service_area_id]" class="form-select">
                <option value="">Select area</option>
                <?php foreach ($serviceAreas as $sa): ?><option value="<?= e((string) $sa['id']) ?>"><?= e($sa['area_name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><label class="form-label">Approx. subscribers</label><input type="number" min="0" name="service_areas[__IDX__][approx_subscribers]" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Start date</label><input type="date" name="service_areas[__IDX__][service_start_date]" class="form-control"></div>
        <div class="col-md-2"><div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="service_areas[__IDX__][is_primary]" value="1"><label class="form-check-label">Primary</label></div></div>
        <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-area-row"><i class="fa-solid fa-xmark"></i></button></div>
    </div>
</template>

<?php
$pageScripts = <<<'JS'
(function(){
  let contactIdx = document.querySelectorAll('#contactRows .contact-row').length;
  let areaIdx = document.querySelectorAll('#areaRows .area-row').length;
  document.getElementById('addContactRow')?.addEventListener('click', () => {
    const tpl = document.getElementById('contactRowTpl').innerHTML.replaceAll('__IDX__', String(contactIdx++));
    document.getElementById('contactRows').insertAdjacentHTML('beforeend', tpl);
  });
  document.getElementById('addAreaRow')?.addEventListener('click', () => {
    const tpl = document.getElementById('areaRowTpl').innerHTML.replaceAll('__IDX__', String(areaIdx++));
    document.getElementById('areaRows').insertAdjacentHTML('beforeend', tpl);
  });
  document.getElementById('contactRows')?.addEventListener('click', (e) => {
    if (e.target.closest('.remove-contact-row')) e.target.closest('.contact-row')?.remove();
  });
  document.getElementById('areaRows')?.addEventListener('click', (e) => {
    if (e.target.closest('.remove-area-row')) e.target.closest('.area-row')?.remove();
  });
  const tabs = [...document.querySelectorAll('#lcoForm .nav-tabs .nav-link')];
  function go(delta){
    const i = tabs.findIndex(t => t.classList.contains('active'));
    const next = tabs[i + delta];
    if (next) bootstrap.Tab.getOrCreateInstance(next).show();
  }
  document.getElementById('prevTabBtn')?.addEventListener('click', () => go(-1));
  document.getElementById('nextTabBtn')?.addEventListener('click', () => go(1));
})();
JS;
?>
