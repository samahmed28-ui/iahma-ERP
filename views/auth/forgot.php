<div class="card auth-card shadow border-0">
    <div class="card-body p-4">
        <h1 class="h4 mb-3">Forgot password</h1>
        <?php if (!empty($message)): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <p class="text-muted">Enter your account email. An administrator can complete the reset using the prepared token.</p>
        <form method="post" action="<?= e(base_url('forgot-password')) ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Submit</button>
        </form>
        <div class="text-center mt-3"><a href="<?= e(base_url('login')) ?>">Back to login</a></div>
    </div>
</div>
