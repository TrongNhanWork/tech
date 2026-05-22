<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Warranty extends Model
{
    public function all(): array
    {
        return $this->query(
            'SELECT w.*, p.name AS product_name, p.sku, u.name AS customer_name, o.code AS order_code
             FROM warranties w
             JOIN products p ON p.id = w.product_id
             LEFT JOIN users u ON u.id = w.user_id
             LEFT JOIN orders o ON o.id = w.order_id
             ORDER BY w.created_at DESC'
        )->fetchAll();
    }

    public function create(array $data): void
    {
        $this->query(
            'INSERT INTO warranties (warranty_code, order_id, product_id, user_id, serial_number, starts_at, ends_at, status, note)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$data['warranty_code'], $data['order_id'] ?: null, $data['product_id'], $data['user_id'] ?: null, $data['serial_number'], $data['starts_at'], $data['ends_at'], $data['status'], $data['note']]
        );
    }

    public function lookup(string $code): ?array
    {
        $code = trim($code);
        $item = $this->query(
            'SELECT w.*, p.name AS product_name, p.sku, u.name AS customer_name, o.code AS order_code, o.created_at AS purchased_at
             FROM warranties w
             JOIN products p ON p.id = w.product_id
             LEFT JOIN users u ON u.id = w.user_id
             LEFT JOIN orders o ON o.id = w.order_id
             WHERE w.warranty_code = ? OR w.serial_number = ?
             ORDER BY w.created_at DESC
             LIMIT 1',
            [$code, $code]
        )->fetch();
        return $item ?: null;
    }
}
