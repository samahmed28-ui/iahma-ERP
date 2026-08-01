<?php
declare(strict_types=1);

/**
 * CSRF protection helpers.
 *
 * Requires session to be active before calling csrf_token().
 */

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    /**
     * Verify the CSRF token from POST data against the session token.
     * Uses hash_equals to prevent timing attacks.
     */
    function csrf_verify(): bool
    {
        $posted = $_POST['_csrf_token'] ?? '';
        $stored = $_SESSION['_csrf_token'] ?? '';

        if ($stored === '' || $posted === '') {
            return false;
        }

        return hash_equals($stored, $posted);
    }
}

if (!function_exists('require_csrf')) {
    /**
     * Abort if the CSRF token is invalid on a POST request.
     * On failure: set flash and redirect back, or die if referer unknown.
     */
    function require_csrf(): void
    {
        if (!is_post()) {
            return;
        }

        if (!csrf_verify()) {
            // Rotate the token after a failed attempt
            unset($_SESSION['_csrf_token']);

            flash_set('danger', 'Security token mismatch. Please try again.');

            $back = $_SERVER['HTTP_REFERER'] ?? '';
            if ($back !== '') {
                header('Location: ' . $back);
                exit;
            }
            http_response_code(419);
            die('CSRF token mismatch.');
        }
    }
}
