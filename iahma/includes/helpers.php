<?php
declare(strict_types=1);

/**
 * Global helper functions for IAHMA.
 */

// -----------------------------------------------------------------------
// Output escaping
// -----------------------------------------------------------------------

if (!function_exists('e')) {
    function e(?string $s): string
    {
        return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// -----------------------------------------------------------------------
// Routing helpers
// -----------------------------------------------------------------------

if (!function_exists('url')) {
    /**
     * Build an absolute URL relative to the application base.
     *
     * url('index.php')  →  http://localhost/iahma/index.php
     * url('')           →  http://localhost/iahma/
     */
    function url(string $path = ''): string
    {
        $base = app_web_base();
        if ($path === '') {
            return $base . '/';
        }
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /**
     * Return URL for a static asset.
     *
     * asset('css/app.css')  →  http://localhost/iahma/assets/css/app.css
     */
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect and exit. $path is relative to the app base.
     *
     * @return never
     */
    function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }
}

// -----------------------------------------------------------------------
// Formatting
// -----------------------------------------------------------------------

if (!function_exists('format_inr')) {
    /**
     * Format a number as Indian Rupees with ₹ prefix and Indian grouping.
     *
     * Indian grouping: last three digits, then groups of two.
     * e.g. 1234567.89  →  ₹12,34,567.89
     */
    function format_inr(float|int|string|null $n): string
    {
        if ($n === null || $n === '') {
            return '₹0.00';
        }

        $amount = (float) $n;
        $negative = $amount < 0;
        $abs = abs($amount);

        // Split integer and decimal parts
        $parts   = explode('.', number_format($abs, 2, '.', ''));
        $intPart = $parts[0];
        $dec     = $parts[1];

        // Apply Indian grouping to the integer part
        $len = strlen($intPart);
        if ($len <= 3) {
            $formatted = $intPart;
        } else {
            // Last 3 digits always form the first group
            $last3 = substr($intPart, -3);
            $rest  = substr($intPart, 0, $len - 3);
            // Remaining digits split into groups of 2 from the right
            $groups = [];
            while (strlen($rest) > 0) {
                $groups[] = substr($rest, max(0, strlen($rest) - 2));
                $rest      = substr($rest, 0, max(0, strlen($rest) - 2));
            }
            $groups  = array_reverse($groups);
            $formatted = implode(',', $groups) . ',' . $last3;
        }

        $symbol = defined('APP_CURRENCY_SYMBOL') ? APP_CURRENCY_SYMBOL : "\u{20B9}";
        return ($negative ? '-' : '') . $symbol . $formatted . '.' . $dec;
    }
}

if (!function_exists('format_date')) {
    function format_date(?string $d, string $fmt = 'd M Y'): string
    {
        if ($d === null || $d === '' || $d === '0000-00-00') {
            return '';
        }
        $ts = strtotime($d);
        return $ts !== false ? date($fmt, $ts) : '';
    }
}

// -----------------------------------------------------------------------
// Indian Financial Year helpers
// -----------------------------------------------------------------------

if (!function_exists('indian_fy')) {
    /**
     * Return start/end dates and label for the Indian FY containing $date.
     * Indian FY runs 1 Apr – 31 Mar.
     *
     * @return array{start: string, end: string, label: string}
     */
    function indian_fy(?string $date = null): array
    {
        $ts    = ($date !== null && $date !== '') ? strtotime($date) : time();
        $year  = (int) date('Y', $ts);
        $month = (int) date('n', $ts);

        $fyStart = ($month >= 4) ? $year : $year - 1;
        $fyEnd   = $fyStart + 1;

        return [
            'start' => sprintf('%04d-04-01', $fyStart),
            'end'   => sprintf('%04d-03-31', $fyEnd),
            'label' => sprintf('FY %d-%02d', $fyStart, $fyEnd % 100),
        ];
    }
}

if (!function_exists('indian_fy_options')) {
    /**
     * Return an array of FY options going $yearsBack years into the past.
     * Each entry: ['start'=>..., 'end'=>..., 'label'=>...]
     */
    function indian_fy_options(int $yearsBack = 5): array
    {
        $options = [];
        $current = indian_fy();

        // Determine current FY start year
        $startYear = (int) date('Y', strtotime($current['start']));

        for ($i = 0; $i <= $yearsBack; $i++) {
            $s = $startYear - $i;
            $e = $s + 1;
            $options[] = [
                'start' => sprintf('%04d-04-01', $s),
                'end'   => sprintf('%04d-03-31', $e),
                'label' => sprintf('FY %d-%02d', $s, $e % 100),
            ];
        }

        return $options;
    }
}

// -----------------------------------------------------------------------
// Request helpers
// -----------------------------------------------------------------------

if (!function_exists('request_method')) {
    function request_method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }
}

if (!function_exists('is_post')) {
    function is_post(): bool
    {
        return request_method() === 'POST';
    }
}

if (!function_exists('input')) {
    /**
     * Retrieve a value from POST (checked first) or GET, trimmed.
     */
    function input(string $key, mixed $default = null): mixed
    {
        if (isset($_POST[$key])) {
            $v = $_POST[$key];
            return is_string($v) ? trim($v) : $v;
        }
        if (isset($_GET[$key])) {
            $v = $_GET[$key];
            return is_string($v) ? trim($v) : $v;
        }
        return $default;
    }
}

if (!function_exists('old')) {
    /**
     * Retrieve a value previously flashed to session (for form repopulation).
     */
    function old(string $key, mixed $default = ''): mixed
    {
        return $_SESSION['_old_input'][$key] ?? $default;
    }
}

if (!function_exists('client_ip')) {
    function client_ip(): string
    {
        foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'] as $h) {
            if (!empty($_SERVER[$h])) {
                // X-Forwarded-For may be a list; take the first
                $ip = trim(explode(',', $_SERVER[$h])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return '0.0.0.0';
    }
}

// -----------------------------------------------------------------------
// Application logger
// -----------------------------------------------------------------------

if (!function_exists('app_log')) {
    function app_log(string $msg): void
    {
        $logDir  = app_base_path('storage/logs');
        $logFile = $logDir . DIRECTORY_SEPARATOR . 'app.log';

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }

        $line = sprintf('[%s] %s' . PHP_EOL, date('Y-m-d H:i:s'), $msg);
        @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }
}
