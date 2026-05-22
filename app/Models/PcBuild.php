<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class PcBuild extends Model
{
    public function save(?int $userId, string $name, array $items): int
    {
        $total = array_sum(array_map(static fn (array $item): float => (float) ($item['sale_price'] ?: $item['price']), $items));
        $this->db->beginTransaction();
        try {
            $this->query('INSERT INTO pc_builds (user_id, name, total_price, note) VALUES (?, ?, ?, ?)', [$userId, $name, $total, 'Cấu hình tạo từ Build PC']);
            $buildId = (int) $this->db->lastInsertId();
            foreach ($items as $type => $item) {
                $this->query(
                    'INSERT INTO pc_build_items (pc_build_id, product_id, component_type, quantity) VALUES (?, ?, ?, ?)',
                    [$buildId, $item['id'], $type, 1]
                );
            }
            $this->db->commit();
            return $buildId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
