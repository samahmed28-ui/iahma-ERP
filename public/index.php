<?php
declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap/app.php';

use App\Services\Router;
use App\Services\Session;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\LcoController;
use App\Controllers\ApiController;
use App\Controllers\DocumentController;
use App\Controllers\InteractionController;
use App\Controllers\FollowupController;
use App\Controllers\ReportController;
use App\Controllers\UserController;
use App\Controllers\SettingsController;
use App\Controllers\MasterController;
use App\Controllers\ImportController;
use App\Controllers\BackupController;
use App\Controllers\AuditController;

Session::start();

// Redirect to installer if not installed
$lockFile = ROOT_PATH . '/.installed';
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (!is_file($lockFile) && !str_contains($uriPath, 'install.php')) {
    $installUrl = rtrim(str_replace('/public', '', (string) config('app.base_url')), '/') . '/install.php';
    // Prefer relative install in project root via public sibling
    header('Location: ../install.php');
    exit;
}

$router = new Router();

$router->get('/', fn() => redirect('dashboard'));
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/forgot-password', [AuthController::class, 'forgotForm']);
$router->post('/forgot-password', [AuthController::class, 'forgot']);
$router->get('/change-password', [AuthController::class, 'changePasswordForm']);
$router->post('/change-password', [AuthController::class, 'changePassword']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/lcos', [LcoController::class, 'index']);
$router->get('/lcos/create', [LcoController::class, 'create']);
$router->get('/lcos/quick-add', [LcoController::class, 'quickAdd']);
$router->post('/lcos/quick-store', [LcoController::class, 'storeQuick']);
$router->get('/lcos/full-create', [LcoController::class, 'createFullForm']);
$router->post('/lcos/store', [LcoController::class, 'store']);
$router->get('/lcos/view/{id}', [LcoController::class, 'show']);
$router->get('/lcos/edit/{id}', [LcoController::class, 'edit']);
$router->post('/lcos/update/{id}', [LcoController::class, 'update']);
$router->get('/lcos/print/{id}', [LcoController::class, 'printProfile']);
$router->post('/lcos/status/{id}', [LcoController::class, 'changeStatus']);
$router->post('/lcos/archive/{id}', [LcoController::class, 'archive']);
$router->post('/lcos/restore/{id}', [LcoController::class, 'restore']);
$router->post('/lcos/purge/{id}', [LcoController::class, 'purge']);
$router->get('/api/lcos/duplicates', [LcoController::class, 'checkDuplicates']);

$router->get('/api/districts', [ApiController::class, 'districts']);
$router->get('/api/cities', [ApiController::class, 'cities']);
$router->get('/api/service-areas', [ApiController::class, 'serviceAreaSearch']);
$router->post('/api/service-areas', [ApiController::class, 'createServiceArea']);
$router->get('/api/pincodes', [ApiController::class, 'pincodeSearch']);
$router->get('/api/lcos/live-search', [ApiController::class, 'liveLcoSearch']);

$router->post('/documents/upload', [DocumentController::class, 'upload']);
$router->post('/documents/verify/{id}', [DocumentController::class, 'verify']);
$router->post('/documents/delete/{id}', [DocumentController::class, 'delete']);
$router->get('/documents/download/{id}', [DocumentController::class, 'download']);

$router->post('/interactions/store', [InteractionController::class, 'store']);
$router->get('/followups', [FollowupController::class, 'index']);
$router->post('/followups/store', [FollowupController::class, 'store']);
$router->post('/followups/complete/{id}', [FollowupController::class, 'complete']);

$router->get('/reports', [ReportController::class, 'index']);
$router->get('/reports/{type}', [ReportController::class, 'run']);

$router->get('/users', [UserController::class, 'index']);
$router->get('/users/create', [UserController::class, 'create']);
$router->post('/users/store', [UserController::class, 'store']);
$router->get('/users/edit/{id}', [UserController::class, 'edit']);
$router->post('/users/update/{id}', [UserController::class, 'update']);
$router->post('/users/deactivate/{id}', [UserController::class, 'deactivate']);

$router->get('/settings', [SettingsController::class, 'index']);
$router->post('/settings', [SettingsController::class, 'save']);

$router->get('/masters', [MasterController::class, 'index']);
$router->post('/masters/states', [MasterController::class, 'storeState']);
$router->post('/masters/districts', [MasterController::class, 'storeDistrict']);
$router->post('/masters/cities', [MasterController::class, 'storeCity']);
$router->post('/masters/services', [MasterController::class, 'storeService']);
$router->post('/masters/mso', [MasterController::class, 'storeMso']);
$router->post('/masters/isp', [MasterController::class, 'storeIsp']);
$router->post('/masters/service-areas', [MasterController::class, 'storeServiceArea']);
$router->post('/masters/pincodes', [MasterController::class, 'storePincode']);

$router->get('/import', [ImportController::class, 'index']);
$router->get('/import/template', [ImportController::class, 'template']);
$router->post('/import/upload', [ImportController::class, 'upload']);
$router->post('/import/confirm', [ImportController::class, 'confirm']);
$router->get('/import/failed/{id}', [ImportController::class, 'downloadFailed']);

$router->get('/backup', [BackupController::class, 'index']);
$router->post('/backup/create', [BackupController::class, 'create']);
$router->get('/backup/download/{id}', [BackupController::class, 'download']);
$router->post('/backup/restore/{id}', [BackupController::class, 'restore']);

$router->get('/audit', [AuditController::class, 'index']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
