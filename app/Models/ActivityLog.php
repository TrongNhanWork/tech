<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class ActivityLog extends Model
{
    public function record(?int $userId, string $action, string $description, ?string $targetType = null, ?int $targetId = null): void
    {
        $this->query(
            'INSERT INTO activity_logs (user_id, action, target_type, target_id, ip_address, description)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$userId, $action, $targetType, $targetId, client_ip(), $description]
        );
    }

    public function latest(int $limit = 100): array
    {
        return $this->query(
            'SELECT l.*, u.name AS user_name, r.name AS role_name
             FROM activity_logs l
             LEFT JOIN users u ON u.id = l.user_id
             LEFT JOIN roles r ON r.id = u.role_id
             ORDER BY l.created_at DESC
             LIMIT ' . (int) $limit
        )->fetchAll();
    }
}
