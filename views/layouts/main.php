<?php
$user = auth()->user();
$appName = setting('app_name', config('app.name', 'LCO Management System'));
$current = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '', '/');
$basePath = trim(parse_url((string) config('app.base_url'), PHP_URL_PATH) ?: '', '/');
if ($basePath && str_starts_with($current, $basePath)) {
    $current = trim(substr($current, strlen($basePath)), '/');
}
function nav_active(string $prefix, string $current): string {
    return $current === $prefix || str_starts_with($current, $prefix . '/') ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="base-url" content="<?= e(base_url()) ?>">
    <title><?= e($title ?? 'Dashboard') ?> | <?= e($appName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/jquery.dataTables.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/dataTables.bootstrap5.min.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
<div class="app-shell">
    <aside class="sidebar" id="appSidebar">
        <div class="brand">
            <i class="fa-solid fa-satellite-dish me-2"></i><?= e($appName) ?>
        </div>
        <nav class="nav flex-column py-2">
            <div class="nav-section">Main</div>
            <?php if (can('dashboard.view')): ?>
            <a class="nav-link <?= nav_active('dashboard', $current) ?>" href="<?= e(base_url('dashboard')) ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <?php endif; ?>
            <?php if (can('lco.view')): ?>
            <a class="nav-link <?= nav_active('lcos', $current) ?>" href="<?= e(base_url('lcos')) ?>"><i class="fa-solid fa-building"></i> LCOs</a>
            <?php endif; ?>
            <?php if (can('lco.create')): ?>
            <a class="nav-link <?= nav_active('lcos/quick-add', $current) ?>" href="<?= e(base_url('lcos/quick-add')) ?>"><i class="fa-solid fa-phone-volume"></i> Quick Add (First Call)</a>
            <a class="nav-link <?= nav_active('lcos/full-create', $current) ?>" href="<?= e(base_url('lcos/full-create')) ?>"><i class="fa-solid fa-file-circle-plus"></i> Full LCO Form</a>
            <?php endif; ?>
            <?php if (can('followup.manage')): ?>
            <a class="nav-link <?= nav_active('followups', $current) ?>" href="<?= e(base_url('followups')) ?>"><i class="fa-solid fa-phone"></i> Follow-ups</a>
            <?php endif; ?>

            <div class="nav-section">Data</div>
            <?php if (can('report.view')): ?>
            <a class="nav-link <?= nav_active('reports', $current) ?>" href="<?= e(base_url('reports')) ?>"><i class="fa-solid fa-chart-column"></i> Reports</a>
            <?php endif; ?>
            <?php if (can('import.run')): ?>
            <a class="nav-link <?= nav_active('import', $current) ?>" href="<?= e(base_url('import')) ?>"><i class="fa-solid fa-file-csv"></i> CSV Import</a>
            <?php endif; ?>
            <?php if (can('master.manage') || can('service_area.manage')): ?>
            <a class="nav-link <?= nav_active('masters', $current) ?>" href="<?= e(base_url('masters')) ?>"><i class="fa-solid fa-database"></i> Masters</a>
            <?php endif; ?>

            <div class="nav-section">Administration</div>
            <?php if (can('user.manage')): ?>
            <a class="nav-link <?= nav_active('users', $current) ?>" href="<?= e(base_url('users')) ?>"><i class="fa-solid fa-users"></i> Users</a>
            <?php endif; ?>
            <?php if (can('audit.view')): ?>
            <a class="nav-link <?= nav_active('audit', $current) ?>" href="<?= e(base_url('audit')) ?>"><i class="fa-solid fa-clipboard-list"></i> Activity Logs</a>
            <?php endif; ?>
            <?php if (can('backup.manage')): ?>
            <a class="nav-link <?= nav_active('backup', $current) ?>" href="<?= e(base_url('backup')) ?>"><i class="fa-solid fa-hard-drive"></i> Backup</a>
            <?php endif; ?>
            <?php if (can('settings.manage')): ?>
            <a class="nav-link <?= nav_active('settings', $current) ?>" href="<?= e(base_url('settings')) ?>"><i class="fa-solid fa-gear"></i> Settings</a>
            <?php endif; ?>
        </nav>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= e(base_url('dashboard')) ?>">Home</a></li>
                        <li class="breadcrumb-item active"><?= e($title ?? '') ?></li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold"><?= e($user['full_name'] ?? '') ?></div>
                    <small class="text-muted"><?= e($user['role_name'] ?? '') ?></small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">Account</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= e(base_url('change-password')) ?>">Change password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= e(base_url('logout')) ?>">Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content">
            <?php if ($msg = flash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if ($msg = flash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if ($msg = flash('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show"><?= e($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?= $content ?>
        </main>
    </div>
</div>

<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-border text-primary" role="status"></div>
</div>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="appToast" class="toast" role="alert"><div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button></div></div>
</div>

<script src="<?= e(asset('js/jquery-3.7.1.min.js')) ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= e(asset('js/jquery.dataTables.min.js')) ?>"></script>
<script src="<?= e(asset('js/dataTables.bootstrap5.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php if (!empty($pageScripts)): ?>
<script><?= $pageScripts ?></script>
<?php endif; ?>
</body>
</html>
