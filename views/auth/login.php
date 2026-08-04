<div class="card auth-card shadow border-0">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <div class="mb-2"><i class="fa-solid fa-satellite-dish fa-2x text-primary"></i></div>
            <h1 class="h4 mb-1">LCO Management System</h1>
            <p class="text-muted mb-0">Sign in to continue</p>
        </div>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($msg = flash('success')): ?>
            <div class="alert alert-success"><?= e($msg) ?></div>
        <?php endif; ?>
        <form method="post" action="<?= e(base_url('login')) ?>" class="js-once">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label required">Username or email</label>
                <input type="text" name="login" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label required">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>
        <div class="text-center mt-3">
            <a href="<?= e(base_url('forgot-password')) ?>">Forgot password?</a>
        </div>
    </div>
</div>
