<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Models\Product;

final class DynamicContent extends Model
{
    public function menuCategories(int $limit = 5): array
    {
        $rows = $this->query(
            'SELECT * FROM categories WHERE status = 1 ORDER BY COALESCE(parent_id, id), display_order ASC, name ASC'
        )->fetchAll();

        $parents = [];
        $children = [];
        foreach ($rows as $row) {
            if (empty($row['parent_id'])) {
                $parents[(int) $row['id']] = $row + ['children' => []];
                continue;
            }
            $children[(int) $row['parent_id']][] = $row;
        }

        foreach ($parents as $id => $parent) {
            $parents[$id]['children'] = $children[$id] ?? [];
        }

        $preferred = ['laptop', 'pc-gaming', 'man-hinh', 'linh-kien-may-tinh', 'phu-kien-cong-nghe'];
        uasort($parents, static function (array $a, array $b) use ($preferred): int {
            $aIndex = array_search($a['slug'], $preferred, true);
            $bIndex = array_search($b['slug'], $preferred, true);
            $aIndex = $aIndex === false ? 99 : $aIndex;
            $bIndex = $bIndex === false ? 99 : $bIndex;
            return $aIndex <=> $bIndex ?: ((int) ($a['display_order'] ?? 0) <=> (int) ($b['display_order'] ?? 0));
        });

        return array_slice(array_values($parents), 0, $limit);
    }

    public function banners(string $position, int $limit = 5): array
    {
        return $this->query(
            'SELECT * FROM banners
             WHERE status = 1 AND position = ?
             ORDER BY display_order ASC, sort_order ASC, id ASC
             LIMIT ' . (int) $limit,
            [$position]
        )->fetchAll();
    }

    public function serviceFeatures(int $limit = 5): array
    {
        return $this->query(
            'SELECT * FROM service_features
             WHERE status = 1
             ORDER BY display_order ASC, id ASC
             LIMIT ' . (int) $limit
        )->fetchAll();
    }

    public function activeFlashSale(int $limit = 10): ?array
    {
        $sale = $this->query(
            'SELECT *, COALESCE(title, name) AS display_title, COALESCE(start_time, starts_at) AS active_start, COALESCE(end_time, ends_at) AS active_end
             FROM flash_sales
             WHERE status = 1
               AND COALESCE(start_time, starts_at) <= NOW()
               AND COALESCE(end_time, ends_at) >= NOW()
             ORDER BY COALESCE(end_time, ends_at) ASC
             LIMIT 1'
        )->fetch();

        if (!$sale) {
            return null;
        }

        $items = $this->query(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name,
                    fsi.sale_price AS flash_sale_price,
                    fsi.discount_percent,
                    fsi.sale_quantity,
                    fsi.sold_quantity AS flash_sold_quantity,
                    COALESCE(NULLIF(fsi.sale_price, 0), p.sale_price, p.price) AS sale_price
             FROM flash_sale_items fsi
             JOIN products p ON p.id = fsi.product_id
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE fsi.flash_sale_id = ? AND p.status = "active" AND p.deleted_at IS NULL
             ORDER BY fsi.display_order ASC, fsi.id ASC
             LIMIT ' . (int) $limit,
            [(int) $sale['id']]
        )->fetchAll();

        $sale['items'] = (new Product())->attachBadges($items);
        return $sale;
    }

    public function listBanners(): array
    {
        return $this->query('SELECT * FROM banners ORDER BY position, display_order, id DESC')->fetchAll();
    }

    public function saveBanner(array $data): void
    {
        if (!empty($data['id'])) {
            $this->query(
                'UPDATE banners SET title=?, subtitle=?, image=?, link=?, position=?, display_order=?, sort_order=?, status=? WHERE id=?',
                [$data['title'], $data['subtitle'], $data['image'], $data['link'], $data['position'], $data['display_order'], $data['display_order'], $data['status'], $data['id']]
            );
            return;
        }

        $this->query(
            'INSERT INTO banners (title, subtitle, image, link, position, display_order, sort_order, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$data['title'], $data['subtitle'], $data['image'], $data['link'], $data['position'], $data['display_order'], $data['display_order'], $data['status']]
        );
    }

    public function deleteBanner(int $id): void
    {
        $this->query('DELETE FROM banners WHERE id = ?', [$id]);
    }

