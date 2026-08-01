<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Redirect already-authenticated users
if (auth_check()) {
    redirect('index.php');
}

// -----------------------------------------------------------------------
// Rate limiting: max 8 attempts per IP per 15 minutes, file-backed
// -----------------------------------------------------------------------
$rateLimitFile    = app_base_path('storage/logs/login_attempts.json');
$rateLimitWindow  = 900;   // 15 minutes in seconds
$rateLimitMax     = 8;
$clientIp         = client_ip();
$now              = time();
$rateLimited      = false;

if (file_exists($rateLimitFile)) {
    $attempts = json_decode((string) file_get_contents($rateLimitFile), true) ?? [];
} else {
    $attempts = [];
}

// Purge expired entries
$attempts = array_filter($attempts, static fn($a) => ($a['time'] ?? 0) > $now - $rateLimitWindow);

$ipAttempts = array_filter($attempts, static fn($a) => ($a['ip'] ?? '') === $clientIp);

if (count($ipAttempts) >= $rateLimitMax) {
    $rateLimited = true;
}

// -----------------------------------------------------------------------
// Handle POST
// -----------------------------------------------------------------------
$errors = [];

if (is_post() && !$rateLimited) {
    require_csrf();

    $email    = input('email', '');
    $password = input('password', '');

    if ($email === '') {
        $errors[] = 'Email address is required.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if ($errors === []) {
        if (auth_attempt((string) $email, (string) $password)) {
            // Successful login — consume & re-save attempts without this IP record
            $attempts = array_values(array_filter($attempts, static fn($a) => ($a['ip'] ?? '') !== $clientIp));
            @file_put_contents($rateLimitFile, json_encode(array_values($attempts)), LOCK_EX);

            redirect('index.php');
        } else {
            // Record failed attempt
            $attempts[] = ['ip' => $clientIp, 'time' => $now];
            @file_put_contents($rateLimitFile, json_encode(array_values($attempts)), LOCK_EX);

            $errors[] = 'Invalid email address or password.';
        }
    }
}

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login &mdash; <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <style>
        body {
            background: linear-gradient(135deg, var(--iahma-navy) 0%, var(--iahma-slate) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }
        .login-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
            overflow: hidden;
        }
        .login-header {
            background: var(--iahma-navy);
            color: #fff;
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }
        .login-header .brand-icon {
            width: 56px;
            height: 56px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 0.75rem;
        }
        .login-header h1 {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            margin: 0;
            text-transform: uppercase;
        }
        .login-header p {
            font-size: 0.82rem;
            opacity: 0.75;
            margin: 0.25rem 0 0;
        }
        .login-body {
            padding: 1.75rem 2rem;
        }
        .login-footer {
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 0.9rem 2rem;
            text-align: center;
            font-size: 0.78rem;
            color: #6c757d;
        }
        .form-floating > label {
            font-size: 0.85rem;
        }
        .btn-login {
            background: var(--iahma-navy);
            border-color: var(--iahma-navy);
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.03em;
            padding: 0.65rem;
        }
        .btn-login:hover {
            background: var(--iahma-slate);
            border-color: var(--iahma-slate);
            color: #fff;
        }
        .input-group-text {
            background: #f0f2f5;
            border-right: none;
            color: #6c757d;
        }
        .input-group .form-control {
            border-left: none;
        }
        .rate-limit-badge {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.83rem;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="brand-icon">
                <i class="bi bi-reception-4"></i>
            </div>
            <h1><?= e(APP_NAME) ?></h1>
            <p>Progression Tracker &bull; Admin Portal</p>
        </div>

        <div class="login-body">

            <?php if ($flash !== null): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show py-2" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <?php if ($rateLimited): ?>
            <div class="rate-limit-badge mb-3">
                <i class="bi bi-shield-exclamation me-1 text-warning"></i>
                Too many failed attempts. Please try again in a few minutes.
            </div>
            <?php endif; ?>

            <?php foreach ($errors as $err): ?>
            <div class="alert alert-danger py-2 mb-2" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i><?= e($err) ?>
            </div>
            <?php endforeach; ?>

            <form method="POST" action="<?= url('login.php') ?>" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-muted">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input
                            type="email"
                            class="form-control<?= $errors !== [] ? ' is-invalid' : '' ?>"
                            id="email"
                            name="email"
                            value="<?= e((string) old('email', input('email', ''))) ?>"
                            placeholder="you@example.com"
                            autocomplete="email"
                            required
                            <?= $rateLimited ? 'disabled' : '' ?>
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input
                            type="password"
                            class="form-control<?= $errors !== [] ? ' is-invalid' : '' ?>"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                            <?= $rateLimited ? 'disabled' : '' ?>
                        >
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="togglePassword"
                            tabindex="-1"
                            aria-label="Toggle password visibility"
                        ><i class="bi bi-eye" id="eyeIcon"></i></button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="btn btn-login w-100"
                    <?= $rateLimited ? 'disabled' : '' ?>
                >
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                </button>
            </form>
        </div>

        <div class="login-footer">
            &copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.
        </div>
    </div>
</div>

<script src="<?= asset('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script>
(function () {
    var toggleBtn = document.getElementById('togglePassword');
    var pwField   = document.getElementById('password');
    var eyeIcon   = document.getElementById('eyeIcon');
    if (toggleBtn && pwField) {
        toggleBtn.addEventListener('click', function () {
            var visible = pwField.type === 'text';
            pwField.type = visible ? 'password' : 'text';
            eyeIcon.className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
        });
    }
})();
</script>
</body>
</html>
