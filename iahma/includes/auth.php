<?php
declare(strict_types=1);

/**
 * Authentication helpers.
 *
 * Session contract (backward-compatible with existing pages):
 *   $_SESSION['authentication']  — bool  true when logged in
 *   $_SESSION['auth_role']       — string role id ('1'|'2'|'3')
 *   $_SESSION['auth_user']       — array  user info
 *       user_id       int
 *       user_name     string   "First Last"
 *       user_email    string
 *       user_fullname string   alias of user_name (legacy key)
 */

if (!function_exists('auth_boot')) {
    /**
     * Start session with secure cookie parameters.
     * Call once at bootstrap time.
     */
    function auth_boot(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }

        $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

        session_name(defined('SESSION_NAME') ? SESSION_NAME : 'iahma_session');

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

if (!function_exists('auth_attempt')) {
    /**
     * Attempt to authenticate with email + password.
     *
     * Supports:
     *  - Modern bcrypt/argon hashes (password_verify)
     *  - Legacy plaintext passwords (compare then auto-upgrade to bcrypt)
     *
     * @return bool true on success
     */
    function auth_attempt(string $email, string $password): bool
    {
        try {
            $stmt = db()->prepare(
                'SELECT id, fname, lname, email, password, role_as FROM `user` WHERE email = ? LIMIT 1'
            );
            $stmt->execute([$email]);
            $user = $stmt->fetch();
        } catch (\Throwable $e) {
            app_log('auth_attempt query error: ' . $e->getMessage());
            return false;
        }

        if (!$user) {
            return false;
        }

        $hash = (string) $user['password'];

        // Detect modern hash (bcrypt or argon)
        $isHashed = (
            str_starts_with($hash, '$2y$') ||
            str_starts_with($hash, '$2a$') ||
            str_starts_with($hash, '$argon2')
        );

        if ($isHashed) {
            if (!password_verify($password, $hash)) {
                return false;
            }
            // Re-hash if the algorithm/cost has changed
            if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
                _auth_update_password((int) $user['id'], $password);
            }
        } else {
            // Legacy plaintext compare
            if ($hash !== $password) {
                return false;
            }
            // Upgrade to bcrypt immediately
            _auth_update_password((int) $user['id'], $password);
        }

        // Build session payload
        $fullName = trim(($user['fname'] ?? '') . ' ' . ($user['lname'] ?? ''));

        $_SESSION['authentication'] = true;
        $_SESSION['auth_role']      = (string) ($user['role_as'] ?? '');
        $_SESSION['auth_user']      = [
            'user_id'       => (int) $user['id'],
            'user_name'     => $fullName,
            'user_fullname' => $fullName,  // legacy key
            'user_email'    => (string) ($user['email'] ?? ''),
        ];

        if (!headers_sent()) {
            session_regenerate_id(true);
        }

        // Update last_login if column exists
        try {
            db()->prepare('UPDATE `user` SET last_login = NOW() WHERE id = ?')
                ->execute([(int) $user['id']]);
        } catch (\Throwable) {
            // Column may not exist yet; ignore
        }

        // Audit
        audit_log('login', 'user', (string) $user['id'], ['email' => $email]);

        return true;
    }
}

if (!function_exists('_auth_update_password')) {
    /** @internal */
    function _auth_update_password(int $userId, string $plaintext): void
    {
        try {
            $hash = password_hash($plaintext, PASSWORD_DEFAULT);
            db()->prepare('UPDATE `user` SET password = ? WHERE id = ?')
                ->execute([$hash, $userId]);
        } catch (\Throwable $e) {
            app_log('password upgrade error: ' . $e->getMessage());
        }
    }
}

if (!function_exists('auth_user')) {
    /**
     * @return array{user_id: int, user_name: string, user_email: string, user_fullname: string}|null
     */
    function auth_user(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }
}

if (!function_exists('auth_check')) {
    function auth_check(): bool
    {
        return !empty($_SESSION['authentication']) && isset($_SESSION['auth_user']);
    }
}

if (!function_exists('auth_role')) {
    function auth_role(): ?string
    {
        return $_SESSION['auth_role'] ?? null;
    }
}

if (!function_exists('auth_require')) {
    /**
     * Redirect to login if not authenticated.
     *
     * @return never-return (only if already logged in)
     */
    function auth_require(): void
    {
        if (!auth_check()) {
            flash_set('warning', 'Please log in to continue.');
            redirect('login.php');
        }
    }
}

if (!function_exists('auth_require_role')) {
    /**
     * Require one of the given roles; redirect to login on failure.
     *
     * @param string[] $roles
     */
    function auth_require_role(array $roles): void
    {
        auth_require();
        if (!in_array(auth_role(), $roles, true)) {
            flash_set('danger', 'You do not have permission to access that page.');
            redirect('index.php');
        }
    }
}

if (!function_exists('auth_logout')) {
    /**
     * Destroy the session and redirect to the login page.
     *
     * @return never
     */
    function auth_logout(): never
    {
        audit_log('logout', 'user', (string) (auth_user()['user_id'] ?? ''));

        // Destroy session data
        $_SESSION = [];

        // Expire the session cookie
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires'  => time() - 42000,
                    'path'     => $p['path'],
                    'domain'   => $p['domain'],
                    'secure'   => $p['secure'],
                    'httponly' => $p['httponly'],
                    'samesite' => $p['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();

        redirect('login.php');
    }
}
