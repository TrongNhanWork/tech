<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Notification extends Model
{
    public function create(string $type, string $title, string $message, ?string $targetUrl = null): void
    {
        $this->query(
            'INSERT INTO notifications (type, title, message, target_url) VALUES (?, ?, ?, ?)',
            [$type, $title, $message, $targetUrl]
        );
    }

    public function latest(int $limit = 20): array
    {
        return $this->query('SELECT * FROM notifications ORDER BY created_at DESC LIMIT ' . (int) $limit)->fetchAll();
    }

    public function unreadCount(): int
    {
        return (int) $this->query('SELECT COUNT(*) FROM notifications WHERE is_read = 0')->fetchColumn();
    }
}
