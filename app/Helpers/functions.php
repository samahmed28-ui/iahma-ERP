<?php
declare(strict_types=1);

use App\Config\Config;
use App\Config\Database;
use App\Services\Auth;
use App\Services\Csrf;
use App\Services\Settings;

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

function db(): PDO
{
    return Database::connection();
}

function base_url(string $path = ''): string
{
    $base = rtrim((string) config('app.base_url', ''), '/');
    $path = ltrim($path, '/');
    return $path === '' ? $base : $base . '/' . $path;
}

function redirect(string $path): never
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . base_url($path));
    }
    exit;
}

function view(string $name, array $data = [], ?string $layout = 'layouts/main'): void
{
    extract($data, EXTR_SKIP);
    $viewFile = VIEW_PATH . '/' . str_replace('.', '/', $name) . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException('View not found: ' . $name);
    }

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    if ($layout === null) {
        echo $content;
        return;
    }

    $layoutFile = VIEW_PATH . '/' . str_replace('.', '/', $layout) . '.php';
    require $layoutFile;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, mixed $value = null): mixed
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function auth(): Auth
{
    return Auth::instance();
}

function can(string $permission): bool
{
    return Auth::instance()->can($permission);
}

function setting(string $key, mixed $default = null): mixed
{
    return Settings::get($key, $default);
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function is_post(): bool
{
    return request_method() === 'POST';
}

function input(string $key, mixed $default = null): mixed
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function user_agent(): string
{
    return substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500);
}

function format_date(?string $date, ?string $format = null): string
{
    if (!$date) {
        return '';
    }
    $format = $format ?: (string) setting('date_format', 'd-m-Y');
    $ts = strtotime($date);
    return $ts ? date($format, $ts) : '';
}

function format_datetime(?string $date): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    return $ts ? date((string) setting('date_format', 'd-m-Y') . ' H:i', $ts) : '';
}

function mask_sensitive(?string $value, int $visible = 4): string
{
    if ($value === null || $value === '') {
        return '';
    }
    $len = strlen($value);
    if ($len <= $visible) {
        return str_repeat('*', $len);
    }
    return str_repeat('*', max(0, $len - $visible)) . substr($value, -$visible);
}

function status_badge(string $name, ?string $color = null): string
{
    $color = $color ?: '#6c757d';
    return '<span class="badge" style="background:' . e($color) . '">' . e($name) . '</span>';
}

function asset(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function upload_url(string $path): string
{
    return base_url('uploads/' . ltrim($path, '/'));
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function abort(int $code, string $message = ''): never
{
    http_response_code($code);
    $view = match ($code) {
        403 => 'errors/403',
        404 => 'errors/404',
        default => 'errors/500',
    };
    view($view, ['message' => $message, 'code' => $code], 'layouts/error');
    exit;
}
