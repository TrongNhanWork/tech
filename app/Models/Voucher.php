<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Voucher extends Model
{
    public function findActive(string $code): ?array
    {
        $voucher = $this->query(
            'SELECT * FROM vouchers
             WHERE code = ? AND status = 1
             AND (starts_at IS NULL OR starts_at <= NOW())
             AND (ends_at IS NULL OR ends_at >= NOW())
             AND (usage_limit = 0 OR used_count < usage_limit)',
            [$code]
        )->fetch();
        return $voucher ?: null;
    }

    public function discount(array $voucher, float $subtotal): float
    {
        if ($subtotal < (float) $voucher['min_order']) {
            return 0;
        }
        if ($voucher['type'] === 'percent') {
            $discount = $subtotal * ((float) $voucher['value'] / 100);
            $maxDiscount = (float) ($voucher['max_discount'] ?? 0);
            if ($maxDiscount > 0) {
                $discount = min($discount, $maxDiscount);
            }
            return min($discount, $subtotal);
        }
        return min((float) $voucher['value'], $subtotal);
    }

    public function markUsed(int $id): void
    {
        $this->query('UPDATE vouchers SET used_count = used_count + 1 WHERE id = ?', [$id]);
    }

    /**
     * Check if a user has already used this voucher.
     */
    public function hasUserUsed(int $voucherId, int $userId): bool
    {
        return (bool) $this->query(
            'SELECT 1 FROM voucher_usages WHERE voucher_id = ? AND user_id = ? LIMIT 1',
            [$voucherId, $userId]
        )->fetchColumn();
    }

    /**
     * Record voucher usage by a user for an order.
     */
    public function recordUsage(int $voucherId, int $userId, int $orderId): void
    {
        $this->query(
            'INSERT IGNORE INTO voucher_usages (voucher_id, user_id, order_id) VALUES (?, ?, ?)',
            [$voucherId, $userId, $orderId]
        );
    }

    public function all(): array
    {
        return $this->query('SELECT * FROM vouchers ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $v = $this->query('SELECT * FROM vouchers WHERE id = ?', [$id])->fetch();
        return $v ?: null;
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO vouchers (code, type, value, min_order, max_discount, usage_limit, starts_at, ends_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$data['code'], $data['type'], $data['value'], $data['min_order'], $data['max_discount'], $data['usage_limit'], $data['starts_at'], $data['ends_at'], $data['status']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            'UPDATE vouchers SET code=?, type=?, value=?, min_order=?, max_discount=?, usage_limit=?, starts_at=?, ends_at=?, status=? WHERE id=?',
            [$data['code'], $data['type'], $data['value'], $data['min_order'], $data['max_discount'], $data['usage_limit'], $data['starts_at'], $data['ends_at'], $data['status'], $id]
        );
    }

    public function delete(int $id): void
    {
        $this->query('DELETE FROM vouchers WHERE id = ?', [$id]);
    }
}