    public function listServiceFeatures(): array
    {
        return $this->query('SELECT * FROM service_features ORDER BY display_order, id DESC')->fetchAll();
    }

    public function saveServiceFeature(array $data): void
    {
        if (!empty($data['id'])) {
            $this->query(
                'UPDATE service_features SET title=?, description=?, icon=?, display_order=?, status=? WHERE id=?',
                [$data['title'], $data['description'], $data['icon'], $data['display_order'], $data['status'], $data['id']]
            );
            return;
        }

        $this->query(
            'INSERT INTO service_features (title, description, icon, display_order, status) VALUES (?, ?, ?, ?, ?)',
            [$data['title'], $data['description'], $data['icon'], $data['display_order'], $data['status']]
        );
    }

    public function deleteServiceFeature(int $id): void
    {
        $this->query('DELETE FROM service_features WHERE id = ?', [$id]);
    }

    public function listBadges(): array
    {
        return $this->query('SELECT * FROM product_badges ORDER BY status DESC, id DESC')->fetchAll();
    }

    public function saveBadge(array $data): void
    {
        if (!empty($data['id'])) {
            $this->query(
                'UPDATE product_badges SET name=?, bg_color=?, text_color=?, icon=?, status=? WHERE id=?',
                [$data['name'], $data['bg_color'], $data['text_color'], $data['icon'], $data['status'], $data['id']]
            );
            return;
        }

        $this->query(
            'INSERT INTO product_badges (name, bg_color, text_color, icon, status) VALUES (?, ?, ?, ?, ?)',
            [$data['name'], $data['bg_color'], $data['text_color'], $data['icon'], $data['status']]
        );
    }

    public function deleteBadge(int $id): void
    {
        $this->query('DELETE FROM product_badges WHERE id = ?', [$id]);
    }

    public function listFlashSales(): array
    {
        return $this->query(
            'SELECT fs.*, COALESCE(fs.title, fs.name) AS display_title, COALESCE(fs.start_time, fs.starts_at) AS active_start, COALESCE(fs.end_time, fs.ends_at) AS active_end,
                    COUNT(fsi.id) AS item_count
             FROM flash_sales fs
             LEFT JOIN flash_sale_items fsi ON fsi.flash_sale_id = fs.id
             GROUP BY fs.id
             ORDER BY COALESCE(fs.end_time, fs.ends_at) DESC'
        )->fetchAll();
    }

    public function flashItems(int $flashSaleId): array
    {
        return $this->query(
            'SELECT fsi.*, p.name AS product_name, p.price AS product_price
             FROM flash_sale_items fsi
             JOIN products p ON p.id = fsi.product_id
             WHERE fsi.flash_sale_id = ?
             ORDER BY fsi.display_order, fsi.id DESC',
            [$flashSaleId]
        )->fetchAll();
    }

    public function saveFlashSale(array $data): int
    {
        if (!empty($data['id'])) {
            $this->query(
                'UPDATE flash_sales SET name=?, title=?, starts_at=?, ends_at=?, start_time=?, end_time=?, status=? WHERE id=?',
                [$data['title'], $data['title'], $data['start_time'], $data['end_time'], $data['start_time'], $data['end_time'], $data['status'], $data['id']]
            );
            return (int) $data['id'];
        }

        $this->query(
            'INSERT INTO flash_sales (name, title, starts_at, ends_at, start_time, end_time, status) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$data['title'], $data['title'], $data['start_time'], $data['end_time'], $data['start_time'], $data['end_time'], $data['status']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function saveFlashItem(array $data): void
    {
        $this->query(
            'INSERT INTO flash_sale_items (flash_sale_id, product_id, sale_price, discount_percent, quantity_limit, sale_quantity, sold_quantity, display_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['flash_sale_id'], $data['product_id'], $data['sale_price'], $data['discount_percent'],
                $data['sale_quantity'], $data['sale_quantity'], $data['sold_quantity'], $data['display_order'],
            ]
        );
    }

    public function deleteFlashItem(int $id): void
    {
        $this->query('DELETE FROM flash_sale_items WHERE id = ?', [$id]);
    }

    public function deleteFlashSale(int $id): void
    {
        $this->query('DELETE FROM flash_sales WHERE id = ?', [$id]);
    }
}
