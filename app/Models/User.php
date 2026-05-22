<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class User extends Model
{
    public function find(int $id): ?array
    {
        $user = $this->query(
            'SELECT u.*, r.name AS role_name, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ?',
            [$id]
        )->fetch();
        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $user = $this->query(
            'SELECT u.*, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.email = ?',
            [$email]
        )->fetch();
        return $user ?: null;
    }

    public function createCustomer(array $data): int
    {
        $roleId = (int) $this->query('SELECT id FROM roles WHERE slug = "customer"')->fetchColumn();
        $this->query(
            'INSERT INTO users (role_id, name, email, phone, password, status) VALUES (?, ?, ?, ?, ?, ?)',
            [$roleId, $data['name'], $data['email'], $data['phone'] ?? null, password_hash($data['password'], PASSWORD_DEFAULT), 'active']
        );
        return (int) $this->db->lastInsertId();
    }

    public function setRememberToken(int $id, string $token): void
    {
        $this->query('UPDATE users SET remember_token = ? WHERE id = ?', [$token, $id]);
    }

    public function findByRememberToken(string $token): ?array
    {
        $user = $this->query(
            'SELECT u.*, r.name AS role_name, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.remember_token = ? AND u.status = "active"',
            [$token]
        )->fetch();
        return $user ?: null;
    }

    public function setResetToken(string $email, string $token): bool
    {
        $stmt = $this->query(
            'UPDATE users SET reset_token = ?, reset_expires_at = DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE email = ?',
            [$token, $email]
        );
        return $stmt->rowCount() > 0;
    }

    public function findByResetToken(string $token): ?array
    {
        $user = $this->query('SELECT * FROM users WHERE reset_token = ? AND reset_expires_at > NOW()', [$token])->fetch();
        return $user ?: null;
    }

    public function resetPassword(string $token, string $password): void
    {
        $this->query(
            'UPDATE users SET password = ?, reset_token = NULL, reset_expires_at = NULL WHERE reset_token = ? AND reset_expires_at > NOW()',
            [password_hash($password, PASSWORD_DEFAULT), $token]
        );
    }

    public function customers(): array
    {
        return $this->query(
            'SELECT u.*, COUNT(o.id) AS order_count, COALESCE(SUM(o.grand_total), 0) AS total_spent
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN orders o ON o.user_id = u.id
             WHERE r.slug = "customer"
             GROUP BY u.id
             ORDER BY u.created_at DESC'
        )->fetchAll();
    }

    public function permissions(int $userId): array
    {
        return $this->query(
            'SELECT p.slug
             FROM users u
             JOIN role_permissions rp ON rp.role_id = u.role_id
             JOIN permissions p ON p.id = rp.permission_id
             WHERE u.id = ?',
            [$userId]
        )->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function updateProfile(int $id, array $data): void
    {
        $this->query(
            'UPDATE users SET name = ?, phone = ? WHERE id = ?',
            [$data['name'], $data['phone'] ?: null, $id]
        );
    }

    public function updatePassword(int $id, string $newPassword): void
    {
        $this->query(
            'UPDATE users SET password = ? WHERE id = ?',
            [password_hash($newPassword, PASSWORD_DEFAULT), $id]
        );
    }
}
