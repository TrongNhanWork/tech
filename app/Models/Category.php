<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Category extends Model
{
    public function active(): array
    {
        return $this->query('SELECT * FROM categories WHERE status = 1 ORDER BY COALESCE(parent_id, id), display_order, name')->fetchAll();
    }

    public function all(): array
    {
        return $this->query('SELECT c.*, p.name AS parent_name FROM categories c LEFT JOIN categories p ON p.id = c.parent_id ORDER BY COALESCE(c.parent_id, c.id), c.display_order, c.name')->fetchAll();
    }

    public function create(array $data): void
    {
        $this->query(
            'INSERT INTO categories (parent_id, name, slug, icon, image, display_order, status) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$data['parent_id'] ?: null, $data['name'], $data['slug'], $data['icon'], $data['image'], $data['display_order'], $data['status']]
        );
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            'UPDATE categories SET parent_id=?, name=?, slug=?, icon=?, image=?, display_order=?, status=? WHERE id=?',
            [$data['parent_id'] ?: null, $data['name'], $data['slug'], $data['icon'], $data['image'], $data['display_order'], $data['status'], $id]
        );
    }

    public function delete(int $id): void
    {
        $this->query('DELETE FROM categories WHERE id = ?', [$id]);
    }
}
