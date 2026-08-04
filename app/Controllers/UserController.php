<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\UserModel;
use App\Services\AuditLog;
use App\Services\Auth;
use App\Services\Csrf;
use App\Validators\Validator;

final class UserController
{
    public function index(): void
    {
        AuthMiddleware::handle('user.manage');
        view('users/index', [
            'title' => 'Users',
            'users' => (new UserModel())->allActive(),
        ]);
    }

    public function create(): void
    {
        AuthMiddleware::handle('user.manage');
        view('users/form', [
            'title' => 'Add User',
            'user' => null,
            'roles' => (new UserModel())->roles(),
        ]);
    }

    public function store(): void
    {
        AuthMiddleware::handle('user.manage');
        Csrf::requireValid();
        $model = new UserModel();
        $data = [
            'username' => trim((string) input('username', '')),
            'email' => trim((string) input('email', '')),
            'full_name' => trim((string) input('full_name', '')),
            'mobile' => trim((string) input('mobile', '')),
            'role_id' => (int) input('role_id'),
            'password' => (string) input('password', ''),
            'is_active' => input('is_active') ? 1 : 0,
            'force_password_change' => input('force_password_change') ? 1 : 0,
        ];
        $v = new Validator($data);
        $v->required('username', 'Username')->required('email', 'Email')->email('email', 'Email', false)
            ->required('full_name', 'Full name');
        if ($v->fails() || strlen($data['password']) < 8) {
            flash('error', $v->firstError() ?: 'Password must be at least 8 characters.');
            redirect('users/create');
        }
        if ($model->usernameExists($data['username']) || $model->emailExists($data['email'])) {
            flash('error', 'Username or email already exists.');
            redirect('users/create');
        }
        $role = db()->prepare('SELECT slug FROM roles WHERE id=:id');
        $role->execute(['id' => $data['role_id']]);
        $slug = $role->fetchColumn();
        if ($slug === 'super_admin' && !Auth::instance()->isSuperAdmin()) {
            abort(403, 'Only Super Admin can create Super Admin users.');
        }
        $id = $model->create([
            'role_id' => $data['role_id'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'full_name' => $data['full_name'],
            'mobile' => $data['mobile'] ?: null,
            'is_active' => $data['is_active'],
            'force_password_change' => $data['force_password_change'],
            'created_by' => Auth::instance()->id(),
        ]);
        AuditLog::write('user_creation', 'user', (string) $id);
        flash('success', 'User created.');
        redirect('users');
    }

    public function edit(string $id): void
    {
        AuthMiddleware::handle('user.manage');
        $user = (new UserModel())->find((int) $id);
        if (!$user) {
            abort(404);
        }
        if ($user['role_slug'] === 'super_admin' && !Auth::instance()->isSuperAdmin()) {
            abort(403, 'Cannot edit Super Admin account.');
        }
        view('users/form', [
            'title' => 'Edit User',
            'user' => $user,
            'roles' => (new UserModel())->roles(),
        ]);
    }

    public function update(string $id): void
    {
        AuthMiddleware::handle('user.manage');
        Csrf::requireValid();
        $model = new UserModel();
        $user = $model->find((int) $id);
        if (!$user) {
            abort(404);
        }
        if ($user['role_slug'] === 'super_admin' && !Auth::instance()->isSuperAdmin()) {
            abort(403, 'Cannot change Super Admin account.');
        }
        $payload = [
            'username' => trim((string) input('username', '')),
            'email' => trim((string) input('email', '')),
            'full_name' => trim((string) input('full_name', '')),
            'mobile' => trim((string) input('mobile', '')) ?: null,
            'role_id' => (int) input('role_id'),
            'is_active' => input('is_active') ? 1 : 0,
            'force_password_change' => input('force_password_change') ? 1 : 0,
            'updated_by' => Auth::instance()->id(),
        ];
        if ($model->usernameExists($payload['username'], (int) $id) || $model->emailExists($payload['email'], (int) $id)) {
            flash('error', 'Username or email already exists.');
            redirect('users/edit/' . $id);
        }
        $model->update((int) $id, $payload);
        $password = (string) input('password', '');
        if ($password !== '') {
            if (strlen($password) < 8) {
                flash('error', 'Password must be at least 8 characters.');
                redirect('users/edit/' . $id);
            }
            $model->update((int) $id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
            AuditLog::write('password_reset', 'user', $id);
        }
        AuditLog::write('role_change', 'user', $id, ['role_id' => $user['role_id']], ['role_id' => $payload['role_id']]);
        flash('success', 'User updated.');
        redirect('users');
    }

    public function deactivate(string $id): void
    {
        AuthMiddleware::handle('user.manage');
        Csrf::requireValid();
        $model = new UserModel();
        $user = $model->find((int) $id);
        if (!$user) {
            abort(404);
        }
        if ($user['role_slug'] === 'super_admin') {
            abort(403, 'Cannot deactivate Super Admin.');
        }
        if ((int) $id === (int) Auth::instance()->id()) {
            flash('error', 'You cannot deactivate your own account.');
            redirect('users');
        }
        $model->update((int) $id, ['is_active' => 0, 'updated_by' => Auth::instance()->id()]);
        flash('success', 'User deactivated.');
        redirect('users');
    }
}
