<?php
declare(strict_types=1);

$pageTitle = 'My Profile';
include('authentication.php');

$authUser = auth_user();
$userId   = (int) ($authUser['user_id'] ?? 0);
$errors   = [];
$success  = '';

// Fetch full user record
try {
    $stmt = db()->prepare(
        'SELECT id, fname, lname, email, role_as, last_login FROM `user` WHERE id = ? LIMIT 1'
    );
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
} catch (\Throwable $e) {
    $user = null;
}

$roleLabels = [
    '1' => 'Link Operations',
    '2' => 'Finance',
    '3' => 'Analytics / Reports',
];

// ---------------------------------------------------------------------------
// Handle password change POST
// ---------------------------------------------------------------------------
if (is_post()) {
    require_csrf();

    $currentPw = (string) ($_POST['current_password'] ?? '');
    $newPw     = (string) ($_POST['new_password']     ?? '');
    $confirmPw = (string) ($_POST['confirm_password'] ?? '');

    if ($currentPw === '') {
        $errors[] = 'Current password is required.';
    }
    if (strlen($newPw) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    }
    if ($newPw !== $confirmPw) {
        $errors[] = 'New password and confirmation do not match.';
    }

    if (empty($errors) && $user) {
        // Verify current password
        try {
            $stmtPw = db()->prepare('SELECT password FROM `user` WHERE id = ? LIMIT 1');
            $stmtPw->execute([$userId]);
            $row = $stmtPw->fetch();
            $hash = (string) ($row['password'] ?? '');

            $isHashed = str_starts_with($hash, '$2y$')
                     || str_starts_with($hash, '$2a$')
                     || str_starts_with($hash, '$argon2');

            $verified = $isHashed
                ? password_verify($currentPw, $hash)
                : ($hash === $currentPw);

            if (!$verified) {
                $errors[] = 'Current password is incorrect.';
            }
        } catch (\Throwable $e) {
            $errors[] = 'Unable to verify current password. Please try again.';
            app_log('profile password verify error: ' . $e->getMessage());
        }
    }

    if (empty($errors)) {
        // Set new password
        try {
            $newHash = password_hash($newPw, PASSWORD_DEFAULT);
            db()->prepare('UPDATE `user` SET password = ? WHERE id = ?')
               ->execute([$newHash, $userId]);

            audit_log('password_change', 'user', (string) $userId);
            flash_set('success', 'Your password has been updated successfully.');
            redirect('profile.php');
        } catch (\Throwable $e) {
            $errors[] = 'Failed to update password. Please try again.';
            app_log('profile password update error: ' . $e->getMessage());
        }
    }
}

include('includes/header.php');
?>
<div class="container-fluid px-4">

    <div class="page-header mt-4">
        <h4><i class="bi bi-person-circle me-2"></i><?= e($pageTitle) ?></h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>

    <?php flash_render(); ?>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Profile Info Card -->
        <div class="col-12 col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person me-2"></i>Account Information
                </div>
                <div class="card-body">

                    <?php if ($user): ?>

                    <!-- Avatar circle -->
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                             style="width:80px;height:80px;background:var(--iahma-accent-blue);color:#fff;font-size:2rem;font-weight:700">
                            <?= strtoupper(substr((string) ($user['fname'] ?? 'U'), 0, 1)) ?>
                        </div>
                        <div class="mt-2 fw-600">
                            <?= e(trim(((string) ($user['fname'] ?? '')) . ' ' . ((string) ($user['lname'] ?? '')))) ?>
                        </div>
                        <div class="text-muted small"><?= e((string) ($user['email'] ?? '')) ?></div>
                    </div>

                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th style="width:35%">First Name</th>
                                <td><?= e((string) ($user['fname'] ?? '')) ?></td>
                            </tr>
                            <tr>
                                <th>Last Name</th>
                                <td><?= e((string) ($user['lname'] ?? '')) ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= e((string) ($user['email'] ?? '')) ?></td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td>
                                    <?php
                                    $roleKey   = (string) ($user['role_as'] ?? '');
                                    $roleLabel = $roleLabels[$roleKey] ?? 'Unknown';
                                    ?>
                                    <span class="badge badge-active"><?= e($roleLabel) ?></span>
                                    <small class="text-muted ms-1">(Role <?= e($roleKey) ?>)</small>
                                </td>
                            </tr>
                            <?php if (!empty($user['last_login'])): ?>
                            <tr>
                                <th>Last Login</th>
                                <td>
                                    <?= e(format_date((string) $user['last_login'], 'd M Y H:i')) ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <?php else: ?>
                    <div class="alert alert-warning">Could not load user information.</div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-shield-lock me-2"></i>Change Password
                </div>
                <div class="card-body">

                    <form method="POST" action="<?= url('profile.php') ?>" autocomplete="off" novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label class="form-label" for="current_password">Current Password</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    id="current_password"
                                    name="current_password"
                                    class="form-control"
                                    autocomplete="current-password"
                                    required
                                >
                                <button class="btn btn-outline-secondary toggle-pw" type="button"
                                        data-target="current_password" aria-label="Show/hide password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="new_password">New Password</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    id="new_password"
                                    name="new_password"
                                    class="form-control"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >
                                <button class="btn btn-outline-secondary toggle-pw" type="button"
                                        data-target="new_password" aria-label="Show/hide password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimum 8 characters.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="confirm_password">Confirm New Password</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    id="confirm_password"
                                    name="confirm_password"
                                    class="form-control"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required
                                >
                                <button class="btn btn-outline-secondary toggle-pw" type="button"
                                        data-target="confirm_password" aria-label="Show/hide password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Update Password
                            </button>
                            <a href="<?= url('index.php') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>

                    </form>

                </div>
            </div>

            <!-- Password requirements hint -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="mb-2 text-navy"><i class="bi bi-info-circle me-1"></i>Password Requirements</h6>
                    <ul class="mb-0 small text-muted ps-3">
                        <li>At least <strong>8 characters</strong> long</li>
                        <li>Avoid using your name or email</li>
                        <li>Use a mix of letters, numbers, and symbols for stronger security</li>
                    </ul>
                </div>
            </div>
        </div>

    </div><!-- /row -->

</div>

<?php
$extraScripts = <<<'HTML'
<script>
document.querySelectorAll('.toggle-pw').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var targetId = this.getAttribute('data-target');
        var input    = document.getElementById(targetId);
        if (!input) return;
        var isText = input.type === 'text';
        input.type = isText ? 'password' : 'text';
        this.querySelector('i').className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
});
</script>
HTML;

include('includes/footer.php');
include('includes/scripts.php');
?>
