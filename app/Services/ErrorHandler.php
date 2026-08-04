<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Config;
use Throwable;

final class ErrorHandler
{
    public static function register(): void
    {
        set_exception_handler([self::class, 'handleException']);
        set_error_handler([self::class, 'handleError']);
    }

    public static function handleError(int $severity, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }
        throw new \ErrorException($message, 0, $severity, $file, $line);
    }

    public static function handleException(Throwable $e): void
    {
        $ref = strtoupper(bin2hex(random_bytes(4)));
        $log = sprintf(
            "[%s] REF:%s %s in %s:%d\n%s\n",
            date('c'),
            $ref,
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );
        @file_put_contents(STORAGE_PATH . '/logs/app-error.log', $log, FILE_APPEND);

        if (Config::get('app.debug')) {
            http_response_code(500);
            echo '<h1>Application Error</h1>';
            echo '<p><strong>Ref:</strong> ' . htmlspecialchars($ref) . '</p>';
            echo '<pre>' . htmlspecialchars((string) $e) . '</pre>';
            return;
        }

        http_response_code(500);
        if (function_exists('view')) {
            view('errors/500', ['message' => 'Unexpected error. Reference: ' . $ref, 'code' => 500], 'layouts/error');
            return;
        }
        echo 'An unexpected error occurred. Reference: ' . htmlspecialchars($ref);
    }
}
