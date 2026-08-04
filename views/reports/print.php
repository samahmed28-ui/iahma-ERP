<?php
$rows = $rows ?? [];
$filters = $filters ?? [];
?>
<div class="mb-3 border-bottom pb-2">
    <div class="text-muted small"><?= e(setting('app_name', 'LCO Management System')) ?></div>
    <h1 class="mb-1"><?= e($title ?? 'Report') ?></h1>
    <div class="small text-muted">Generated <?= e(format_datetime(now())) ?> · <?= e((string) count($rows)) ?> rows</div>
</div>

<?php if (!$rows): ?>
<p>No records.</p>
<?php else: ?>
<table class="table table-sm table-bordered">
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
