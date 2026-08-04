<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use PDO;
use Throwable;

final class Settings
{
    private static ?array $cache = null;

    public static function get(string $key, mixed $default = null): mixed
    {
        self::load();
        return self::$cache[$key] ?? $default;
    }

    public static function all(): array
    {
        self::load();
        return self::$cache ?? [];
    }

    public static function set(string $key, ?string $value, string $group = 'general', ?int $userId = null): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO application_settings (setting_key, setting_value, setting_group, updated_by)
             VALUES (:k, :v, :g, :u)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = VALUES(setting_group), updated_by = VALUES(updated_by)'
        );
        $stmt->execute(['k' => $key, 'v' => $value, 'g' => $group, 'u' => $userId]);
        self::$cache[$key] = $value;
    }

    public static function refresh(): void
    {
        self::$cache = null;
        self::load();
    }

    private static function load(): void
    {
        if (self::$cache !== null) {
            return;
        }
        self::$cache = [];
        try {
            $pdo = Database::connection();
            $rows = $pdo->query('SELECT setting_key, setting_value FROM application_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
            self::$cache = $rows ?: [];
        } catch (Throwable) {
            self::$cache = [];
        }
    }
}
