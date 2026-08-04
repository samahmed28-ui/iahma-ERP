<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\Auth;
use App\Services\Csrf;
use App\Config\Database;

final class AuthController
{
    public function loginForm(): void
    {
        if (Auth::instance()->check()) {
            redirect('dashboard');
        }
        view('auth/login', [
            'title' => 'Login',
            'error' => flash('error'),
        ], 'layouts/auth');
    }

    public function login(): void
    {
        Csrf::requireValid();
        $login = trim((string) input('login', ''));
        $password = (string) input('password', '');

        if ($login === '' || $password === '') {
            flash('error', 'Username/email and password are required.');
            redirect('login');
        }

        if (!Auth::instance()->attempt($login, $password)) {
            flash('error', 'Invalid credentials or inactive account.');
            redirect('login');
        }

        flash('success', 'Welcome back!');
        redirect('dashboard');
    }

    public function logout(): void
    {
        Auth::instance()->logout();
        flash('success', 'You have been logged out.');
        redirect('login');
    }

    public function forgotForm(): void
    {
        view('auth/forgot', [
            'title' => 'Forgot Password',
            'message' => flash('success'),
            'error' => flash('error'),
        ], 'layouts/auth');
    }

    public function forgot(): void
    {
        Csrf::requireValid();
        $email = trim((string) input('email', ''));
        // Structure ready for email reset — stores token for future mailer integration
        if ($email !== '') {
            $pdo = Database::connection();
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :e AND is_deleted=0 AND is_active=1');
            $stmt->execute(['e' => $email]);
            $userId = $stmt->fetchColumn();
            if ($userId) {
                $token = bin2hex(random_bytes(32));
                $pdo->prepare(
                    'UPDATE users SET password_reset_token=:t, password_reset_expires=DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id=:id'
                )->execute(['t' => hash('sha256', $token), 'id' => $userId]);
            }
        }
        flash('success', 'If the account exists, a password reset token has been prepared. Contact your administrator to complete the reset.');
        redirect('forgot-password');
    }

    public function changePasswordForm(): void
    {
        Auth::instance()->requireLogin();
        view('auth/change_password', [
            'title' => 'Change Password',
            'error' => flash('error'),
            'success' => flash('success'),
        ]);
    }

    public function changePassword(): void
    {
        Auth::instance()->requireLogin();
        Csrf::requireValid();
        $current = (string) input('current_password', '');
        $new = (string) input('new_password', '');
        $confirm = (string) input('confirm_password', '');
        $user = Auth::instance()->user();

        if (!password_verify($current, $user['password_hash'])) {
            flash('error', 'Current password is incorrect.');
            redirect('change-password');
        }
        if (strlen($new) < 8) {
            flash('error', 'New password must be at least 8 characters.');
            redirect('change-password');
        }
        if ($new !== $confirm) {
            flash('error', 'Password confirmation does not match.');
            redirect('change-password');
        }

        $pdo = Database::connection();
        $pdo->prepare(
            'UPDATE users SET password_hash=:p, force_password_change=0 WHERE id=:id'
        )->execute([
            'p' => password_hash($new, PASSWORD_DEFAULT),
            'id' => $user['id'],
        ]);
        \App\Services\AuditLog::write('password_reset', 'auth', (string) $user['id']);
        flash('success', 'Password updated successfully.');
        redirect('dashboard');
    }
}
