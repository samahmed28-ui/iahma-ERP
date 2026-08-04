<?php
$activeTab = input('tab', 'states');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Master data</h1>
        <p class="text-muted mb-0">Maintain reference lists used across LCO records</p>
    </div>
</div>

<ul class="nav nav-tabs mb-3">
    <?php
    $tabs = [
        'states' => 'States',
        'districts' => 'Districts',
        'cities' => 'Cities',
        'pincodes' => 'PIN codes',
        'services' => 'Services',
        'mso' => 'MSO',
        'isp' => 'ISP',
        'areas' => 'Service areas',
    ];
    foreach ($tabs as $key => $label):
    ?>
    <li class="nav-item">
        <button class="nav-link <?= $activeTab === $key ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#master-<?= e($key) ?>" type="button"><?= e($label) ?></button>
    </li>
    <?php endforeach; ?>
</ul>

<div class="tab-content">
    <div class="tab-pane fade <?= $activeTab === 'states' ? 'show active' : '' ?>" id="master-states">
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="panel"><div class="panel-header">Add state</div><div class="panel-body">
                    <form method="post" action="<?= e(base_url('masters/states')) ?>" class="js-once">
                        <?= csrf_field() ?>
                        <div class="mb-2"><label class="form-label required">Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label">Code</label><input type="text" name="code" class="form-control"></div>
                        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_ut" value="1" id="is_ut"><label class="form-check-label" for="is_ut">Union territory</label></div>
                        <button class="btn btn-primary btn-sm" type="submit">Add state</button>
                    </form>
                </div></div>
            </div>
            <div class="col-lg-8">
                <div class="panel"><div class="panel-body table-responsive p-0">
                    <table class="table table-sm table-hover mb-0"><thead><tr><th>Name</th><th>Code</th><th>UT</th></tr></thead><tbody>
                    <?php foreach ($states as $st): ?>
                        <tr><td><?= e($st['name']) ?></td><td><?= e($st['code'] ?? '') ?></td><td><?= !empty($st['is_ut']) ? 'Yes' : 'No' ?></td></tr>
                    <?php endforeach; ?>
                    </tbody></table>
                </div></div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'districts' ? 'show active' : '' ?>" id="master-districts">
        <div class="panel"><div class="panel-header">Add district</div><div class="panel-body">
            <form method="post" action="<?= e(base_url('masters/districts')) ?>" class="js-once row g-2">
                <?= csrf_field() ?>
                <div class="col-md-4">
                    <select name="state_id" class="form-select" required>
                        <option value="">State</option>
                        <?php foreach ($states as $st): ?><option value="<?= e((string) $st['id']) ?>"><?= e($st['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5"><input type="text" name="name" class="form-control" placeholder="District name" required></div>
                <div class="col-md-3"><button class="btn btn-primary w-100" type="submit">Add district</button></div>
            </form>
            <p class="text-muted small mt-2 mb-0">Districts are loaded by state when filtering LCOs. Add new districts here as needed.</p>
        </div></div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'cities' ? 'show active' : '' ?>" id="master-cities">
        <div class="panel"><div class="panel-header">Add city</div><div class="panel-body">
            <form method="post" action="<?= e(base_url('masters/cities')) ?>" class="js-once row g-2">
                <?= csrf_field() ?>
                <div class="col-md-4">
                    <select name="state_id" class="form-select" data-state-select data-district-target="#master_city_district" data-city-target="#master_city_unused">
                        <option value="">State</option>
                        <?php foreach ($states as $st): ?><option value="<?= e((string) $st['id']) ?>"><?= e($st['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="district_id" id="master_city_district" class="form-select" required>
                        <option value="">District</option>
                    </select>
                </div>
                <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="City name" required></div>
                <div class="col-md-1"><button class="btn btn-primary w-100" type="submit">Add</button></div>
                <select id="master_city_unused" class="d-none"></select>
            </form>
        </div></div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'pincodes' ? 'show active' : '' ?>" id="master-pincodes">
        <div class="panel"><div class="panel-header">Add PIN code</div><div class="panel-body">
            <form method="post" action="<?= e(base_url('masters/pincodes')) ?>" class="js-once row g-2">
                <?= csrf_field() ?>
                <div class="col-md-2"><input type="text" name="pincode" class="form-control" maxlength="6" placeholder="PIN" required></div>
                <div class="col-md-3">
                    <select name="state_id" class="form-select" data-state-select data-district-target="#pin_district" data-city-target="#pin_city">
                        <option value="">State</option>
                        <?php foreach ($states as $st): ?><option value="<?= e((string) $st['id']) ?>"><?= e($st['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3"><select name="district_id" id="pin_district" class="form-select"><option value="">District</option></select></div>
                <div class="col-md-2"><select name="city_id" id="pin_city" class="form-select"><option value="">City</option></select></div>
                <div class="col-md-2"><input type="text" name="locality" class="form-control" placeholder="Locality"></div>
                <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Add PIN code</button></div>
            </form>
        </div></div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'services' ? 'show active' : '' ?>" id="master-services">
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="panel"><div class="panel-header">Add service</div><div class="panel-body">
                    <form method="post" action="<?= e(base_url('masters/services')) ?>" class="js-once">
                        <?= csrf_field() ?>
                        <div class="mb-2"><label class="form-label required">Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label">Category</label><input type="text" name="category" class="form-control"></div>
                        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                        <button class="btn btn-primary btn-sm" type="submit">Add service</button>
                    </form>
                </div></div>
            </div>
            <div class="col-lg-8">
                <div class="panel"><div class="panel-body table-responsive p-0">
                    <table class="table table-sm table-hover mb-0"><thead><tr><th>Name</th><th>Category</th></tr></thead><tbody>
                    <?php foreach ($services as $sv): ?><tr><td><?= e($sv['name']) ?></td><td><?= e($sv['category'] ?? '') ?></td></tr><?php endforeach; ?>
                    </tbody></table>
                </div></div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'mso' ? 'show active' : '' ?>" id="master-mso">
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="panel"><div class="panel-header">Add MSO</div><div class="panel-body">
                    <form method="post" action="<?= e(base_url('masters/mso')) ?>" class="js-once">
                        <?= csrf_field() ?>
                        <div class="mb-2"><label class="form-label required">Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label">Code</label><input type="text" name="code" class="form-control"></div>
                        <div class="mb-2"><label class="form-label">Contact person</label><input type="text" name="contact_person" class="form-control"></div>
                        <div class="mb-3"><label class="form-label">Mobile</label><input type="text" name="mobile" class="form-control"></div>
                        <button class="btn btn-primary btn-sm" type="submit">Add MSO</button>
                    </form>
                </div></div>
            </div>
            <div class="col-lg-8">
                <div class="panel"><div class="panel-body table-responsive p-0">
                    <table class="table table-sm table-hover mb-0"><thead><tr><th>Name</th><th>Code</th><th>Contact</th><th>Mobile</th></tr></thead><tbody>
                    <?php foreach ($mso as $row): ?>
                        <tr><td><?= e($row['name']) ?></td><td><?= e($row['code'] ?? '') ?></td><td><?= e($row['contact_person'] ?? '') ?></td><td><?= e($row['mobile'] ?? '') ?></td></tr>
                    <?php endforeach; ?>
                    </tbody></table>
                </div></div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'isp' ? 'show active' : '' ?>" id="master-isp">
        <div class="row g-3">
            <div class="col-lg-4">
                <div class="panel"><div class="panel-header">Add ISP</div><div class="panel-body">
                    <form method="post" action="<?= e(base_url('masters/isp')) ?>" class="js-once">
                        <?= csrf_field() ?>
                        <div class="mb-2"><label class="form-label required">Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label">Code</label><input type="text" name="code" class="form-control"></div>
                        <div class="mb-2"><label class="form-label">Contact person</label><input type="text" name="contact_person" class="form-control"></div>
                        <div class="mb-3"><label class="form-label">Mobile</label><input type="text" name="mobile" class="form-control"></div>
                        <button class="btn btn-primary btn-sm" type="submit">Add ISP</button>
                    </form>
                </div></div>
            </div>
            <div class="col-lg-8">
                <div class="panel"><div class="panel-body table-responsive p-0">
                    <table class="table table-sm table-hover mb-0"><thead><tr><th>Name</th><th>Code</th><th>Contact</th><th>Mobile</th></tr></thead><tbody>
                    <?php foreach ($isp as $row): ?>
                        <tr><td><?= e($row['name']) ?></td><td><?= e($row['code'] ?? '') ?></td><td><?= e($row['contact_person'] ?? '') ?></td><td><?= e($row['mobile'] ?? '') ?></td></tr>
                    <?php endforeach; ?>
                    </tbody></table>
                </div></div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade <?= $activeTab === 'areas' ? 'show active' : '' ?>" id="master-areas">
        <div class="row g-3">
            <div class="col-lg-5">
                <div class="panel"><div class="panel-header">Add service area</div><div class="panel-body">
                    <form method="post" action="<?= e(base_url('masters/service-areas')) ?>" class="js-once row g-2">
                        <?= csrf_field() ?>
                        <div class="col-12"><label class="form-label required">Area name</label><input type="text" name="area_name" class="form-control" required></div>
                        <div class="col-md-6">
                            <label class="form-label">Area type</label>
                            <select name="area_type_id" class="form-select">
                                <option value="">Select</option>
                                <?php foreach ($areaTypes as $at): ?><option value="<?= e((string) $at['id']) ?>"><?= e($at['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Ward</label><input type="text" name="ward_number" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Village / town</label><input type="text" name="village_town" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">PIN code</label><input type="text" name="pincode" class="form-control" maxlength="6"></div>
                        <div class="col-md-4">
                            <label class="form-label">State</label>
                            <select name="state_id" class="form-select" data-state-select data-district-target="#sa_district" data-city-target="#sa_city">
                                <option value="">Select</option>
                                <?php foreach ($states as $st): ?><option value="<?= e((string) $st['id']) ?>"><?= e($st['name']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="form-label">District</label><select name="district_id" id="sa_district" class="form-select"><option value="">Select</option></select></div>
                        <div class="col-md-4"><label class="form-label">City</label><select name="city_id" id="sa_city" class="form-select"><option value="">Select</option></select></div>
                        <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
                        <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Add service area</button></div>
                    </form>
                </div></div>
            </div>
            <div class="col-lg-7">
                <div class="panel"><div class="panel-body table-responsive p-0">
                    <table class="table table-sm table-hover mb-0"><thead><tr><th>Area</th><th>PIN</th><th>Status</th></tr></thead><tbody>
                    <?php foreach ($serviceAreas as $sa): ?>
                        <tr><td><?= e($sa['area_name']) ?></td><td><?= e($sa['pincode'] ?? '') ?></td><td><?= e($sa['status'] ?? '') ?></td></tr>
                    <?php endforeach; ?>
                    </tbody></table>
                </div></div>
            </div>
        </div>
    </div>
</div>
