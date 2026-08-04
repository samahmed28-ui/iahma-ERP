<?php
/** @var array $result */
/** @var array $filters */
$f = $filters ?? [];
$rows = $result['rows'] ?? [];
$page = (int) ($result['page'] ?? 1);
$pages = (int) ($result['pages'] ?? 1);
$total = (int) ($result['total'] ?? 0);
$queryBase = $f;
unset($queryBase['page']);

$buildPageUrl = static function (int $p) use ($queryBase): string {
    $q = array_filter($queryBase, static fn($v) => $v !== null && $v !== '');
    $q['page'] = $p;
    return base_url('lcos?' . http_build_query($q));
};
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0">LCO Directory</h1>
        <p class="text-muted mb-0"><?= e((string) $total) ?> record<?= $total === 1 ? '' : 's' ?> found</p>
    </div>
    <?php if (can('lco.create')): ?>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('lcos/quick-add')) ?>" class="btn btn-primary"><i class="fa-solid fa-phone-volume me-1"></i>Quick Add (First Call)</a>
        <a href="<?= e(base_url('lcos/full-create')) ?>" class="btn btn-outline-primary"><i class="fa-solid fa-file-circle-plus me-1"></i>Full Form</a>
    </div>
    <?php endif; ?>
</div>

<div class="panel mb-3">
    <div class="panel-header">Live search</div>
    <div class="panel-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search LCO / mobile / code / area</label>
                <input type="text" id="lcoLiveQ" class="form-control" placeholder="Type to search instantly..." autocomplete="off">
            </div>
            <div class="col-md-3">
                <label class="form-label">PIN code</label>
                <input type="text" id="lcoLivePin" class="form-control" maxlength="6" placeholder="e.g. 226001" autocomplete="off">
            </div>
            <div class="col-md-4">
                <label class="form-label">Service area <span class="text-muted small" id="lcoLiveAreaHint"></span></label>
                <select id="lcoLiveArea" class="form-select">
                    <option value="">All service areas</option>
                    <?php foreach ($serviceAreas as $sa): ?>
                    <option value="<?= e((string) $sa['id']) ?>"><?= e($sa['area_name']) ?><?= !empty($sa['pincode']) ? ' · ' . e($sa['pincode']) : '' ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div id="lcoLiveResults" class="table-responsive mt-3 d-none">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Code</th><th>Company</th><th>Owner</th><th>Mobile</th>
                        <th>PIN</th><th>Primary area</th><th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody id="lcoLiveBody"></tbody>
            </table>
            <div class="small text-muted mt-1" id="lcoLiveMeta"></div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <span>Filters</span>
        <a href="<?= e(base_url('lcos')) ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
    </div>
    <div class="panel-body">
        <form method="get" action="<?= e(base_url('lcos')) ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">LCO code</label>
                <input type="text" name="lco_code" class="form-control" value="<?= e((string) ($f['lco_code'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Company name</label>
                <input type="text" name="company_name" class="form-control" value="<?= e((string) ($f['company_name'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Mobile</label>
                <input type="text" name="mobile" class="form-control" value="<?= e((string) ($f['mobile'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">PIN code</label>
                <input type="text" name="pincode" class="form-control" maxlength="6" value="<?= e((string) ($f['pincode'] ?? '')) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">State</label>
                <select name="state_id" class="form-select"
                        data-state-select
                        data-district-target="#filter_district_id"
                        data-city-target="#filter_city_id">
                    <option value="">All states</option>
                    <?php foreach ($states as $st): ?>
                    <option value="<?= e((string) $st['id']) ?>" <?= (string) ($f['state_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">District</label>
                <select name="district_id" id="filter_district_id" class="form-select">
                    <option value="">All districts</option>
                    <?php foreach ($districts as $d): ?>
                    <option value="<?= e((string) $d['id']) ?>" <?= (string) ($f['district_id'] ?? '') === (string) $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">City</label>
                <select name="city_id" id="filter_city_id" class="form-select">
                    <option value="">All cities</option>
                    <?php foreach ($cities as $c): ?>
                    <option value="<?= e((string) $c['id']) ?>" <?= (string) ($f['city_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Service area</label>
                <select name="service_area_id" class="form-select">
                    <option value="">All areas</option>
                    <?php foreach ($serviceAreas as $sa): ?>
                    <option value="<?= e((string) $sa['id']) ?>" <?= (string) ($f['service_area_id'] ?? '') === (string) $sa['id'] ? 'selected' : '' ?>><?= e($sa['area_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Service</label>
                <select name="service_id" class="form-select">
                    <option value="">All services</option>
                    <?php foreach ($services as $sv): ?>
                    <option value="<?= e((string) $sv['id']) ?>" <?= (string) ($f['service_id'] ?? '') === (string) $sv['id'] ? 'selected' : '' ?>><?= e($sv['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">MSO</label>
                <input type="text" name="mso" class="form-control" value="<?= e((string) ($f['mso'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">ISP</label>
                <input type="text" name="isp" class="form-control" value="<?= e((string) ($f['isp'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status_id" class="form-select">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $st): ?>
                    <option value="<?= e((string) $st['id']) ?>" <?= (string) ($f['status_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Verification</label>
                <select name="verification_status" class="form-select">
                    <option value="">All</option>
                    <?php foreach (['pending' => 'Pending', 'verified' => 'Verified', 'rejected' => 'Rejected'] as $k => $label): ?>
                    <option value="<?= e($k) ?>" <?= (string) ($f['verification_status'] ?? '') === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Info stage</label>
                <select name="profile_stage" class="form-select">
                    <option value="">All stages</option>
                    <option value="basic" <?= (string) ($f['profile_stage'] ?? '') === 'basic' ? 'selected' : '' ?>>Basic (first call only)</option>
                    <option value="detailed" <?= (string) ($f['profile_stage'] ?? '') === 'detailed' ? 'selected' : '' ?>>Detailed (complete)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Created by</label>
                <select name="created_by" class="form-select">
                    <option value="">Anyone</option>
                    <?php foreach ($users as $u): ?>
                    <option value="<?= e((string) $u['id']) ?>" <?= (string) ($f['created_by'] ?? '') === (string) $u['id'] ? 'selected' : '' ?>><?= e($u['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Created from</label>
                <input type="date" name="created_from" class="form-control" value="<?= e((string) ($f['created_from'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Created to</label>
                <input type="date" name="created_to" class="form-control" value="<?= e((string) ($f['created_to'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Updated from</label>
                <input type="date" name="updated_from" class="form-control" value="<?= e((string) ($f['updated_from'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Updated to</label>
                <input type="date" name="updated_to" class="form-control" value="<?= e((string) ($f['updated_to'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Reg. expiry from</label>
                <input type="date" name="reg_expiry_from" class="form-control" value="<?= e((string) ($f['reg_expiry_from'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Reg. expiry to</label>
                <input type="date" name="reg_expiry_to" class="form-control" value="<?= e((string) ($f['reg_expiry_to'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Licence expiry from</label>
                <input type="date" name="licence_expiry_from" class="form-control" value="<?= e((string) ($f['licence_expiry_from'] ?? '')) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Licence expiry to</label>
                <input type="date" name="licence_expiry_to" class="form-control" value="<?= e((string) ($f['licence_expiry_to'] ?? '')) ?>">
            </div>
            <?php if (can('lco.restore')): ?>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="show_deleted" value="1" id="show_deleted" <?= !empty($f['show_deleted']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="show_deleted">Show archived</label>
                </div>
            </div>
            <?php endif; ?>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter me-1"></i>Apply filters</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-body table-responsive p-0">
        <?php if (!$rows): ?>
            <div class="empty-state">No LCO records match your filters.</div>
        <?php else: ?>
        <table class="table table-hover table-striped mb-0 align-middle">
            <thead>
                <tr>
                    <th>LCO code</th>
                    <th>Company</th>
                    <th>Owner</th>
                    <th>Mobile</th>
                    <th>Status</th>
                    <th>Stage</th>
                    <th>Verification</th>
                    <th>State</th>
                    <th>District</th>
                    <th>City</th>
                    <th>Primary area</th>
                    <th>Services</th>
                    <th>Subscribers</th>
                    <th>Updated</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><a href="<?= e(base_url('lcos/view/' . $row['id'])) ?>" class="fw-semibold"><?= e($row['lco_code']) ?></a></td>
                    <td><?= e($row['company_name']) ?></td>
                    <td><?= e($row['owner_name'] ?? '') ?></td>
                    <td>
                        <?php if (!empty($row['primary_mobile'])): ?>
                        <a href="tel:<?= e($row['primary_mobile']) ?>"><?= e($row['primary_mobile']) ?></a>
                        <?php endif; ?>
                    </td>
                    <td><?= status_badge((string) ($row['status_name'] ?? '—'), $row['status_color'] ?? null) ?></td>
                    <td>
                        <?php if (($row['profile_stage'] ?? 'detailed') === 'basic'): ?>
                            <span class="badge text-bg-info">Basic</span>
                        <?php else: ?>
                            <span class="badge text-bg-success">Detailed</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $vs = (string) ($row['verification_status'] ?? 'pending');
                        $vsClass = match ($vs) {
                            'verified' => 'success',
                            'rejected' => 'danger',
                            default => 'warning',
                        };
                        ?>
                        <span class="badge text-bg-<?= e($vsClass) ?>"><?= e(ucfirst($vs)) ?></span>
                    </td>
                    <td><?= e($row['state_name'] ?? '') ?></td>
                    <td><?= e($row['district_name'] ?? '') ?></td>
                    <td><?= e($row['city_name'] ?? '') ?></td>
                    <td><?= e($row['primary_area'] ?? '') ?></td>
                    <td><small><?= e($row['services_list'] ?? '') ?></small></td>
                    <td><?= e((string) ($row['est_total_subscribers'] ?? '0')) ?></td>
                    <td><small><?= e(format_datetime($row['updated_at'] ?? null)) ?></small></td>
                    <td class="text-end text-nowrap">
                        <?php if (can('lco.view')): ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('lcos/view/' . $row['id'])) ?>" title="View"><i class="fa-solid fa-eye"></i></a>
                        <?php endif; ?>
                        <?php if (can('lco.edit')): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('lcos/edit/' . $row['id'])) ?>" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <?php endif; ?>
                        <?php if (can('lco.view')): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('lcos/print/' . $row['id'])) ?>" title="Print" target="_blank"><i class="fa-solid fa-print"></i></a>
                        <?php endif; ?>
                        <?php if (can('lco.delete') && empty($f['show_deleted'])): ?>
                        <form method="post" action="<?= e(base_url('lcos/archive/' . $row['id'])) ?>" class="d-inline js-once" onsubmit="return confirm('Archive this LCO?');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Archive"><i class="fa-solid fa-box-archive"></i></button>
                        </form>
                        <?php endif; ?>
                        <?php if (can('lco.restore') && !empty($f['show_deleted'])): ?>
                        <form method="post" action="<?= e(base_url('lcos/restore/' . $row['id'])) ?>" class="d-inline js-once">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-success" type="submit" title="Restore"><i class="fa-solid fa-rotate-left"></i></button>
                        </form>
                        <?php endif; ?>
                        <?php if (can('lco.purge') && !empty($f['show_deleted'])): ?>
                        <form method="post" action="<?= e(base_url('lcos/purge/' . $row['id'])) ?>" class="d-inline js-once" onsubmit="return confirm('Permanently delete this LCO? This cannot be undone.');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-danger" type="submit" title="Purge"><i class="fa-solid fa-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php if ($pages > 1): ?>
    <div class="panel-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-muted">Page <?= e((string) $page) ?> of <?= e((string) $pages) ?> · <?= e((string) $total) ?> total</small>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= e($page <= 1 ? '#' : $buildPageUrl($page - 1)) ?>">Prev</a>
                </li>
                <?php
                $start = max(1, $page - 2);
                $end = min($pages, $page + 2);
                for ($i = $start; $i <= $end; $i++):
                ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= e($buildPageUrl($i)) ?>"><?= e((string) $i) ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= e($page >= $pages ? '#' : $buildPageUrl($page + 1)) ?>">Next</a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<script>
(function () {
    const qEl = document.getElementById('lcoLiveQ');
    const pinEl = document.getElementById('lcoLivePin');
    const areaEl = document.getElementById('lcoLiveArea');
    const box = document.getElementById('lcoLiveResults');
    const body = document.getElementById('lcoLiveBody');
    const meta = document.getElementById('lcoLiveMeta');
    const hint = document.getElementById('lcoLiveAreaHint');
    if (!qEl || !pinEl || !areaEl) return;

    const base = (window.LCO && LCO.baseUrl) ? LCO.baseUrl : '';
    let t = null;

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, ch => ({
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
        }[ch]));
    }

    async function loadAreas(pin) {
        hint.textContent = pin ? '(PIN ' + pin + ')' : '';
        try {
            const res = await fetch(base + '/api/service-areas?pincode=' + encodeURIComponent(pin || ''));
            const json = await res.json();
            const keep = areaEl.value;
            areaEl.innerHTML = '<option value="">All service areas</option>';
            (json.data || []).forEach(sa => {
                const opt = document.createElement('option');
                opt.value = sa.id;
                opt.textContent = sa.area_name + (sa.pincode ? ' · ' + sa.pincode : '');
                if (String(keep) === String(sa.id)) opt.selected = true;
                areaEl.appendChild(opt);
            });
        } catch (e) {}
    }

    async function search() {
        const q = qEl.value.trim();
        const pin = pinEl.value.replace(/\D+/g, '').slice(0, 6);
        pinEl.value = pin;
        const area = areaEl.value;
        if (!q && !pin && !area) {
            box.classList.add('d-none');
            body.innerHTML = '';
            return;
        }
        const params = new URLSearchParams();
        if (q) params.set('q', q);
        if (pin) params.set('pincode', pin);
        if (area) params.set('service_area_id', area);
        meta.textContent = 'Searching...';
        box.classList.remove('d-none');
        try {
            const res = await fetch(base + '/api/lcos/live-search?' + params.toString());
            const json = await res.json();
            const rows = json.data || [];
            meta.textContent = rows.length + ' live result(s)';
            body.innerHTML = rows.map(r => `
                <tr>
                    <td><a href="${base}/lcos/view/${r.id}">${esc(r.lco_code)}</a></td>
                    <td>${esc(r.company_name)}</td>
                    <td>${esc(r.owner_name)}</td>
                    <td>${esc(r.primary_mobile)}</td>
                    <td>${esc(r.pincode)}</td>
                    <td>${esc(r.primary_service_area)}</td>
                    <td>${esc(r.status_name)}</td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="${base}/lcos/view/${r.id}">Open</a></td>
                </tr>
            `).join('') || '<tr><td colspan="8" class="text-muted">No matches</td></tr>';
        } catch (e) {
            meta.textContent = 'Search failed';
        }
    }

    function schedule() {
        clearTimeout(t);
        t = setTimeout(search, 250);
    }

    qEl.addEventListener('input', schedule);
    areaEl.addEventListener('change', schedule);
    pinEl.addEventListener('input', async function () {
        const pin = pinEl.value.replace(/\D+/g, '').slice(0, 6);
        pinEl.value = pin;
        clearTimeout(t);
        t = setTimeout(async () => {
            if (pin.length === 6 || pin.length === 0) {
                await loadAreas(pin);
            }
            await search();
        }, 250);
    });
})();
</script>
