<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class PurchaseOrder extends Model
{
    public function all(): array
    {
        return $this->query(
            'SELECT po.*, s.name AS supplier_name, p.name AS product_name, p.sku
             FROM purchase_orders po
             JOIN suppliers s ON s.id = po.supplier_id
             JOIN products p ON p.id = po.product_id
             ORDER BY po.created_at DESC'
        )->fetchAll();
    }

    public function create(array $data): int
    {
        $total = (int) $data['quantity'] * (float) $data['unit_cost'];
        $this->query(
            'INSERT INTO purchase_orders (supplier_id, product_id, quantity, unit_cost, total_cost, status, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$data['supplier_id'], $data['product_id'], $data['quantity'], $data['unit_cost'], $total, 'draft', $data['created_by']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function receive(int $id): void
    {
        $po = $this->query('SELECT * FROM purchase_orders WHERE id = ?', [$id])->fetch();
        if (!$po || $po['status'] === 'received') {
            return;
        }
        $this->db->beginTransaction();
        try {
            $this->query('UPDATE purchase_orders SET status="received", received_at=NOW() WHERE id=?', [$id]);
            $this->query('UPDATE products SET stock = stock + ? WHERE id = ?', [$po['quantity'], $po['product_id']]);
            $this->query(
                'INSERT INTO inventory_movements (product_id, type, quantity, note, created_by) VALUES (?, ?, ?, ?, ?)',
                [$po['product_id'], 'import', $po['quantity'], 'Nhập từ phiếu mua #' . $id, current_user()['id'] ?? null]
            );
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
