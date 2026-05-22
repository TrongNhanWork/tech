<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Payment extends Model
{
    public function create(array $data): void
    {
        $this->query(
            'INSERT INTO payments (order_id, method, amount, proof_image, status) VALUES (?, ?, ?, ?, ?)',
            [$data['order_id'], $data['method'], $data['amount'], $data['proof_image'], $data['status']]
        );
    }

    public function byOrder(int $orderId): array
    {
        return $this->query('SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC', [$orderId])->fetchAll();
    }

    public function confirm(int $id): void
    {
        $payment = $this->query('SELECT * FROM payments WHERE id = ?', [$id])->fetch();
        if (!$payment) {
            return;
        }
        $this->query('UPDATE payments SET status = "confirmed" WHERE id = ?', [$id]);
        $this->query('UPDATE orders SET payment_status = "paid" WHERE id = ?', [$payment['order_id']]);
    }

    public function reject(int $id): void
    {
        $payment = $this->query('SELECT * FROM payments WHERE id = ?', [$id])->fetch();
        if (!$payment) {
            return;
        }
        $this->query('UPDATE payments SET status = "rejected" WHERE id = ?', [$id]);
        $this->query('UPDATE orders SET payment_status = "rejected" WHERE id = ?', [$payment['order_id']]);
    }
}
