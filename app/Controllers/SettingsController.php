<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;
use App\Services\FileUpload;
use App\Services\Settings;

final class SettingsController
{
    public function index(): void
    {
        AuthMiddleware::handle('settings.manage');
        view('settings/index', [
            'title' => 'Application Settings',
            'settings' => Settings::all(),
        ]);
    }

    public function save(): void
    {
        AuthMiddleware::handle('settings.manage');
        Csrf::requireValid();
        $keys = [
            'app_name', 'company_name', 'company_address', 'company_phone', 'company_email',
            'date_format', 'timezone', 'lco_code_prefix', 'records_per_page', 'upload_max_size_mb',
            'document_expiry_alert_days', 'session_timeout_minutes', 'enable_registration_fields',
            'enable_subscriber_fields', 'enable_bank_fields', 'viewer_can_export',
        ];
        $uid = Auth::instance()->id();
        foreach ($keys as $key) {
            if (isset($_POST[$key])) {
                Settings::set($key, (string) $_POST[$key], 'general', $uid);
            }
        }
        if (!empty($_FILES['app_logo']['name'])) {
            try {
                $stored = FileUpload::store($_FILES['app_logo'], 'logos');
                Settings::set('app_logo', $stored['file_path'], 'general', $uid);
            } catch (\Throwable $e) {
                flash('error', $e->getMessage());
                redirect('settings');
            }
        }
        Settings::refresh();
        AuditLog::write('settings_change', 'settings');
        flash('success', 'Settings saved.');
        redirect('settings');
    }
}
