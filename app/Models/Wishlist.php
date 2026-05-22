<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Wishlist extends Model
{
    public function toggle(int $userId, int $productId): bool
    {
        $exists = $this->query('SELECT 1 FROM wishlists WHERE user_id = ? AND product_id = ?', [$userId, $productId])->fetchColumn();
        if ($exists) {
            $this->query('DELETE FROM wishlists WHERE user_id = ? AND product_id = ?', [$userId, $productId]);
            return false;
        }
        $this->query('INSERT INTO wishlists (user_id, product_id) VALUES (?, ?)', [$userId, $productId]);
        return true;
    }

    public function byUser(int $userId): array
    {
        return $this->query(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name
             FROM wishlists w
             JOIN products p ON p.id = w.product_id
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE w.user_id = ?
             ORDER BY w.created_at DESC',
            [$userId]
        )->fetchAll();
    }
}
