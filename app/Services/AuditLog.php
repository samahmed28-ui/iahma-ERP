<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use Throwable;

final class AuditLog
{
    public static function write(
        string $action,
        string $module,
        ?string $recordId = null,
        mixed $oldValues = null,
        mixed $newValues = null,
        ?int $userId = null
    ): void {
        try {
            $pdo = Database::connection();
            $stmt = $pdo->prepare(
                'INSERT INTO activity_logs (user_id, action, module, record_id, old_values, new_values, ip_address, user_agent)
                 VALUES (:uid, :action, :module, :rid, :old, :new, :ip, :ua)'
            );
            $stmt->execute([
                'uid' => $userId ?? (Auth::instance()->id()),
                'action' => $action,
                'module' => $module,
                'rid' => $recordId,
                'old' => $oldValues !== null ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
                'new' => $newValues !== null ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
                'ip' => client_ip(),
                'ua' => user_agent(),
            ]);
        } catch (Throwable $e) {
            @file_put_contents(
                STORAGE_PATH . '/logs/audit-error.log',
                date('c') . ' ' . $e->getMessage() . PHP_EOL,
                FILE_APPEND
            );
        }
    }
}
