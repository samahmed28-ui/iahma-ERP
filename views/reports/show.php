<?php
$filters = $filters ?? [];
$rows = $rows ?? [];
$type = $type ?? '';
$pincodes = $pincodes ?? [];
$serviceAreas = $serviceAreas ?? [];
$canExport = can('export.run') && !(auth()->roleSlug() === 'viewer' && !(int) setting('viewer_can_export', 0));
$query = array_filter($filters, static fn($v) => $v !== null && $v !== '');
$selectedPin = (string) ($filters['pincode'] ?? '');
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0"><?= e($title ?? 'Report') ?></h1>
        <p class="text-muted mb-0">
            <?= e((string) count($rows)) ?> row<?= count($rows) === 1 ? '' : 's' ?>
            <?php if ($selectedPin !== ''): ?>
                · PIN <strong><?= e($selectedPin) ?></strong> · sorted by service area
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('reports')) ?>">All reports</a>
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('reports/' . $type . '?' . http_build_query(array_merge($query, ['format' => 'print'])))) ?>" target="_blank"><i class="fa-solid fa-print me-1"></i>Print</a>
        <?php if ($canExport): ?>
        <a class="btn btn-outline-primary btn-sm" href="<?= e(base_url('reports/' . $type . '?' . http_build_query(array_merge($query, ['format' => 'csv'])))) ?>"><i class="fa-solid fa-file-csv me-1"></i>CSV</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= e(base_url('reports/' . $type . '?' . http_build_query(array_merge($query, ['format' => 'excel'])))) ?>"><i class="fa-solid fa-file-excel me-1"></i>Excel</a>
        <?php endif; ?>
    </div>
</div>

<div class="panel mb-3">
    <div class="panel-header">Filters</div>
    <div class="panel-body">
        <form method="get" action="<?= e(base_url('reports/' . $type)) ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">PIN code</label>
                <select name="pincode" class="form-select" id="report_pincode">
                    <option value="">All PIN codes</option>
                    <?php foreach ($pincodes as $pin): ?>
                    <option value="<?= e((string) $pin['pincode']) ?>" <?= $selectedPin === (string) $pin['pincode'] ? 'selected' : '' ?>>
                        <?= e((string) $pin['pincode']) ?><?= isset($pin['lco_count']) ? ' (' . (int) $pin['lco_count'] . ')' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Select PIN to list LCOs in that area, sorted by service area.</div>
            </div>
            <div class="col-md-2">
                <label class="form-label">Or type PIN</label>
                <input type="text" name="pincode_typed" id="report_pincode_typed" class="form-control" maxlength="6" pattern="[1-9][0-9]{5}" placeholder="e.g. 226001" value="<?= e($selectedPin) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Service area</label>
                <select name="service_area_id" class="form-select">
                    <option value="">All service areas</option>
                    <?php foreach ($serviceAreas as $sa): ?>
                    <option value="<?= e((string) $sa['id']) ?>" <?= (string) ($filters['service_area_id'] ?? '') === (string) $sa['id'] ? 'selected' : '' ?>>
                        <?= e($sa['area_name']) ?><?= !empty($sa['pincode']) ? ' · ' . e($sa['pincode']) : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">State</label>
                <select name="state_id" class="form-select" data-state-select data-district-target="#report_district" data-city-target="#report_city_unused">
                    <option value="">All</option>
                    <?php foreach ($states as $st): ?>
                    <option value="<?= e((string) $st['id']) ?>" <?= (string) ($filters['state_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="report_city_unused" class="d-none"></select>
            </div>
            <div class="col-md-2">
                <label class="form-label">District</label>
                <select name="district_id" id="report_district" class="form-select">
                    <option value="">All</option>
                    <?php if (!empty($filters['district_id'])): ?>
                    <option value="<?= e((string) $filters['district_id']) ?>" selected>Selected #<?= e((string) $filters['district_id']) ?></option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status_id" class="form-select">
                    <option value="">All</option>
                    <?php foreach ($statuses as $st): ?>
                    <option value="<?= e((string) $st['id']) ?>" <?= (string) ($filters['status_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="from" class="form-control" value="<?= e((string) ($filters['from'] ?? '')) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" name="to" class="form-control" value="<?= e((string) ($filters['to'] ?? '')) ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Apply filters</button>
                <a class="btn btn-outline-secondary" href="<?= e(base_url('reports/' . $type)) ?>">Reset</a>
            </div>
        </form>
    </div>
</div>

<?php if ($type === 'by_pincode'): ?>
<div class="alert alert-info py-2">
    <strong>PIN → Service Area sorting:</strong>
    Pehle PIN code select karein — us PIN ke saare LCO dikhenge, phir unhe service area ke hisaab se sort kiya jayega.
</div>
<?php endif; ?>

<div class="panel">
    <div class="panel-body table-responsive p-0">
        <?php if (!$rows): ?>
            <div class="empty-state">
                <?php if ($selectedPin !== ''): ?>
                    Is PIN code (<?= e($selectedPin) ?>) par koi LCO nahi mila.
                <?php else: ?>
                    No records for this report.
                <?php endif; ?>
            </div>
        <?php else: ?>
        <table class="table table-sm table-striped table-hover mb-0 datatable">
            <thead>
                <tr>
                    <?php foreach (array_keys($rows[0]) as $col): ?>
                    <th><?= e(ucwords(str_replace('_', ' ', (string) $col))) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $val): ?>
                    <td><?= e((string) ($val ?? '')) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<script>
document.querySelector('form[action*="reports"]')?.addEventListener('submit', function () {
    const typed = document.getElementById('report_pincode_typed');
    const select = document.getElementById('report_pincode');
    if (!typed || !select) return;
    const t = (typed.value || '').trim();
    if (/^[1-9][0-9]{5}$/.test(t)) {
        // Prefer typed PIN when valid
        let opt = Array.from(select.options).find(o => o.value === t);
        if (!opt) {
            opt = new Option(t, t, true, true);
            select.add(opt);
        }
        select.value = t;
    }
    // Avoid sending duplicate field
    typed.disabled = true;
});
</script>
