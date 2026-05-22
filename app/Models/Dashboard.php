<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Dashboard extends Model
{
    public function summaryStats(): array
    {
        return [
            'total_revenue' => (float) $this->query(
                'SELECT COALESCE(SUM(grand_total), 0) FROM orders WHERE status NOT IN ("cancelled", "failed")'
            )->fetchColumn(),
            'total_orders' => (int) $this->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'today_orders' => (int) $this->query('SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()')->fetchColumn(),
            'pending_orders' => (int) $this->query('SELECT COUNT(*) FROM orders WHERE status = "pending"')->fetchColumn(),
            'total_products' => (int) $this->query('SELECT COUNT(*) FROM products WHERE deleted_at IS NULL')->fetchColumn(),
            'low_stock_products' => (int) $this->query('SELECT COUNT(*) FROM products WHERE stock <= 5 AND deleted_at IS NULL')->fetchColumn(),
            'total_customers' => (int) $this->query(
                'SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id WHERE r.slug = "customer"'
            )->fetchColumn(),
            'pending_reviews' => (int) $this->query('SELECT COUNT(*) FROM reviews WHERE status = "pending"')->fetchColumn(),
        ];
    }

    public function revenue7Days(): array
    {
        $rows = $this->query(
            'SELECT DATE(created_at) AS day_key, COALESCE(SUM(grand_total), 0) AS value
             FROM orders
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
               AND status NOT IN ("cancelled", "failed")
             GROUP BY DATE(created_at)
             ORDER BY day_key'
        )->fetchAll();

        $byDay = [];
        foreach ($rows as $row) {
            $byDay[(string) $row['day_key']] = (float) $row['value'];
        }

        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime('-' . $i . ' days'));
            $data[] = [
                'label' => date('d/m', strtotime($date)),
                'value' => $byDay[$date] ?? 0,
            ];
        }

        return $data;
    }

    public function orderStatusStats(): array
    {
        $labels = $this->orderStatusLabels();
        $rows = $this->query('SELECT status AS status_key, COUNT(*) AS value FROM orders GROUP BY status')->fetchAll();

        $byStatus = [];
        foreach ($rows as $row) {
            $byStatus[(string) $row['status_key']] = (int) $row['value'];
        }

        $data = [];
        foreach ($labels as $status => $label) {
            $data[] = [
                'key' => $status,
                'label' => $label,
                'value' => $byStatus[$status] ?? 0,
            ];
        }

        return $data;
    }

    public function topSellingProducts(int $limit = 5): array
    {
        return $this->query(
            'SELECT p.id, p.name, p.sku, p.thumbnail, p.stock,
                    COALESCE(SUM(od.quantity), 0) AS sold,
                    COALESCE(SUM(od.total), 0) AS revenue
             FROM order_details od
             JOIN orders o ON o.id = od.order_id
             JOIN products p ON p.id = od.product_id
             WHERE o.status NOT IN ("cancelled", "failed")
             GROUP BY p.id
             ORDER BY sold DESC, revenue DESC
             LIMIT ' . (int) $limit
        )->fetchAll();
    }

    public function monthlyRevenue(): array
    {
        $rows = $this->query(
            'SELECT DATE_FORMAT(created_at, "%Y-%m") AS month_key, COALESCE(SUM(grand_total), 0) AS value
             FROM orders
             WHERE created_at >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), "%Y-%m-01")
               AND status NOT IN ("cancelled", "failed")
             GROUP BY DATE_FORMAT(created_at, "%Y-%m")
             ORDER BY month_key'
        )->fetchAll();

        $byMonth = [];
        foreach ($rows as $row) {
            $byMonth[(string) $row['month_key']] = (float) $row['value'];
        }

        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = strtotime('-' . $i . ' months');
            $key = date('Y-m', $date);
            $data[] = [
                'label' => 'T' . date('n/Y', $date),
                'value' => $byMonth[$key] ?? 0,
            ];
        }

        return $data;
    }

    public function latestOrders(int $limit = 8): array
    {
        return $this->query(
            'SELECT id, code, customer_name, grand_total, status, payment_status, created_at
             FROM orders
             ORDER BY created_at DESC
             LIMIT ' . (int) $limit
        )->fetchAll();
    }

    public function adminAlerts(): array
    {
        $alerts = [];

        $lowStock = (int) $this->query('SELECT COUNT(*) FROM products WHERE stock <= 5 AND deleted_at IS NULL')->fetchColumn();
        if ($lowStock > 0) {
            $alerts[] = [
                'type' => 'inventory',
                'severity' => 'danger',
                'icon' => 'fa-triangle-exclamation',
                'title' => 'Sản phẩm sắp hết hàng',
                'message' => $lowStock . ' sản phẩm còn tồn kho từ 5 trở xuống.',
                'count' => $lowStock,
                'url' => 'admin/inventory',
            ];
        }

        $pendingOrders = (int) $this->query('SELECT COUNT(*) FROM orders WHERE status = "pending"')->fetchColumn();
        if ($pendingOrders > 0) {
            $alerts[] = [
                'type' => 'orders',
                'severity' => 'warning',
                'icon' => 'fa-receipt',
                'title' => 'Đơn hàng chờ xử lý',
                'message' => $pendingOrders . ' đơn hàng cần xác nhận.',
                'count' => $pendingOrders,
                'url' => 'admin/orders?status=pending',
            ];
        }

        $pendingReviews = (int) $this->query('SELECT COUNT(*) FROM reviews WHERE status = "pending"')->fetchColumn();
        if ($pendingReviews > 0) {
            $alerts[] = [
                'type' => 'reviews',
                'severity' => 'info',
                'icon' => 'fa-star-half-stroke',
                'title' => 'Review chờ duyệt',
                'message' => $pendingReviews . ' đánh giá đang chờ kiểm duyệt.',
                'count' => $pendingReviews,
                'url' => 'admin/reviews',
            ];
        }

        $flashExpiring = (int) $this->query(
            'SELECT COUNT(*)
             FROM flash_sales
             WHERE status = 1
               AND ends_at BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 48 HOUR)'
        )->fetchColumn();
        if ($flashExpiring > 0) {
            $alerts[] = [
                'type' => 'flash_sale',
                'severity' => 'danger',
                'icon' => 'fa-bolt',
                'title' => 'Flash sale sắp hết hạn',
                'message' => $flashExpiring . ' chương trình sẽ kết thúc trong 48 giờ.',
                'count' => $flashExpiring,
                'url' => 'admin/flash-sales',
            ];
        }

        $voucherExpiring = (int) $this->query(
            'SELECT COUNT(*)
             FROM vouchers
             WHERE status = 1
               AND ends_at BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)'
        )->fetchColumn();
        if ($voucherExpiring > 0) {
            $alerts[] = [
                'type' => 'vouchers',
                'severity' => 'warning',
                'icon' => 'fa-ticket',
                'title' => 'Voucher sắp hết hạn',
                'message' => $voucherExpiring . ' voucher sẽ hết hạn trong 7 ngày.',
                'count' => $voucherExpiring,
                'url' => 'admin/vouchers',
            ];
        }

        return $alerts;
    }

    public function notificationFeed(int $limit = 8): array
    {
        $notifications = $this->query(
            'SELECT type, title, message, target_url, is_read, created_at
             FROM notifications
             ORDER BY created_at DESC
             LIMIT ' . (int) $limit
        )->fetchAll();

        if ($notifications) {
            return $notifications;
        }

        return array_map(static fn (array $alert): array => [
            'type' => $alert['type'],
            'title' => $alert['title'],
            'message' => $alert['message'],
            'target_url' => $alert['url'],
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ], array_slice($this->adminAlerts(), 0, $limit));
    }

    public function notificationCount(): int
    {
        $unread = (int) $this->query('SELECT COUNT(*) FROM notifications WHERE is_read = 0')->fetchColumn();
        return $unread > 0 ? $unread : count($this->adminAlerts());
    }

    public function stats(): array
    {
        $summary = $this->summaryStats();
        return [
            'revenue' => $summary['total_revenue'],
            'orders' => $summary['total_orders'],
            'customers' => $summary['total_customers'],
            'products' => $summary['total_products'],
            'today' => (float) $this->query(
                'SELECT COALESCE(SUM(grand_total), 0)
                 FROM orders
                 WHERE DATE(created_at) = CURDATE()
                   AND status NOT IN ("cancelled", "failed")'
            )->fetchColumn(),
            'month' => (float) $this->query(
                'SELECT COALESCE(SUM(grand_total), 0)
                 FROM orders
                 WHERE MONTH(created_at) = MONTH(CURDATE())
                   AND YEAR(created_at) = YEAR(CURDATE())
                   AND status NOT IN ("cancelled", "failed")'
            )->fetchColumn(),
        ];
    }

    public function revenueChart(): array
    {
        return $this->revenue7Days();
    }

    public function orderStatusChart(): array
    {
        return $this->orderStatusStats();
    }

    public function lowStock(): array
    {
        return $this->query(
            'SELECT id, name, sku, stock
             FROM products
             WHERE stock <= 5 AND deleted_at IS NULL
             ORDER BY stock ASC
             LIMIT 8'
        )->fetchAll();
    }

    public function topProducts(): array
    {
        return $this->topSellingProducts(8);
    }

    public function topCustomers(): array
    {
        return $this->query(
            'SELECT customer_name, customer_phone, COUNT(*) AS orders, SUM(grand_total) AS total
             FROM orders
             WHERE status NOT IN ("cancelled", "failed")
             GROUP BY customer_phone, customer_name
             ORDER BY total DESC
             LIMIT 8'
        )->fetchAll();
    }

    public function revenueByCategory(): array
    {
        return $this->query(
            'SELECT c.name AS label, SUM(od.total) AS value
             FROM order_details od
             JOIN orders o ON o.id = od.order_id
             JOIN products p ON p.id = od.product_id
             JOIN categories c ON c.id = p.category_id
             WHERE o.status NOT IN ("cancelled", "failed")
             GROUP BY c.id
             ORDER BY value DESC
             LIMIT 8'
        )->fetchAll();
    }

    public function orderStatusLabels(): array
    {
        return [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'packing' => 'Đang đóng gói',
            'shipping' => 'Đang giao',
            'delivered' => 'Đã giao',
            'failed' => 'Giao thất bại',
            'cancelled' => 'Đã hủy',
        ];
    }
}
