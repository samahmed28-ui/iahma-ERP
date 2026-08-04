<?php
declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use PDO;

final class Auth
{
    private static ?self $instance = null;
    private ?array $user = null;
    /** @var array<string,bool> */
    private array $permissions = [];

    public static function instance(): self
    {
        if (!self::$instance) {
            self::$instance = new self();
            self::$instance->hydrateFromSession();
        }
        return self::$instance;
    }

    private function hydrateFromSession(): void
    {
        if (empty($_SESSION['user_id'])) {
            return;
        }
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = :id AND u.is_active = 1 AND u.is_deleted = 0
             LIMIT 1'
        );
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user = $stmt->fetch();
        if (!$user) {
            $this->logout(false);
            return;
        }
        $this->user = $user;
        $this->loadPermissions((int) $user['id'], (int) $user['role_id']);
    }

    private function loadPermissions(int $userId, int $roleId): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT p.slug FROM permissions p
             JOIN role_permissions rp ON rp.permission_id = p.id
             WHERE rp.role_id = :rid'
        );
        $stmt->execute(['rid' => $roleId]);
        $this->permissions = [];
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $slug) {
            $this->permissions[$slug] = true;
        }

        $overrides = $pdo->prepare(
            'SELECT p.slug, up.granted FROM user_permissions up
             JOIN permissions p ON p.id = up.permission_id
             WHERE up.user_id = :uid'
        );
        $overrides->execute(['uid' => $userId]);
        foreach ($overrides->fetchAll() as $row) {
            $this->permissions[$row['slug']] = (bool) $row['granted'];
        }
    }

    public function attempt(string $login, string $password): bool
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE (u.username = :login OR u.email = :login2)
               AND u.is_deleted = 0
             LIMIT 1'
        );
        $stmt->execute(['login' => $login, 'login2' => $login]);
        $user = $stmt->fetch();

        $success = false;
        if ($user && (int) $user['is_active'] === 1 && password_verify($password, $user['password_hash'])) {
            $success = true;
        }

        $this->trackAttempt($login, $success);

        if (!$success) {
            AuditLog::write('failed_login', 'auth', null, null, ['login' => $login], $user['id'] ?? null);
            return false;
        }

        Session::regenerate();
        $_SESSION['user_id'] = (int) $user['id'];
        $this->user = $user;
        $this->loadPermissions((int) $user['id'], (int) $user['role_id']);

        $upd = $pdo->prepare('UPDATE users SET last_login_at = NOW(), last_login_ip = :ip WHERE id = :id');
        $upd->execute(['ip' => client_ip(), 'id' => $user['id']]);

        AuditLog::write('login', 'auth', (string) $user['id'], null, null, (int) $user['id']);
        return true;
    }

    private function trackAttempt(string $login, bool $success): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO user_login_attempts (username_or_email, ip_address, user_agent, success)
             VALUES (:u, :ip, :ua, :s)'
        );
        $stmt->execute([
            'u' => $login,
            'ip' => client_ip(),
            'ua' => user_agent(),
            's' => $success ? 1 : 0,
        ]);
    }

    public function logout(bool $audit = true): void
    {
        if ($audit && $this->check()) {
            AuditLog::write('logout', 'auth', (string) $this->id());
        }
        $this->user = null;
        $this->permissions = [];
        Session::destroy();
    }

    public function check(): bool
    {
        return $this->user !== null;
    }

    public function user(): ?array
    {
        return $this->user;
    }

    public function id(): ?int
    {
        return $this->user ? (int) $this->user['id'] : null;
    }

    public function roleSlug(): ?string
    {
        return $this->user['role_slug'] ?? null;
    }

    public function can(string $permission): bool
    {
        if (!$this->check()) {
            return false;
        }
        if (($this->user['role_slug'] ?? '') === 'super_admin') {
            return true;
        }
        return !empty($this->permissions[$permission]);
    }

    public function requireLogin(): void
    {
        if (!$this->check()) {
            flash('error', 'Please log in to continue.');
            redirect('login');
        }
        if (!empty($this->user['force_password_change']) && !str_contains($_SERVER['REQUEST_URI'] ?? '', 'change-password')) {
            flash('warning', 'You must change your password before continuing.');
            redirect('change-password');
        }
    }

    public function requirePermission(string $permission): void
    {
        $this->requireLogin();
        if (!$this->can($permission)) {
            abort(403, 'You do not have permission to access this resource.');
        }
    }

    public function isSuperAdmin(): bool
    {
        return ($this->user['role_slug'] ?? '') === 'super_admin';
    }
}
