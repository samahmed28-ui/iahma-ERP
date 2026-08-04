<?php
$isEdit = !empty($user);
$action = $isEdit ? base_url('users/update/' . (int) $user['id']) : base_url('users/store');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0"><?= e($isEdit ? 'Edit user' : 'Add user') ?></h1>
        <p class="text-muted mb-0"><?= $isEdit ? e($user['username'] ?? '') : 'Create a new system user' ?></p>
    </div>
    <a href="<?= e(base_url('users')) ?>" class="btn btn-outline-secondary">Back</a>
</div>

<div class="panel">
    <div class="panel-body">
        <form method="post" action="<?= e($action) ?>" class="js-once row g-3">
            <?= csrf_field() ?>
            <div class="col-md-6">
                <label class="form-label required">Full name</label>
                <input type="text" name="full_name" class="form-control" required value="<?= e((string) ($user['full_name'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label required">Username</label>
                <input type="text" name="username" class="form-control" required value="<?= e((string) ($user['username'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label required">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= e((string) ($user['email'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Mobile</label>
                <input type="text" name="mobile" class="form-control" value="<?= e((string) ($user['mobile'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label required">Role</label>
                <select name="role_id" class="form-select" required>
                    <option value="">Select role</option>
                    <?php foreach ($roles as $role): ?>
                        <?php if (($role['slug'] ?? '') === 'super_admin' && !auth()->isSuperAdmin()) continue; ?>
                        <option value="<?= e((string) $role['id']) ?>" <?= (string) ($user['role_id'] ?? '') === (string) $role['id'] ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label<?= $isEdit ? '' : ' required' ?>">Password<?= $isEdit ? ' <small class="text-muted">(leave blank to keep)</small>' : '' ?></label>
                <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?> minlength="8" autocomplete="new-password">
            </div>
            <div class="col-md-6">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?= ($isEdit ? !empty($user['is_active']) : true) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="force_password_change" value="1" id="force_password_change" <?= !empty($user['force_password_change']) || !$isEdit ? 'checked' : '' ?>>
                    <label class="form-check-label" for="force_password_change">Force password change on next login</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i><?= e($isEdit ? 'Update user' : 'Create user') ?></button>
            </div>
        </form>
    </div>
</div>
