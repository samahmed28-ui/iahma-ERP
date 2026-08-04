<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;

final class AuditController
{
    public function index(): void
    {
        AuthMiddleware::handle('audit.view');
        $action = trim((string) input('action', ''));
        $module = trim((string) input('module', ''));
        $sql = 'SELECT a.*, u.full_name, u.username
                FROM activity_logs a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE 1=1';
        $params = [];
        if ($action !== '') {
            $sql .= ' AND a.action LIKE :action';
            $params['action'] = '%' . $action . '%';
        }
        if ($module !== '') {
            $sql .= ' AND a.module = :module';
            $params['module'] = $module;
        }
        $sql .= ' ORDER BY a.id DESC LIMIT 500';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        view('audit/index', [
            'title' => 'Activity Logs',
            'logs' => $stmt->fetchAll(),
            'filters' => ['action' => $action, 'module' => $module],
        ]);
    }
}
