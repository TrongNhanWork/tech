<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Inventory extends Model
{
    public function movements(): array
    {
        return $this->query(
            'SELECT im.*, p.name AS product_name, p.sku, u.name AS creator
             FROM inventory_movements im
             JOIN products p ON p.id = im.product_id
             LEFT JOIN users u ON u.id = im.created_by
             ORDER BY im.created_at DESC'
        )->fetchAll();
    }

    public function record(array $data): void
    {
        $quantity = abs((int) $data['quantity']);
        $type = $data['type'];
        $delta = $type === 'export' ? -$quantity : $quantity;
        if ($type === 'adjust') {
            $delta = (int) $data['quantity'];
        }

        if ($type === 'export') {
            $currentStock = (int) $this->query('SELECT stock FROM products WHERE id = ?', [$data['product_id']])->fetchColumn();
            if ($currentStock < $quantity) {
                throw new \RuntimeException('Số lượng tồn kho không đủ để xuất.');
            }
        }

        $this->db->beginTransaction();
        try {
            $this->query(
                'INSERT INTO inventory_movements (product_id, type, quantity, note, created_by) VALUES (?, ?, ?, ?, ?)',
                [$data['product_id'], $type, $data['quantity'], $data['note'], $data['created_by']]
            );
            $this->query('UPDATE products SET stock = GREATEST(stock + ?, 0) WHERE id = ?', [$delta, $data['product_id']]);
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
