<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('PUBLIC_PATH', ROOT_PATH . '/public');

$configFile = ROOT_PATH . '/config.local.php';
if (!is_file($configFile)) {
    $configFile = ROOT_PATH . '/config.example.php';
}
/** @var array $config */
$config = require $configFile;

date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Kolkata');

error_reporting(E_ALL);
ini_set('display_errors', ($config['app']['debug'] ?? false) ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');

spl_autoload_register(function (string $class): void {
    $prefixes = [
        'App\\' => APP_PATH . '/',
    ];
    foreach ($prefixes as $prefix => $baseDir) {
        if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
            continue;
        }
        $relative = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

require APP_PATH . '/Helpers/functions.php';

App\Config\Config::init($config);
App\Services\ErrorHandler::register();

return $config;
