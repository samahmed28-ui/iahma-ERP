<?php
$preview = $preview ?? null;
$history = $history ?? [];
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0">CSV import</h1>
        <p class="text-muted mb-0">Download the template, upload a file, review, then confirm</p>
    </div>
    <a class="btn btn-outline-primary" href="<?= e(base_url('import/template')) ?>"><i class="fa-solid fa-download me-1"></i>Download template</a>
</div>

<div class="panel mb-3">
    <div class="panel-header">Upload CSV</div>
    <div class="panel-body">
        <form method="post" action="<?= e(base_url('import/upload')) ?>" enctype="multipart/form-data" class="js-once row g-2 align-items-end">
            <?= csrf_field() ?>
            <div class="col-md-8">
                <label class="form-label required">CSV file</label>
                <input type="file" name="csv_file" class="form-control" accept=".csv,text/csv" required>
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-upload me-1"></i>Validate upload</button>
            </div>
        </form>
    </div>
</div>

<?php if ($preview): ?>
<?php
$validCount = count($preview['valid'] ?? []);
$invalidCount = count($preview['invalid'] ?? []);
$dupCount = count($preview['duplicates'] ?? []);
?>
<div class="panel mb-3">
    <div class="panel-header">Import preview</div>
    <div class="panel-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="stat-card"><div class="label">Valid rows</div><div class="value text-success"><?= e((string) $validCount) ?></div></div></div>
            <div class="col-md-4"><div class="stat-card"><div class="label">Invalid rows</div><div class="value text-danger"><?= e((string) $invalidCount) ?></div></div></div>
            <div class="col-md-4"><div class="stat-card"><div class="label">Possible duplicates</div><div class="value text-warning"><?= e((string) $dupCount) ?></div></div></div>
        </div>

        <?php if (!empty($preview['invalid'])): ?>
        <h2 class="h6">Invalid rows</h2>
        <div class="table-responsive mb-3">
            <table class="table table-sm table-bordered">
                <thead><tr><th>Row</th><th>Company</th><th>Mobile</th><th>Errors</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($preview['invalid'], 0, 50) as $inv): ?>
                    <tr>
                        <td><?= e((string) $inv['row']) ?></td>
                        <td><?= e($inv['data']['company_name'] ?? '') ?></td>
                        <td><?= e($inv['data']['primary_mobile'] ?? '') ?></td>
                        <td class="text-danger small"><?= e(implode('; ', $inv['errors'] ?? [])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (!empty($preview['import_id'])): ?>
        <a class="btn btn-sm btn-outline-secondary mb-3" href="<?= e(base_url('import/failed/' . $preview['import_id'])) ?>">Download failed rows CSV</a>
        <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($preview['duplicates'])): ?>
        <h2 class="h6">Possible duplicates</h2>
        <div class="table-responsive mb-3">
            <table class="table table-sm table-bordered">
                <thead><tr><th>CSV row</th><th>Company</th><th>Mobile</th><th>Matches</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($preview['duplicates'], 0, 50) as $dup): ?>
                    <tr>
                        <td><?= e((string) $dup['row']) ?></td>
                        <td><?= e($dup['data']['company_name'] ?? '') ?></td>
                        <td><?= e($dup['data']['primary_mobile'] ?? '') ?></td>
                        <td class="small">
                            <?php foreach ($dup['matches'] ?? [] as $m): ?>
                                <div><a href="<?= e(base_url('lcos/view/' . $m['id'])) ?>" target="_blank"><?= e($m['lco_code'] ?? '') ?></a> · <?= e($m['company_name'] ?? '') ?></div>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if (!empty($preview['valid'])): ?>
        <h2 class="h6">Valid rows (first 20)</h2>
        <div class="table-responsive mb-3">
            <table class="table table-sm table-striped">
                <thead><tr><th>Row</th><th>Company</th><th>Owner</th><th>Mobile</th><th>City</th><th>State</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($preview['valid'], 0, 20) as $v): ?>
                    <tr>
                        <td><?= e((string) $v['row']) ?></td>
                        <td><?= e($v['data']['company_name'] ?? '') ?></td>
                        <td><?= e($v['data']['owner_name'] ?? '') ?></td>
                        <td><?= e($v['data']['primary_mobile'] ?? '') ?></td>
                        <td><?= e($v['data']['city'] ?? '') ?></td>
                        <td><?= e($v['data']['state'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if ($validCount > 0): ?>
        <form method="post" action="<?= e(base_url('import/confirm')) ?>" class="js-once border rounded p-3 bg-light">
            <?= csrf_field() ?>
            <?php if ($dupCount > 0): ?>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="import_duplicates" value="1" id="import_duplicates">
                <label class="form-check-label" for="import_duplicates">Also import rows flagged as possible duplicates</label>
            </div>
            <?php endif; ?>
            <p class="mb-2">This will create <?= e((string) $validCount) ?> LCO record(s) from valid rows<?= $dupCount ? ' (duplicates skipped unless checked)' : '' ?>.</p>
            <button class="btn btn-success" type="submit" onclick="return confirm('Confirm import of validated rows?');">
                <i class="fa-solid fa-check me-1"></i>Confirm import
            </button>
        </form>
        <?php else: ?>
        <div class="alert alert-warning mb-0">No valid rows to import. Fix the CSV and upload again.</div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div class="panel">
    <div class="panel-header">Import history</div>
    <div class="panel-body table-responsive p-0">
        <?php if (!$history): ?>
            <div class="empty-state">No imports yet.</div>
        <?php else: ?>
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>When</th><th>File</th><th>Total</th><th>Success</th><th>Failed</th><th>Status</th><th>By</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($history as $h): ?>
                <tr>
                    <td><?= e(format_datetime($h['started_at'] ?? $h['created_at'] ?? null)) ?></td>
                    <td><?= e($h['original_filename'] ?? $h['filename'] ?? '') ?></td>
                    <td><?= e((string) ($h['total_rows'] ?? '0')) ?></td>
                    <td><?= e((string) ($h['success_rows'] ?? '0')) ?></td>
                    <td><?= e((string) ($h['failed_rows'] ?? '0')) ?></td>
                    <td><?= e($h['status'] ?? '') ?></td>
                    <td><?= e($h['full_name'] ?? '') ?></td>
                    <td>
                        <?php if (!empty($h['error_report_path'])): ?>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(base_url('import/failed/' . $h['id'])) ?>">Failed CSV</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
