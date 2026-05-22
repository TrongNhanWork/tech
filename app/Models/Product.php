<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Product extends Model
{
    public function featured(int $limit = 8): array
    {
        $products = $this->query(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name,
                    COALESCE(AVG(r.rating), 0) AS avg_rating, COUNT(r.id) AS review_count
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN reviews r ON r.product_id = p.id AND r.status = "approved"
             WHERE p.status = "active" AND p.deleted_at IS NULL
             GROUP BY p.id
             ORDER BY p.is_featured DESC, p.created_at DESC
             LIMIT ' . (int) $limit
        )->fetchAll();

        return $this->attachBadges($products);
    }

    public function filter(array $filters, int $limit = 12, int $offset = 0): array
    {
        [$where, $params, $order] = $this->buildFilter($filters);
        $products = $this->query(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name,
                    COALESCE(AVG(r.rating), p.rating_avg) AS rating_avg,
                    COUNT(r.id) AS review_count
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             LEFT JOIN reviews r ON r.product_id = p.id AND r.status = "approved"
             WHERE ' . implode(' AND ', $where) . "
             GROUP BY p.id
             ORDER BY $order
             LIMIT $limit OFFSET $offset",
            $params
        )->fetchAll();

        return $this->attachBadges($products);
    }

    public function countFiltered(array $filters): int
    {
        [$where, $params] = $this->buildFilter($filters);
        return (int) $this->query(
            'SELECT COUNT(*)
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE ' . implode(' AND ', $where),
            $params
        )->fetchColumn();
    }

    public function findBySlug(string $slug): ?array
    {
        $product = $this->query(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug, b.name AS brand_name, b.slug AS brand_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.slug = ? AND p.deleted_at IS NULL',
            [$slug]
        )->fetch();

        return $product ?: null;
    }

    public function find(int $id): ?array
    {
        $product = $this->query('SELECT * FROM products WHERE id = ? AND deleted_at IS NULL', [$id])->fetch();
        return $product ?: null;
    }

    public function images(int $productId): array
    {
        return $this->query(
            'SELECT *, COALESCE(NULLIF(display_order, 0), sort_order, id) AS image_order
             FROM product_images
             WHERE product_id = ?
             ORDER BY is_primary DESC, image_order ASC, id ASC',
            [$productId]
        )->fetchAll();
    }

    public function specs(int $productId): array
    {
        $specs = $this->query(
            'SELECT id, product_id, spec_name, spec_value, spec_icon, display_order, is_highlight
             FROM product_specifications
             WHERE product_id = ?
             ORDER BY display_order ASC, id ASC',
            [$productId]
        )->fetchAll();

        if ($specs) {
            return $specs;
        }

        return $this->query(
            'SELECT id, product_id, spec_name, spec_value, "fa-circle-info" AS spec_icon, sort_order AS display_order, 0 AS is_highlight
             FROM product_specs
             WHERE product_id = ?
             ORDER BY sort_order ASC, id ASC',
            [$productId]
        )->fetchAll();
    }

    public function highlightSpecs(int $productId, int $limit = 6): array
    {
        return $this->query(
            'SELECT id, product_id, spec_name, spec_value, spec_icon, display_order, is_highlight
             FROM product_specifications
             WHERE product_id = ? AND is_highlight = 1
             ORDER BY display_order ASC, id ASC
             LIMIT ' . (int) $limit,
            [$productId]
        )->fetchAll();
    }

    public function optionGroups(int $productId): array
    {
        $groups = $this->query(
            'SELECT * FROM product_option_groups WHERE product_id = ? ORDER BY display_order ASC, id ASC',
            [$productId]
        )->fetchAll();

        foreach ($groups as &$group) {
            $group['values'] = $this->query(
                'SELECT * FROM product_option_values WHERE group_id = ? ORDER BY display_order ASC, id ASC',
                [(int) $group['id']]
            )->fetchAll();
        }
        unset($group);

        return $groups;
    }

    public function badges(int $productId): array
    {
        return $this->query(
            'SELECT b.*
             FROM product_badge_map m
             JOIN product_badges b ON b.id = m.badge_id
             WHERE m.product_id = ? AND b.status = 1
             ORDER BY b.id ASC',
            [$productId]
        )->fetchAll();
    }

    public function related(int $categoryId, int $excludeId): array
    {
        $products = $this->query(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.category_id = ? AND p.id <> ? AND p.status = "active" AND p.deleted_at IS NULL
             ORDER BY p.created_at DESC LIMIT 4',
            [$categoryId, $excludeId]
        )->fetchAll();

        return $this->attachBadges($products);
    }

    public function allForAdmin(): array
    {
        $products = $this->query(
            'SELECT p.*, c.name AS category_name, b.name AS brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.deleted_at IS NULL
             ORDER BY p.created_at DESC'
        )->fetchAll();

        return $this->attachBadges($products);
    }

    public function attachBadges(array $products): array
    {
        $ids = array_values(array_filter(array_map(static fn (array $product): int => (int) ($product['id'] ?? 0), $products)));
        if (!$ids) {
            return $products;
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->query(
            "SELECT m.product_id, b.*
             FROM product_badge_map m
             JOIN product_badges b ON b.id = m.badge_id
             WHERE b.status = 1 AND m.product_id IN ($placeholders)
             ORDER BY b.id ASC",
            $ids
        )->fetchAll();

        $badgesByProduct = [];
        foreach ($rows as $row) {
            $badgesByProduct[(int) $row['product_id']][] = $row;
        }

        foreach ($products as &$product) {
            $product['badges'] = $badgesByProduct[(int) ($product['id'] ?? 0)] ?? [];
        }
        unset($product);

        return $products;
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO products
             (category_id, brand_id, name, slug, sku, short_description, description, price, sale_price, stock, warranty_months, status, is_featured, is_flash_sale, thumbnail)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['category_id'], $data['brand_id'], $data['name'], $data['slug'], $data['sku'],
                $data['short_description'], $data['description'], $data['price'], $data['sale_price'],
                $data['stock'], $data['warranty_months'], $data['status'], $data['is_featured'],
                $data['is_flash_sale'], $data['thumbnail'],
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            'UPDATE products SET category_id=?, brand_id=?, name=?, slug=?, sku=?, short_description=?, description=?,
             price=?, sale_price=?, stock=?, warranty_months=?, status=?, is_featured=?, is_flash_sale=?, thumbnail=?
             WHERE id=?',
            [
                $data['category_id'], $data['brand_id'], $data['name'], $data['slug'], $data['sku'],
                $data['short_description'], $data['description'], $data['price'], $data['sale_price'],
                $data['stock'], $data['warranty_months'], $data['status'], $data['is_featured'],
                $data['is_flash_sale'], $data['thumbnail'], $id,
            ]
        );
    }

    public function softDelete(int $id): void
    {
        $this->query('UPDATE products SET deleted_at = NOW(), status = "inactive" WHERE id = ?', [$id]);
    }

    public function addImage(int $productId, string $path, bool $primary = false): void
    {
        if ($primary) {
            $this->query('UPDATE product_images SET is_primary = 0 WHERE product_id = ?', [$productId]);
        }
        $this->query(
            'INSERT INTO product_images (product_id, image_path, is_primary, sort_order, display_order) VALUES (?, ?, ?, ?, ?)',
            [$productId, $path, $primary ? 1 : 0, $primary ? 0 : 10, $primary ? 0 : 10]
        );
    }

    public function setPrimaryImage(int $productId, int $imageId): void
    {
        $this->query('UPDATE product_images SET is_primary = 0 WHERE product_id = ?', [$productId]);
        $this->query('UPDATE product_images SET is_primary = 1 WHERE id = ? AND product_id = ?', [$imageId, $productId]);
        $image = $this->query('SELECT image_path FROM product_images WHERE id = ? AND product_id = ?', [$imageId, $productId])->fetch();
        if ($image) {
            $this->query('UPDATE products SET thumbnail = ? WHERE id = ?', [$image['image_path'], $productId]);
        }
    }

    public function deleteImage(int $productId, int $imageId): void
    {
        $this->query('DELETE FROM product_images WHERE id = ? AND product_id = ?', [$imageId, $productId]);
    }

    public function saveSpecification(array $data): void
    {
        if (!empty($data['id'])) {
            $this->query(
                'UPDATE product_specifications SET spec_name=?, spec_value=?, spec_icon=?, display_order=?, is_highlight=? WHERE id=? AND product_id=?',
                [$data['spec_name'], $data['spec_value'], $data['spec_icon'], $data['display_order'], $data['is_highlight'], $data['id'], $data['product_id']]
            );
            return;
        }

        $this->query(
            'INSERT INTO product_specifications (product_id, spec_name, spec_value, spec_icon, display_order, is_highlight)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$data['product_id'], $data['spec_name'], $data['spec_value'], $data['spec_icon'], $data['display_order'], $data['is_highlight']]
        );
    }

    public function deleteSpecification(int $productId, int $id): void
    {
        $this->query('DELETE FROM product_specifications WHERE id = ? AND product_id = ?', [$id, $productId]);
    }

    public function saveOptionGroup(array $data): int
    {
        if (!empty($data['id'])) {
            $this->query(
                'UPDATE product_option_groups SET group_name=?, display_order=? WHERE id=? AND product_id=?',
                [$data['group_name'], $data['display_order'], $data['id'], $data['product_id']]
            );
            return (int) $data['id'];
        }

        $this->query(
            'INSERT INTO product_option_groups (product_id, group_name, display_order) VALUES (?, ?, ?)',
            [$data['product_id'], $data['group_name'], $data['display_order']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function deleteOptionGroup(int $productId, int $id): void
    {
        $this->query('DELETE FROM product_option_groups WHERE id = ? AND product_id = ?', [$id, $productId]);
    }

    public function saveOptionValue(array $data): void
    {
        if (!empty($data['is_default'])) {
            $this->query('UPDATE product_option_values SET is_default = 0 WHERE group_id = ?', [$data['group_id']]);
        }

        if (!empty($data['id'])) {
            $this->query(
                'UPDATE product_option_values SET value_name=?, price_adjustment=?, is_default=?, display_order=? WHERE id=? AND group_id=?',
                [$data['value_name'], $data['price_adjustment'], $data['is_default'], $data['display_order'], $data['id'], $data['group_id']]
            );
            return;
        }

        $this->query(
            'INSERT INTO product_option_values (group_id, value_name, price_adjustment, is_default, display_order)
             VALUES (?, ?, ?, ?, ?)',
            [$data['group_id'], $data['value_name'], $data['price_adjustment'], $data['is_default'], $data['display_order']]
        );
    }

    public function deleteOptionValue(int $id): void
    {
        $this->query('DELETE FROM product_option_values WHERE id = ?', [$id]);
    }

    public function assignBadge(int $productId, int $badgeId): void
    {
        $this->query(
            'INSERT IGNORE INTO product_badge_map (product_id, badge_id) VALUES (?, ?)',
            [$productId, $badgeId]
        );
    }

    public function removeBadge(int $productId, int $badgeId): void
    {
        $this->query('DELETE FROM product_badge_map WHERE product_id = ? AND badge_id = ?', [$productId, $badgeId]);
    }

    public function replaceSpecs(int $productId, array $specs): void
    {
        $this->query('DELETE FROM product_specs WHERE product_id = ?', [$productId]);
        $order = 1;
        foreach ($specs as $name => $value) {
            if (trim((string) $name) === '' || trim((string) $value) === '') {
                continue;
            }
            $this->query(
                'INSERT INTO product_specs (product_id, spec_group, spec_name, spec_value, sort_order) VALUES (?, ?, ?, ?, ?)',
                [$productId, 'Thong so', trim((string) $name), trim((string) $value), $order++]
            );
        }
    }

    private function buildFilter(array $filters): array
    {
        $where = ['p.status = "active"', 'p.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.short_description LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like, $like);
        }
        if (!empty($filters['category'])) {
            $where[] = 'c.slug = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['brand'])) {
            $where[] = 'b.slug = ?';
            $params[] = $filters['brand'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.price) >= ?';
            $params[] = (float) $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.price) <= ?';
            $params[] = (float) $filters['max_price'];
        }
        if (!empty($filters['in_stock'])) {
            $where[] = 'p.stock > 0';
        }
        if (($filters['stock_status'] ?? '') === 'in') {
            $where[] = 'p.stock > 0';
        }
        if (($filters['stock_status'] ?? '') === 'out') {
            $where[] = 'p.stock <= 0';
        }
        if (!empty($filters['sale'])) {
            $where[] = 'p.sale_price IS NOT NULL';
        }
        if (!empty($filters['new'])) {
            $where[] = 'p.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)';
        }
        if (!empty($filters['hot'])) {
            $where[] = '(p.is_featured = 1 OR p.sold_count >= 20)';
        }
        if (!empty($filters['min_rating'])) {
            $where[] = 'p.rating_avg >= ?';
            $params[] = max(0, min(5, (float) $filters['min_rating']));
        }
        foreach (['ram', 'cpu', 'vga', 'storage', 'color'] as $field) {
            if (!empty($filters[$field])) {
                $where[] = "p.$field LIKE ?";
                $params[] = '%' . $filters[$field] . '%';
            }
        }

        $orders = [
            'price_asc' => 'COALESCE(p.sale_price, p.price) ASC',
            'price_desc' => 'COALESCE(p.sale_price, p.price) DESC',
            'best_seller' => 'p.sold_count DESC',
            'rating' => 'p.rating_avg DESC',
            'sale' => 'CASE WHEN p.sale_price IS NULL THEN 1 ELSE 0 END ASC, p.created_at DESC',
            'newest' => 'p.created_at DESC',
            'latest' => 'p.created_at DESC',
        ];
        $order = $orders[$filters['sort'] ?? 'newest'] ?? $orders['newest'];

        return [$where, $params, $order];
    }
}
