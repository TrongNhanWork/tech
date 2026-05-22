<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Supplier extends Model
{
    public function all(): array
    {
        return $this->query(
            'SELECT s.*, COALESCE(SUM(po.total_cost),0) AS total_import_value, COUNT(po.id) AS purchase_count
             FROM suppliers s
             LEFT JOIN purchase_orders po ON po.supplier_id = s.id
             GROUP BY s.id
             ORDER BY s.created_at DESC'
        )->fetchAll();
    }

    public function active(): array
    {
        return $this->query('SELECT * FROM suppliers WHERE status = 1 ORDER BY name')->fetchAll();
    }

    public function create(array $data): void
    {
        $this->query(
            'INSERT INTO suppliers (name, contact_name, phone, email, address, note, status) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$data['name'], $data['contact_name'], $data['phone'], $data['email'], $data['address'], $data['note'], $data['status']]
        );
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            'UPDATE suppliers SET name=?, contact_name=?, phone=?, email=?, address=?, note=?, status=? WHERE id=?',
            [$data['name'], $data['contact_name'], $data['phone'], $data['email'], $data['address'], $data['note'], $data['status'], $id]
        );
    }
}
