<?php
declare(strict_types=1);

/**
 * Database connections.
 *
 * Provides:
 *   $conn         — global mysqli instance (backward compatibility)
 *   db()          — PDO singleton (new code)
 *   db_mysqli()   — mysqli singleton accessor
 */

// -----------------------------------------------------------------------
// mysqli — backward-compatible global $conn
// -----------------------------------------------------------------------

(static function (): void {
    $host    = defined('DB_HOST')    ? DB_HOST    : 'localhost';
    $user    = defined('DB_USER')    ? DB_USER    : '';
    $pass    = defined('DB_PASS')    ? DB_PASS    : '';
    $name    = defined('DB_NAME')    ? DB_NAME    : '';
    $charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';
    $debug   = defined('APP_DEBUG')  ? APP_DEBUG  : false;

    $conn = @new mysqli($host, $user, $pass, $name);

    if ($conn->connect_errno) {
        app_log('mysqli connect error: ' . $conn->connect_error);
        if ($debug) {
            die('<b>Database connection error:</b> ' . htmlspecialchars($conn->connect_error, ENT_QUOTES));
        } else {
            die('A database error occurred. Please contact the administrator.');
        }
    }

    if (!$conn->set_charset($charset)) {
        app_log('mysqli charset error: ' . $conn->error);
    }

    // Make available as global $conn for legacy pages
    $GLOBALS['conn'] = $conn;
})();

// -----------------------------------------------------------------------
// mysqli accessor
// -----------------------------------------------------------------------

if (!function_exists('db_mysqli')) {
    function db_mysqli(): mysqli
    {
        return $GLOBALS['conn'];
    }
}

// -----------------------------------------------------------------------
// PDO singleton
// -----------------------------------------------------------------------

if (!function_exists('db')) {
    function db(): PDO
    {
        static $pdo = null;

        if ($pdo !== null) {
            return $pdo;
        }

        $host    = defined('DB_HOST')    ? DB_HOST    : 'localhost';
        $name    = defined('DB_NAME')    ? DB_NAME    : '';
        $user    = defined('DB_USER')    ? DB_USER    : '';
        $pass    = defined('DB_PASS')    ? DB_PASS    : '';
        $charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';
        $debug   = defined('APP_DEBUG')  ? APP_DEBUG  : false;

        $dsn = "mysql:host={$host};dbname={$name};charset={$charset}";

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            app_log('PDO connect error: ' . $e->getMessage());
            if ($debug) {
                die('<b>Database connection error:</b> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES));
            } else {
                die('A database error occurred. Please contact the administrator.');
            }
        }

        return $pdo;
    }
}
