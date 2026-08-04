<?php
declare(strict_types=1);

/**
 * LCO Management System - Browser Installer
 */

define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('VIEW_PATH', ROOT_PATH . '/views');
define('PUBLIC_PATH', ROOT_PATH . '/public');

$lockFile = ROOT_PATH . '/.installed';
$step = (int) ($_GET['step'] ?? 1);
$errors = [];
$messages = [];

if (is_file($lockFile) && $step < 5) {
    $step = 5;
}

function checkRequirements(): array
{
    $checks = [];
    $checks[] = ['label' => 'PHP version >= 8.2', 'ok' => version_compare(PHP_VERSION, '8.2.0', '>='), 'detail' => PHP_VERSION];
    foreach (['pdo', 'pdo_mysql', 'mbstring', 'json', 'fileinfo', 'openssl', 'session'] as $ext) {
        $checks[] = ['label' => "Extension: {$ext}", 'ok' => extension_loaded($ext), 'detail' => extension_loaded($ext) ? 'Loaded' : 'Missing'];
    }
    foreach ([STORAGE_PATH . '/logs', STORAGE_PATH . '/backups', STORAGE_PATH . '/exports', STORAGE_PATH . '/imports', PUBLIC_PATH . '/uploads'] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $checks[] = ['label' => 'Writable: ' . str_replace(ROOT_PATH . '/', '', $dir), 'ok' => is_writable($dir), 'detail' => is_writable($dir) ? 'Writable' : 'Not writable'];
    }
    return $checks;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_config') {
        $config = [
            'app' => [
                'name' => trim($_POST['app_name'] ?? 'LCO Management System'),
                'env' => 'local',
                'debug' => !empty($_POST['debug']),
                'base_url' => rtrim(trim($_POST['base_url'] ?? 'http://localhost/lco-management/public'), '/'),
                'timezone' => trim($_POST['timezone'] ?? 'Asia/Kolkata'),
                'key' => bin2hex(random_bytes(16)),
            ],
            'db' => [
                'host' => trim($_POST['db_host'] ?? '127.0.0.1'),
                'port' => (int) ($_POST['db_port'] ?? 3306),
                'name' => trim($_POST['db_name'] ?? 'lco_management'),
                'username' => trim($_POST['db_user'] ?? 'root'),
                'password' => (string) ($_POST['db_pass'] ?? ''),
                'charset' => 'utf8mb4',
            ],
            'session' => [
                'name' => 'LCOSESSID',
                'lifetime' => 7200,
            ],
            'uploads' => [
                'max_size_mb' => 5,
                'allowed_extensions' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
                'allowed_mimes' => [
                    'application/pdf', 'image/jpeg', 'image/png',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ],
            ],
        ];

        try {
            $dsn = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $config['db']['host'], $config['db']['port']);
            $pdo = new PDO($dsn, $config['db']['username'], $config['db']['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '``', $config['db']['name']) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $pdo->exec('USE `' . str_replace('`', '``', $config['db']['name']) . '`');

            $export = "<?php\nreturn " . var_export($config, true) . ";\n";
            if (file_put_contents(ROOT_PATH . '/config.local.php', $export) === false) {
                throw new RuntimeException('Unable to write config.local.php');
            }
            $_SESSION_INSTALL = $config;
            file_put_contents(STORAGE_PATH . '/logs/install-temp.json', json_encode($config));
            header('Location: install.php?step=3');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Database connection failed: ' . $e->getMessage();
            $step = 2;
        }
    }

    if ($action === 'install_db') {
        try {
            $config = require ROOT_PATH . '/config.local.php';
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $config['db']['host'],
                $config['db']['port'],
                $config['db']['name']
            );
            $pdo = new PDO($dsn, $config['db']['username'], $config['db']['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $schema = file_get_contents(ROOT_PATH . '/database/schema.sql');
            $seed = file_get_contents(ROOT_PATH . '/database/seed.sql');
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
            foreach ([$schema, $seed] as $sql) {
                // Split on semicolons carefully for our seed/schema
                $parts = preg_split('/;\s*\n/', $sql);
                foreach ($parts as $part) {
                    $part = trim($part);
                    if ($part === '' || str_starts_with($part, '--')) {
                        continue;
                    }
                    $pdo->exec($part);
                }
            }
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
            header('Location: install.php?step=4');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Schema/seed failed: ' . $e->getMessage();
            $step = 3;
        }
    }

    if ($action === 'create_admin') {
        try {
            $config = require ROOT_PATH . '/config.local.php';
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $config['db']['host'],
                $config['db']['port'],
                $config['db']['name']
            );
            $pdo = new PDO($dsn, $config['db']['username'], $config['db']['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $username = trim($_POST['username'] ?? 'superadmin');
            $email = trim($_POST['email'] ?? 'admin@example.com');
            $fullName = trim($_POST['full_name'] ?? 'Super Admin');
            $password = (string) ($_POST['password'] ?? '');
            $confirm = (string) ($_POST['password_confirm'] ?? '');

            if (strlen($password) < 8) {
                throw new RuntimeException('Password must be at least 8 characters.');
            }
            if ($password !== $confirm) {
                throw new RuntimeException('Passwords do not match.');
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (role_id, username, email, password_hash, full_name, is_active, force_password_change)
                 VALUES (1, :u, :e, :p, :n, 1, 1)
                 ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash), full_name=VALUES(full_name), force_password_change=1, is_active=1, is_deleted=0'
            );
            $stmt->execute(['u' => $username, 'e' => $email, 'p' => $hash, 'n' => $fullName]);

            $pdo->prepare(
                'INSERT INTO install_lock (id, installed_at, installed_by, app_version) VALUES (1, NOW(), :u, :v)
                 ON DUPLICATE KEY UPDATE installed_at=NOW(), installed_by=VALUES(installed_by)'
            )->execute(['u' => $username, 'v' => '1.0.0']);

            $company = trim($_POST['company_name'] ?? 'Your Organization');
            $pdo->prepare(
                'INSERT INTO application_settings (setting_key, setting_value, setting_group)
                 VALUES ("company_name", :v, "general")
                 ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)'
            )->execute(['v' => $company]);

            file_put_contents($lockFile, date('c') . " installed by {$username}\n");
            header('Location: install.php?step=5');
            exit;
        } catch (Throwable $e) {
            $errors[] = $e->getMessage();
            $step = 4;
        }
    }
}

$checks = checkRequirements();
$allOk = !in_array(false, array_column($checks, 'ok'), true);
$existingConfig = is_file(ROOT_PATH . '/config.local.php') ? require ROOT_PATH . '/config.local.php' : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Install - LCO Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0b3d5c 0%, #1a6aa2 50%, #e9f2f8 100%); min-height: 100vh; }
        .install-card { max-width: 820px; margin: 2rem auto; }
        .step-badge { width: 32px; height: 32px; border-radius: 50%; display:inline-flex; align-items:center; justify-content:center; }
    </style>
</head>
<body>
<div class="container install-card">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white py-3">
            <h1 class="h4 mb-0">LCO Management System — Installation</h1>
        </div>
        <div class="card-body p-4">
            <div class="d-flex gap-2 mb-4 flex-wrap">
                <?php foreach ([1=>'Requirements',2=>'Configuration',3=>'Database',4=>'Admin',5=>'Done'] as $n=>$label): ?>
                    <span class="badge <?= $step >= $n ? 'bg-primary' : 'bg-secondary' ?>"><?= $n ?>. <?= $label ?></span>
                <?php endforeach; ?>
            </div>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>

            <?php if ($step === 1): ?>
                <h2 class="h5">Step 1 — Environment checks</h2>
                <table class="table table-sm">
                    <?php foreach ($checks as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['label']) ?></td>
                            <td><span class="badge <?= $c['ok'] ? 'bg-success' : 'bg-danger' ?>"><?= $c['ok'] ? 'OK' : 'Fail' ?></span></td>
                            <td class="text-muted"><?= htmlspecialchars($c['detail']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <?php if ($allOk): ?>
                    <a class="btn btn-primary" href="?step=2">Continue</a>
                <?php else: ?>
                    <div class="alert alert-warning">Fix failed checks before continuing.</div>
                <?php endif; ?>

            <?php elseif ($step === 2): ?>
                <h2 class="h5">Step 2 — Configuration</h2>
                <form method="post">
                    <input type="hidden" name="action" value="save_config">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Application name</label>
                            <input class="form-control" name="app_name" value="LCO Management System" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Base URL</label>
                            <input class="form-control" name="base_url" value="http://localhost/lco-management/public" required>
                            <div class="form-text">Example: http://localhost/lco-management/public</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">DB Host</label>
                            <input class="form-control" name="db_host" value="<?= htmlspecialchars($existingConfig['db']['host'] ?? '127.0.0.1') ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Port</label>
                            <input class="form-control" name="db_port" value="<?= htmlspecialchars((string)($existingConfig['db']['port'] ?? '3306')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Database name</label>
                            <input class="form-control" name="db_name" value="<?= htmlspecialchars($existingConfig['db']['name'] ?? 'lco_management') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">DB Username</label>
                            <input class="form-control" name="db_user" value="<?= htmlspecialchars($existingConfig['db']['username'] ?? 'root') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">DB Password</label>
                            <input class="form-control" type="password" name="db_pass" value="">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone</label>
                            <input class="form-control" name="timezone" value="Asia/Kolkata">
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="debug" value="1" id="debug" checked>
                                <label class="form-check-label" for="debug">Enable debug mode (local only)</label>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3" type="submit">Test connection &amp; save</button>
                </form>

            <?php elseif ($step === 3): ?>
                <h2 class="h5">Step 3 — Create tables &amp; seed data</h2>
                <p>This will create all database tables and insert master seed data (states, roles, permissions, services, etc.).</p>
                <form method="post">
                    <input type="hidden" name="action" value="install_db">
                    <button class="btn btn-primary" type="submit">Install database</button>
                </form>

            <?php elseif ($step === 4): ?>
                <h2 class="h5">Step 4 — Create Super Admin</h2>
                <div class="alert alert-warning">Change this password immediately after first login.</div>
                <form method="post">
                    <input type="hidden" name="action" value="create_admin">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full name</label>
                            <input class="form-control" name="full_name" value="Super Admin" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Organization name</label>
                            <input class="form-control" name="company_name" value="Your Organization" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input class="form-control" name="username" value="superadmin" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email" name="email" value="admin@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input class="form-control" type="password" name="password" required minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm password</label>
                            <input class="form-control" type="password" name="password_confirm" required minlength="8">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3" type="submit">Create admin &amp; finish</button>
                </form>

            <?php else: ?>
                <h2 class="h5 text-success">Installation complete</h2>
                <p>The installer is locked. For security, keep <code>.installed</code> in place and restrict access to <code>install.php</code>.</p>
                <?php
                $base = is_file(ROOT_PATH . '/config.local.php') ? (require ROOT_PATH . '/config.local.php')['app']['base_url'] : 'public/';
                ?>
                <a class="btn btn-success" href="<?= htmlspecialchars(rtrim($base, '/') . '/login') ?>">Go to Login</a>
                <div class="alert alert-info mt-3 mb-0">
                    <strong>Important:</strong> Log in and change the Super Admin password immediately.
                    Default demo password (if you used installer defaults) should never remain in production.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
