<?php
$filters = $filters ?? [];
$rows = $rows ?? [];
$type = $type ?? '';
$pincodes = $pincodes ?? [];
$serviceAreas = $serviceAreas ?? [];
$canExport = can('export.run') && !(auth()->roleSlug() === 'viewer' && !(int) setting('viewer_can_export', 0));
$query = array_filter($filters, static fn($v) => $v !== null && $v !== '');
$selectedPin = (string) ($filters['pincode'] ?? '');
$selectedArea = (string) ($filters['service_area_id'] ?? '');
$columns = $rows ? array_keys($rows[0]) : [];
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0"><?= e($title ?? 'Report') ?></h1>
        <p class="text-muted mb-0">
            <span id="reportCount"><?= e((string) count($rows)) ?></span> row(s)
            <span id="reportFilterNote">
                <?php if ($selectedPin !== ''): ?>
                    · PIN <strong><?= e($selectedPin) ?></strong> · sorted by service area
                <?php endif; ?>
            </span>
            <span class="ms-2 small" id="liveStatus"></span>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2" id="exportLinks">
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('reports')) ?>">All reports</a>
        <a class="btn btn-outline-secondary btn-sm js-export" data-format="print" href="<?= e(base_url('reports/' . $type . '?' . http_build_query(array_merge($query, ['format' => 'print'])))) ?>" target="_blank"><i class="fa-solid fa-print me-1"></i>Print</a>
        <?php if ($canExport): ?>
        <a class="btn btn-outline-primary btn-sm js-export" data-format="csv" href="<?= e(base_url('reports/' . $type . '?' . http_build_query(array_merge($query, ['format' => 'csv'])))) ?>"><i class="fa-solid fa-file-csv me-1"></i>CSV</a>
        <a class="btn btn-outline-primary btn-sm js-export" data-format="excel" href="<?= e(base_url('reports/' . $type . '?' . http_build_query(array_merge($query, ['format' => 'excel'])))) ?>"><i class="fa-solid fa-file-excel me-1"></i>Excel</a>
        <?php endif; ?>
    </div>
</div>

