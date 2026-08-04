<?php
$filters = $filters ?? ['action' => '', 'module' => ''];
$logs = $logs ?? [];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Activity logs</h1>
        <p class="text-muted mb-0">Recent system actions (latest 500)</p>
    </div>
</div>

<div class="panel mb-3">
    <div class="panel-body">
        <form method="get" action="<?= e(base_url('audit')) ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Action</label>
                <input type="text" name="action" class="form-control" value="<?= e((string) ($filters['action'] ?? '')) ?>" placeholder="e.g. lco_create">
            </div>
            <div class="col-md-4">
                <label class="form-label">Module</label>
                <input type="text" name="module" class="form-control" value="<?= e((string) ($filters['module'] ?? '')) ?>" placeholder="e.g. lco">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a class="btn btn-outline-secondary" href="<?= e(base_url('audit')) ?>">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-body table-responsive p-0">
        <?php if (!$logs): ?>
            <div class="empty-state">No activity logs found.</div>
        <?php else: ?>
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    <th>When</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Record</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td class="text-nowrap"><?= e(format_datetime($log['created_at'] ?? null)) ?></td>
                    <td><?= e($log['full_name'] ?? $log['username'] ?? 'System') ?></td>
                    <td><?= e($log['action'] ?? '') ?></td>
                    <td><?= e($log['module'] ?? '') ?></td>
                    <td><?= e((string) ($log['record_id'] ?? '')) ?></td>
                    <td><?= e($log['ip_address'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
