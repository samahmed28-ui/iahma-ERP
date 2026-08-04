<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="panel">
            <div class="panel-header">Change password</div>
            <div class="panel-body">
                <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
                <form method="post" action="<?= e(base_url('change-password')) ?>" class="js-once">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label required">Current password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">New password</label>
                        <input type="password" name="new_password" class="form-control" minlength="8" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Confirm new password</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="8" required>
                    </div>
                    <button class="btn btn-primary" type="submit">Update password</button>
                </form>
            </div>
        </div>
    </div>
</div>