<div class="panel mb-3">
    <div class="panel-header d-flex justify-content-between align-items-center">
        <span>Live filters</span>
        <small class="text-muted">PIN select karte hi service areas update + results live refresh</small>
    </div>
    <div class="panel-body">
        <form id="reportLiveForm" method="get" action="<?= e(base_url('reports/' . $type)) ?>" class="row g-2 align-items-end" data-report-type="<?= e($type) ?>">
            <div class="col-md-4">
                <label class="form-label">Live search (name / code / mobile / area)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="liveKeyword" class="form-control" placeholder="Type to filter results instantly..." autocomplete="off">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">PIN code</label>
                <input type="text" id="pinSearchBox" class="form-control mb-1" maxlength="6" placeholder="Type PIN to search..." value="<?= e($selectedPin) ?>" autocomplete="off">
                <select name="pincode" class="form-select" id="report_pincode" size="1">
                    <option value="">All PIN codes</option>
                    <?php foreach ($pincodes as $pin): ?>
                    <option value="<?= e((string) $pin['pincode']) ?>" <?= $selectedPin === (string) $pin['pincode'] ? 'selected' : '' ?>>
                        <?= e((string) $pin['pincode']) ?><?= isset($pin['lco_count']) ? ' (' . (int) $pin['lco_count'] . ')' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Service area <span class="text-muted small" id="areaHint"></span></label>
                <select name="service_area_id" class="form-select" id="report_service_area">
                    <option value="">All service areas</option>
                    <?php foreach ($serviceAreas as $sa): ?>
                    <option value="<?= e((string) $sa['id']) ?>" <?= $selectedArea === (string) $sa['id'] ? 'selected' : '' ?>>
                        <?= e($sa['area_name']) ?><?= !empty($sa['pincode']) ? ' · ' . e($sa['pincode']) : '' ?><?= isset($sa['lco_count']) ? ' (' . (int) $sa['lco_count'] . ')' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status_id" class="form-select" id="report_status">
                    <option value="">All</option>
                    <?php foreach ($statuses as $st): ?>
                    <option value="<?= e((string) $st['id']) ?>" <?= (string) ($filters['status_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">State</label>
                <select name="state_id" class="form-select" id="report_state" data-state-select data-district-target="#report_district" data-city-target="#report_city_unused">
                    <option value="">All</option>
                    <?php foreach ($states as $st): ?>
                    <option value="<?= e((string) $st['id']) ?>" <?= (string) ($filters['state_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="report_city_unused" class="d-none"></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">District</label>
                <select name="district_id" id="report_district" class="form-select">
                    <option value="">All</option>
                    <?php if (!empty($filters['district_id'])): ?>
                    <option value="<?= e((string) $filters['district_id']) ?>" selected>Selected #<?= e((string) $filters['district_id']) ?></option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="from" id="report_from" class="form-control" value="<?= e((string) ($filters['from'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" name="to" id="report_to" class="form-control" value="<?= e((string) ($filters['to'] ?? '')) ?>">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-outline-secondary w-100" type="button" id="resetLiveFilters">Reset</button>
            </div>
        </form>
    </div>
</div>

<?php if ($type === 'by_pincode'): ?>
<div class="alert alert-info py-2">
    <strong>Live flow:</strong> PIN type/select → us PIN ke service areas load → results auto refresh → neeche live search se aur filter.
</div>
<?php endif; ?>

<div class="panel">
    <div class="panel-body table-responsive p-0">
        <div id="reportEmpty" class="empty-state <?= $rows ? 'd-none' : '' ?>">
            <?php if ($selectedPin !== ''): ?>
                Is PIN code (<?= e($selectedPin) ?>) par koi LCO nahi mila.
            <?php else: ?>
                No records for this report.
            <?php endif; ?>
        </div>
        <table class="table table-sm table-striped table-hover mb-0 <?= $rows ? '' : 'd-none' ?>" id="reportLiveTable">
            <thead>
                <tr id="reportHead">
                    <?php foreach ($columns as $col): ?>
                    <th><?= e(ucwords(str_replace('_', ' ', (string) $col))) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody id="reportBody">
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $val): ?>
                    <td><?= e((string) ($val ?? '')) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('reportLiveForm');
    if (!form) return;

    const type = form.dataset.reportType;
    const base = (window.LCO && LCO.baseUrl) ? LCO.baseUrl : '';
    const pinSelect = document.getElementById('report_pincode');
    const pinBox = document.getElementById('pinSearchBox');
    const areaSelect = document.getElementById('report_service_area');
    const keyword = document.getElementById('liveKeyword');
    const statusEl = document.getElementById('liveStatus');
    const countEl = document.getElementById('reportCount');
    const noteEl = document.getElementById('reportFilterNote');
    const areaHint = document.getElementById('areaHint');
    const headEl = document.getElementById('reportHead');
    const bodyEl = document.getElementById('reportBody');
    const tableEl = document.getElementById('reportLiveTable');
    const emptyEl = document.getElementById('reportEmpty');

    let allRows = <?= json_encode($rows, JSON_UNESCAPED_UNICODE) ?>;
    let debounceTimer = null;
    let pinTimer = null;
    let selectedAreaKeep = <?= json_encode($selectedArea) ?>;

    function titleCase(key) {
        return String(key || '').replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
    }

    function currentParams() {
        const fd = new FormData(form);
        const params = new URLSearchParams();
        for (const [k, v] of fd.entries()) {
            if (String(v).trim() !== '') params.set(k, String(v).trim());
        }
        params.set('format', 'json');
        return params;
    }

    function syncExportLinks() {
        const params = currentParams();
        params.delete('format');
        document.querySelectorAll('.js-export').forEach(a => {
            const fmt = a.dataset.format;
            const p = new URLSearchParams(params);
            p.set('format', fmt);
            a.href = base + '/reports/' + type + '?' + p.toString();
        });
        const qs = params.toString();
        history.replaceState({}, '', base + '/reports/' + type + (qs ? '?' + qs : ''));
    }

    function renderRows(rows) {
        allRows = rows || [];
        const q = (keyword.value || '').trim().toLowerCase();
        const filtered = !q ? allRows : allRows.filter(row =>
            Object.values(row).some(v => String(v ?? '').toLowerCase().includes(q))
        );

        countEl.textContent = String(filtered.length);
        const pin = pinSelect.value;
        noteEl.innerHTML = pin
            ? ' · PIN <strong>' + pin + '</strong> · sorted by service area'
            : '';

        if (!filtered.length) {
            tableEl.classList.add('d-none');
            emptyEl.classList.remove('d-none');
            emptyEl.textContent = pin
                ? ('Is PIN code (' + pin + ') par koi LCO nahi mila.')
                : 'No records for this report.';
            bodyEl.innerHTML = '';
            return;
        }

        emptyEl.classList.add('d-none');
        tableEl.classList.remove('d-none');
        const cols = Object.keys(filtered[0]);
        headEl.innerHTML = cols.map(c => '<th>' + titleCase(c) + '</th>').join('');
        bodyEl.innerHTML = filtered.map(row =>
            '<tr>' + cols.map(c => {
                const val = row[c] == null ? '' : String(row[c]);
                return '<td>' + val.replace(/[&<>"']/g, ch => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[ch])) + '</td>';
            }).join('') + '</tr>'
        ).join('');
    }

    async function loadServiceAreas(pincode, keepSelected) {
        areaHint.textContent = pincode ? '(PIN ' + pincode + ')' : '(all)';
        areaSelect.innerHTML = '<option value="">Loading...</option>';
        try {
            const url = base + '/api/service-areas?pincode=' + encodeURIComponent(pincode || '');
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const json = await res.json();
            const rows = json.data || [];
            areaSelect.innerHTML = '<option value="">All service areas</option>';
            rows.forEach(sa => {
                const opt = document.createElement('option');
                opt.value = sa.id;
                const count = sa.lco_count != null ? ' (' + sa.lco_count + ')' : '';
                opt.textContent = sa.area_name + (sa.pincode ? ' · ' + sa.pincode : '') + count;
                if (String(keepSelected) === String(sa.id)) opt.selected = true;
                areaSelect.appendChild(opt);
            });
            if (keepSelected && !areaSelect.value) {
                // selected area not in this PIN — clear it
                selectedAreaKeep = '';
            }
        } catch (e) {
            areaSelect.innerHTML = '<option value="">All service areas</option>';
        }
    }

    async function refreshReport() {
        statusEl.textContent = 'Updating...';
        statusEl.className = 'ms-2 small text-primary';
        try {
            const params = currentParams();
            const res = await fetch(base + '/reports/' + type + '?' + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            const json = await res.json();
            renderRows(json.rows || []);
            syncExportLinks();
            statusEl.textContent = 'Live';
            statusEl.className = 'ms-2 small text-success';
        } catch (e) {
            statusEl.textContent = 'Update failed';
            statusEl.className = 'ms-2 small text-danger';
        }
    }

    function scheduleRefresh() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(refreshReport, 280);
    }

    async function filterPinOptions(q) {
        try {
            const res = await fetch(base + '/api/pincodes?q=' + encodeURIComponent(q || ''), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();
            const current = pinSelect.value;
            pinSelect.innerHTML = '<option value="">All PIN codes</option>';
            (json.data || []).forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.pincode;
                opt.textContent = p.pincode + (p.lco_count != null ? ' (' + p.lco_count + ')' : '');
                if (current === String(p.pincode)) opt.selected = true;
                pinSelect.appendChild(opt);
            });
            // If exact 6-digit typed, select it
            if (/^[1-9][0-9]{5}$/.test(q)) {
                let opt = Array.from(pinSelect.options).find(o => o.value === q);
                if (!opt) {
                    opt = new Option(q, q, true, true);
                    pinSelect.add(opt);
                }
                pinSelect.value = q;
            }
        } catch (e) {}
    }

    pinBox.addEventListener('input', function () {
        const q = pinBox.value.replace(/\D+/g, '').slice(0, 6);
        pinBox.value = q;
        clearTimeout(pinTimer);
        pinTimer = setTimeout(async () => {
            await filterPinOptions(q);
            if (/^[1-9][0-9]{5}$/.test(q) || q === '') {
                selectedAreaKeep = '';
                await loadServiceAreas(q, '');
                scheduleRefresh();
            }
        }, 250);
    });

    pinSelect.addEventListener('change', async function () {
        pinBox.value = pinSelect.value || '';
        selectedAreaKeep = '';
        await loadServiceAreas(pinSelect.value || '', '');
        scheduleRefresh();
    });

    areaSelect.addEventListener('change', function () {
        selectedAreaKeep = areaSelect.value;
        scheduleRefresh();
    });

    ['report_status', 'report_state', 'report_district', 'report_from', 'report_to'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', scheduleRefresh);
    });

    keyword.addEventListener('input', function () {
        renderRows(allRows);
    });

    document.getElementById('resetLiveFilters')?.addEventListener('click', async function () {
        form.reset();
        pinBox.value = '';
        keyword.value = '';
        selectedAreaKeep = '';
        await filterPinOptions('');
        await loadServiceAreas('', '');
        scheduleRefresh();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        scheduleRefresh();
    });

    // Initial hint
    if (pinSelect.value) {
        areaHint.textContent = '(PIN ' + pinSelect.value + ')';
    }
    statusEl.textContent = 'Live';
    statusEl.className = 'ms-2 small text-success';
})();
</script>
