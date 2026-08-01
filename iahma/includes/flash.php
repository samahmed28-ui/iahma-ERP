<?php
declare(strict_types=1);

/**
 * Flash message helpers (session-backed, one-time display).
 */

if (!function_exists('flash_set')) {
    function flash_set(string $type, string $message): void
    {
        $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
    }
}

if (!function_exists('flash_get')) {
    /**
     * Retrieve and clear the current flash message.
     *
     * @return array{type: string, message: string}|null
     */
    function flash_get(): ?array
    {
        if (isset($_SESSION['_flash'])) {
            $flash = $_SESSION['_flash'];
            unset($_SESSION['_flash']);
            return $flash;
        }
        return null;
    }
}

if (!function_exists('flash_render')) {
    /**
     * Echo a Bootstrap 5 dismissible alert if a flash message is pending.
     */
    function flash_render(): void
    {
        $flash = flash_get();
        if ($flash === null) {
            return;
        }

        $type    = $flash['type'];
        $message = $flash['message'];

        // Map custom types to Bootstrap alert variants
        $validTypes = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];
        if (!in_array($type, $validTypes, true)) {
            $type = 'info';
        }

        echo '<div class="alert alert-' . e($type) . ' alert-dismissible fade show" role="alert">'
            . e($message)
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
            . '</div>';
    }
}
