<?php $backups = $backups ?? []; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Backup & restore</h1>
        <p class="text-muted mb-0">Create database backups and restore from a previous snapshot</p>
    </div>
</div>

<div class="panel mb-3">
    <div class="panel-header">Create backup</div>
    <div class="panel-body">
        <form method="post" action="<?= e(base_url('backup/create')) ?>" class="js-once row g-2 align-items-end">
            <?= csrf_field() ?>
            <div class="col-md-8">
                <label class="form-label">Notes (optional)</label>
                <input type="text" name="notes" class="form-control" placeholder="Reason or label for this backup">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary w-100" type="submit"><i class="fa-solid fa-hard-drive me-1"></i>Create backup now</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-header">Existing backups</div>
    <div class="panel-body table-responsive p-0">
        <?php if (!$backups): ?>
            <div class="empty-state">No backups yet.</div>
        <?php else: ?>
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>File</th>
                    <th>Size</th>
                    <th>Created</th>
                    <th>By</th>
                    <th>Notes</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($backups as $b): ?>
                <tr>
                    <td class="fw-semibold"><?= e($b['filename']) ?></td>
                    <td><?= e(number_format(((int) ($b['file_size'] ?? 0)) / 1024, 1)) ?> KB</td>
                    <td><?= e(format_datetime($b['created_at'] ?? null)) ?></td>
                    <td><?= e($b['full_name'] ?? '') ?></td>
                    <td><?= e($b['notes'] ?? '') ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('backup/download/' . $b['id'])) ?>"><i class="fa-solid fa-download"></i></a>
                        <?php if (can('backup.restore') && auth()->isSuperAdmin()): ?>
                        <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#restore-<?= e((string) $b['id']) ?>">Restore</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if (can('backup.restore') && auth()->isSuperAdmin()): ?>
                <tr class="collapse" id="restore-<?= e((string) $b['id']) ?>">
                    <td colspan="6" class="bg-light">
                        <form method="post" action="<?= e(base_url('backup/restore/' . $b['id'])) ?>" class="js-once border border-danger rounded p-3">
                            <?= csrf_field() ?>
                            <div class="alert alert-danger mb-3">
                                Restoring will overwrite the current database with <strong><?= e($b['filename']) ?></strong>. This cannot be undone. Type the confirmation words exactly.
                            </div>
                            <div class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label required">Type RESTORE</label>
                                    <input type="text" name="confirm_restore" class="form-control" required autocomplete="off">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Type YES</label>
                                    <input type="text" name="confirm_restore_2" class="form-control" required autocomplete="off">
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-danger w-100" type="submit" onclick="return confirm('Final confirmation: restore this backup now?');">Confirm restore</button>
                                </div>
                            </div>
                        </form>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
