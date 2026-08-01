<?php
declare(strict_types=1);

/**
 * Central configuration loader.
 *
 * Loads config.local.php when it exists (development), otherwise falls back
 * to config.example.php (production template — override via environment or
 * a deployment-specific config in the IAHMA_CONFIG env variable).
 */

(static function (): void {
    $root = dirname(__DIR__);

    if (file_exists($root . '/config.local.php')) {
        $cfg = require $root . '/config.local.php';
    } elseif (file_exists($root . '/config.example.php')) {
        $cfg = require $root . '/config.example.php';
    } else {
        die('No configuration file found. Copy config.example.php to config.local.php and fill in your values.');
    }

    // -------------------------------------------------------------------
    // Define constants from config array
    // -------------------------------------------------------------------
    $map = [
        'DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_CHARSET',
        'APP_NAME', 'APP_ENV', 'APP_DEBUG', 'APP_URL',
        'APP_TIMEZONE',
        'SESSION_NAME',
        'UPLOAD_MAX_BYTES',
        'DEFAULT_GST_RATE', 'DEFAULT_PAGE_SIZE',
        'CURRENCY', 'APP_CURRENCY_SYMBOL',
    ];

    foreach ($map as $key) {
        if (isset($cfg[$key]) && !defined($key)) {
            define($key, $cfg[$key]);
        }
    }

    // Legacy config key CURRENCY_SYMBOL → APP_CURRENCY_SYMBOL
    // (CURRENCY_SYMBOL is a reserved PHP standard constant.)
    if (!defined('APP_CURRENCY_SYMBOL') && isset($cfg['CURRENCY_SYMBOL']) && is_string($cfg['CURRENCY_SYMBOL'])) {
        define('APP_CURRENCY_SYMBOL', $cfg['CURRENCY_SYMBOL']);
    }

    // Sensible fallbacks for any missing keys
    defined('APP_DEBUG')       || define('APP_DEBUG', false);
    defined('APP_ENV')         || define('APP_ENV', 'production');
    defined('APP_TIMEZONE')    || define('APP_TIMEZONE', 'Asia/Kolkata');
    defined('SESSION_NAME')    || define('SESSION_NAME', 'iahma_session');
    defined('UPLOAD_MAX_BYTES')|| define('UPLOAD_MAX_BYTES', 5242880);
    defined('DEFAULT_GST_RATE')|| define('DEFAULT_GST_RATE', 18);
    defined('DEFAULT_PAGE_SIZE')|| define('DEFAULT_PAGE_SIZE', 25);
    defined('CURRENCY')        || define('CURRENCY', 'INR');
    defined('APP_CURRENCY_SYMBOL') || define('APP_CURRENCY_SYMBOL', "\u{20B9}");

    // -------------------------------------------------------------------
    // Timezone
    // -------------------------------------------------------------------
    date_default_timezone_set(APP_TIMEZONE);

    // -------------------------------------------------------------------
    // Error reporting
    // -------------------------------------------------------------------
    if (APP_DEBUG) {
        error_reporting(E_ALL);
        ini_set('display_errors', '1');
    } else {
        error_reporting(E_ALL);
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
    }
})();

// -----------------------------------------------------------------------
// Helper: absolute filesystem path inside the project
// -----------------------------------------------------------------------
if (!function_exists('app_base_path')) {
    function app_base_path(string $relative = ''): string
    {
        $base = dirname(__DIR__);
        return $relative === '' ? $base : $base . DIRECTORY_SEPARATOR . ltrim($relative, '/\\');
    }
}

// -----------------------------------------------------------------------
// Helper: detect URL sub-directory from SCRIPT_NAME so paths work under
// http://localhost/iahma/  without hardcoding "/iahma".
// -----------------------------------------------------------------------
if (!function_exists('app_web_base')) {
    function app_web_base(): string
    {
        static $base = null;
        if ($base !== null) {
            return $base;
        }

        if (defined('APP_URL') && APP_URL !== '') {
            $base = rtrim((string) APP_URL, '/');
            return $base;
        }

        // Derive from SCRIPT_NAME: strip filename and any trailing slash.
        // e.g. /iahma/index.php  →  /iahma
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir    = dirname($script);

        // Normalise: on Windows dirname may return '\'; on POSIX it returns '/'
        $dir = str_replace('\\', '/', $dir);
        $dir = rtrim($dir, '/');

        // Build scheme+host prefix
        $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

        $base = $scheme . '://' . $host . $dir;
        return $base;
    }
}
