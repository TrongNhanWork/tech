<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Review extends Model
{
    public function approvedForProduct(int $productId): array
    {
        return $this->query(
            'SELECT r.*, u.name AS user_name FROM reviews r JOIN users u ON u.id = r.user_id
             WHERE r.product_id = ? AND r.status = "approved" ORDER BY r.created_at DESC',
            [$productId]
        )->fetchAll();
    }

    public function create(array $data): void
    {
        $this->query(
            'INSERT INTO reviews (user_id, product_id, order_id, rating, comment, image, status) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$data['user_id'], $data['product_id'], $data['order_id'] ?? null, $data['rating'], $data['comment'], $data['image'], 'pending']
        );
    }

    public function hasReviewed(int $userId, int $productId): bool
    {
        return (bool) $this->query(
            'SELECT 1 FROM reviews WHERE user_id = ? AND product_id = ? LIMIT 1',
            [$userId, $productId]
        )->fetchColumn();
    }

    public function allForAdmin(): array
    {
        return $this->query(
            'SELECT r.*, u.name AS user_name, p.name AS product_name
             FROM reviews r
             JOIN users u ON u.id = r.user_id
             JOIN products p ON p.id = r.product_id
             ORDER BY r.created_at DESC'
        )->fetchAll();
    }

    public function updateStatus(int $id, string $status, ?string $reply = null): void
    {
        $this->query('UPDATE reviews SET status = ?, admin_reply = COALESCE(?, admin_reply) WHERE id = ?', [$status, $reply, $id]);
        $review = $this->query('SELECT product_id FROM reviews WHERE id = ?', [$id])->fetch();
        if ($review) {
            $this->query(
                'UPDATE products p
                 SET rating_avg = (
                    SELECT COALESCE(AVG(rating), 5) FROM reviews r WHERE r.product_id = p.id AND r.status = "approved"
                 )
                 WHERE p.id = ?',
                [$review['product_id']]
            );
        }
    }
}
