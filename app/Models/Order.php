<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Order extends Model
{
    public function create(array $data, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $this->query(
                'INSERT INTO orders
                 (user_id, code, customer_name, customer_phone, shipping_address, shipping_method, payment_method, voucher_id, voucher_code, subtotal, discount, shipping_fee, grand_total, status, payment_status, note)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $data['user_id'], $data['code'], $data['customer_name'], $data['customer_phone'],
                    $data['shipping_address'], $data['shipping_method'], $data['payment_method'],
                    $data['voucher_id'] ?? null, $data['voucher_code'] ?? null,
                    $data['subtotal'], $data['discount'], $data['shipping_fee'], $data['grand_total'],
                    'pending', $data['payment_method'] === 'cod' ? 'unpaid' : 'waiting', $data['note'],
                ]
            );
            $orderId = (int) $this->db->lastInsertId();

            foreach ($items as $item) {
                $this->query(
                    'INSERT INTO order_details (order_id, product_id, product_name, quantity, price, total)
                     VALUES (?, ?, ?, ?, ?, ?)',
                    [$orderId, $item['id'], $item['name'], $item['qty'], $item['final_price'], $item['line_total']]
                );
                $this->query('UPDATE products SET stock = GREATEST(stock - ?, 0), sold_count = sold_count + ? WHERE id = ?', [$item['qty'], $item['qty'], $item['id']]);
            }

            $this->query('INSERT INTO activity_logs (user_id, action, target_type, target_id, ip_address, description) VALUES (?, ?, ?, ?, ?, ?)', [$data['user_id'], 'order_created', 'orders', $orderId, client_ip(), 'Tạo đơn hàng ' . $data['code']]);
            $this->query(
                'INSERT INTO order_status_histories (order_id, user_id, old_status, new_status, note) VALUES (?, ?, ?, ?, ?)',
                [$orderId, $data['user_id'], null, 'pending', 'Khách hàng tạo đơn hàng']
            );
            $this->db->commit();
            return $orderId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function latest(int $limit = 8): array
    {
        return $this->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT ' . (int) $limit)->fetchAll();
    }

    public function all(): array
    {
        return $this->query('SELECT * FROM orders ORDER BY created_at DESC')->fetchAll();
    }

    public function byUser(int $userId): array
    {
        return $this->query('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC', [$userId])->fetchAll();
    }

    /**
     * Valid status transitions for order workflow.
     * Key = current status, Value = array of allowed next statuses.
     */
    private const STATUS_FLOW = [
        'pending'   => ['confirmed', 'cancelled'],
        'confirmed' => ['packing', 'cancelled'],
        'packing'   => ['shipping', 'cancelled'],
        'shipping'  => ['delivered', 'failed'],
        'delivered' => [],
        'failed'    => [],
        'cancelled' => [],
    ];

    /** Statuses that require stock to be restored */
    private const RESTORE_STOCK_STATUSES = ['cancelled', 'failed'];

    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::STATUS_FLOW[$from] ?? [], true);
    }

    public function allowedNextStatuses(string $current): array
    {
        return self::STATUS_FLOW[$current] ?? [];
    }

    public function updateStatus(int $id, string $status): bool
    {
        $oldStatus = (string) $this->query('SELECT status FROM orders WHERE id = ?', [$id])->fetchColumn();

        if (!$this->canTransition($oldStatus, $status)) {
            return false;
        }

        $this->db->beginTransaction();
        try {
            $this->query('UPDATE orders SET status = ? WHERE id = ?', [$status, $id]);

            // Auto-confirm payment when COD order is delivered
            if ($status === 'delivered') {
                $order = $this->find($id);
                if ($order && $order['payment_method'] === 'cod' && $order['payment_status'] !== 'paid') {
                    $this->query('UPDATE orders SET payment_status = "paid" WHERE id = ?', [$id]);
                }
            }

            // Restore stock when order is cancelled or failed
            if (in_array($status, self::RESTORE_STOCK_STATUSES, true)
                && !in_array($oldStatus, self::RESTORE_STOCK_STATUSES, true)) {
                $items = $this->items($id);
                foreach ($items as $item) {
                    if (!empty($item['product_id'])) {
                        $this->query(
                            'UPDATE products SET stock = stock + ?, sold_count = GREATEST(sold_count - ?, 0) WHERE id = ?',
                            [$item['quantity'], $item['quantity'], $item['product_id']]
                        );
                    }
                }
            }

            $this->query(
                'INSERT INTO order_status_histories (order_id, user_id, old_status, new_status, note) VALUES (?, ?, ?, ?, ?)',
                [$id, current_user()['id'] ?? null, $oldStatus, $status, 'Admin cập nhật trạng thái']
            );
            $this->query(
                'INSERT INTO activity_logs (user_id, action, target_type, target_id, ip_address, description) VALUES (?, ?, ?, ?, ?, ?)',
                [current_user()['id'] ?? null, 'order_status', 'orders', $id, client_ip(), 'Cập nhật đơn #' . $id . ': ' . $oldStatus . ' → ' . $status]
            );

            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function find(int $id): ?array
    {
        $order = $this->query('SELECT * FROM orders WHERE id = ?', [$id])->fetch();
        return $order ?: null;
    }

    public function items(int $orderId): array
    {
        return $this->query('SELECT * FROM order_details WHERE order_id = ?', [$orderId])->fetchAll();
    }

    public function histories(int $orderId): array
    {
        return $this->query(
            'SELECT h.*, u.name AS user_name
             FROM order_status_histories h
             LEFT JOIN users u ON u.id = h.user_id
             WHERE h.order_id = ?
             ORDER BY h.created_at ASC',
            [$orderId]
        )->fetchAll();
    }

    public function getPurchasedOrderId(int $userId, int $productId): ?int
    {
        $id = $this->query(
            'SELECT o.id
             FROM orders o
             JOIN order_details od ON od.order_id = o.id
             WHERE o.user_id = ? AND od.product_id = ? AND o.status = "delivered"
             LIMIT 1',
            [$userId, $productId]
        )->fetchColumn();
        return $id ? (int) $id : null;
    }
}
