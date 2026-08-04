<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class UserModel extends BaseModel
{
    public function allActive(): array
    {
        return $this->db->query(
            'SELECT u.id, u.username, u.email, u.full_name, u.mobile, u.is_active, u.last_login_at, r.name AS role_name, r.slug AS role_slug
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.is_deleted = 0 ORDER BY u.full_name'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.name AS role_name, r.slug AS role_slug
             FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = :id AND u.is_deleted = 0'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (role_id, username, email, password_hash, full_name, mobile, is_active, force_password_change, created_by)
             VALUES (:role_id, :username, :email, :password_hash, :full_name, :mobile, :is_active, :force_password_change, :created_by)'
        );
        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $fields = [];
        foreach (array_keys($data) as $key) {
            $fields[] = "$key = :$key";
        }
        $data['id'] = $id;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $this->db->prepare($sql)->execute($data);
    }

    public function roles(): array
    {
        return $this->db->query('SELECT * FROM roles WHERE is_active = 1 ORDER BY id')->fetchAll();
    }

    public function usernameExists(string $username, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE username = :u AND is_deleted = 0';
        $params = ['u' => $username];
        if ($excludeId) {
            $sql .= ' AND id <> :id';
            $params['id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email = :e AND is_deleted = 0';
        $params = ['e' => $email];
        if ($excludeId) {
            $sql .= ' AND id <> :id';
            $params['id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }
}
