<?php
$filters = $filters ?? [];
$rows = $rows ?? [];
$type = $type ?? '';
$canExport = can('export.run') && !(auth()->roleSlug() === 'viewer' && !(int) setting('viewer_can_export', 0));
$query = array_filter($filters, static fn($v) => $v !== null && $v !== '');
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0"><?= e($title ?? 'Report') ?></h1>
        <p class="text-muted mb-0"><?= e((string) count($rows)) ?> row<?= count($rows) === 1 ? '' : 's' ?></p>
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
        <form method="get" action="<?= e(base_url('reports/' . $type)) ?>" class="row g-2">
            <div class="col-md-3">
                <label class="form-label">State</label>
                <select name="state_id" class="form-select" data-state-select data-district-target="#report_district" data-city-target="#report_city_unused">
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
            <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Apply</button></div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-body table-responsive p-0">
        <?php if (!$rows): ?>
            <div class="empty-state">No records for this report.</div>
        <?php else: ?>
        <table class="table table-sm table-striped table-hover mb-0">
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
                    <td><?= e((string) $val) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
