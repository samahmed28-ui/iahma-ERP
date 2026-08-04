<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Config\Config;
use App\Middleware\AuthMiddleware;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;

final class BackupController
{
    public function index(): void
    {
        AuthMiddleware::handle('backup.manage');
        $rows = db()->query(
            'SELECT b.*, u.full_name FROM backups b LEFT JOIN users u ON u.id=b.created_by ORDER BY b.id DESC'
        )->fetchAll();
        view('backup/index', ['title' => 'Backup & Restore', 'backups' => $rows]);
    }

    public function create(): void
    {
        AuthMiddleware::handle('backup.manage');
        Csrf::requireValid();

        $host = Config::get('db.host');
        $port = Config::get('db.port');
        $name = Config::get('db.name');
        $user = Config::get('db.username');
        $pass = Config::get('db.password');
        $filename = 'backup_' . date('Ymd_His') . '.sql';
        $path = STORAGE_PATH . '/backups/' . $filename;

        $cmd = sprintf(
            'mysqldump --host=%s --port=%s --user=%s %s %s > %s 2>&1',
            escapeshellarg((string) $host),
            escapeshellarg((string) $port),
            escapeshellarg((string) $user),
            $pass !== '' ? '--password=' . escapeshellarg((string) $pass) : '',
            escapeshellarg((string) $name),
            escapeshellarg($path)
        );
        // Avoid exposing password in process list when empty password works for local
        if ($pass === '') {
            $cmd = sprintf(
                'mysqldump -h%s -P%s -u%s %s > %s 2>&1',
                escapeshellarg((string) $host),
                escapeshellarg((string) $port),
                escapeshellarg((string) $user),
                escapeshellarg((string) $name),
                escapeshellarg($path)
            );
        }

        exec($cmd, $output, $code);
        if ($code !== 0 || !is_file($path) || filesize($path) < 10) {
            // Fallback PHP dump
            $this->phpDump($path);
        }

        $size = is_file($path) ? filesize($path) : 0;
        db()->prepare(
            'INSERT INTO backups (filename, file_path, file_size, created_by, notes) VALUES (:f,:p,:s,:u,:n)'
        )->execute([
            'f' => $filename,
            'p' => $filename,
            's' => $size,
            'u' => Auth::instance()->id(),
            'n' => trim((string) input('notes', '')) ?: null,
        ]);
        AuditLog::write('backup_create', 'backup', null, null, ['file' => $filename]);
        flash('success', 'Backup created: ' . $filename);
        redirect('backup');
    }

    public function download(string $id): void
    {
        AuthMiddleware::handle('backup.manage');
        $stmt = db()->prepare('SELECT * FROM backups WHERE id=:id');
        $stmt->execute(['id' => (int) $id]);
        $row = $stmt->fetch();
        if (!$row) {
            abort(404);
        }
        $path = STORAGE_PATH . '/backups/' . $row['filename'];
        if (!is_file($path)) {
            abort(404);
        }
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $row['filename'] . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function restore(string $id): void
    {
        AuthMiddleware::handle('backup.restore');
        Csrf::requireValid();
        if (!Auth::instance()->isSuperAdmin()) {
            abort(403);
        }
        if (input('confirm_restore') !== 'RESTORE') {
            flash('error', 'Type RESTORE in the confirmation box to proceed.');
            redirect('backup');
        }
        if (input('confirm_restore_2') !== 'YES') {
            flash('error', 'Second confirmation required.');
            redirect('backup');
        }

        $stmt = db()->prepare('SELECT * FROM backups WHERE id=:id');
        $stmt->execute(['id' => (int) $id]);
        $row = $stmt->fetch();
        if (!$row) {
            abort(404);
        }
        $path = STORAGE_PATH . '/backups/' . $row['filename'];
        if (!is_file($path)) {
            abort(404, 'Backup file missing.');
        }

        $sql = file_get_contents($path);
        if ($sql === false || $sql === '') {
            flash('error', 'Backup file is empty.');
            redirect('backup');
        }

        try {
            db()->exec('SET FOREIGN_KEY_CHECKS=0');
            foreach ($this->splitSql($sql) as $statement) {
                if (trim($statement) !== '') {
                    db()->exec($statement);
                }
            }
            db()->exec('SET FOREIGN_KEY_CHECKS=1');
            AuditLog::write('backup_restore', 'backup', $id, null, ['file' => $row['filename']]);
            flash('success', 'Database restored from ' . $row['filename']);
        } catch (\Throwable $e) {
            flash('error', 'Restore failed: ' . (config('app.debug') ? $e->getMessage() : 'See logs'));
        }
        redirect('backup');
    }

    private function phpDump(string $path): void
    {
        $pdo = db();
        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
        $out = "-- LCO Management System Backup\n-- " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n";
        foreach ($tables as $table) {
            $create = $pdo->query('SHOW CREATE TABLE `' . str_replace('`', '``', $table) . '`')->fetch();
            $out .= 'DROP TABLE IF EXISTS `' . $table . "`;\n";
            $out .= $create['Create Table'] . ";\n\n";
            $rows = $pdo->query('SELECT * FROM `' . str_replace('`', '``', $table) . '`')->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $cols = array_map(fn($c) => '`' . str_replace('`', '``', $c) . '`', array_keys($row));
                $vals = array_map(function ($v) use ($pdo) {
                    return $v === null ? 'NULL' : $pdo->quote((string) $v);
                }, array_values($row));
                $out .= 'INSERT INTO `' . $table . '` (' . implode(',', $cols) . ') VALUES (' . implode(',', $vals) . ");\n";
            }
            $out .= "\n";
        }
        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($path, $out);
    }

    private function splitSql(string $sql): array
    {
        $statements = [];
        $buffer = '';
        foreach (explode("\n", $sql) as $line) {
            $trim = trim($line);
            if ($trim === '' || str_starts_with($trim, '--') || str_starts_with($trim, '#')) {
                continue;
            }
            $buffer .= $line . "\n";
            if (str_ends_with(rtrim($line), ';')) {
                $statements[] = $buffer;
                $buffer = '';
            }
        }
        if (trim($buffer) !== '') {
            $statements[] = $buffer;
        }
        return $statements;
    }
}
