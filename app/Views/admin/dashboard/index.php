<?php
$summary = array_merge([
    'total_revenue' => 0,
    'total_orders' => 0,
    'today_orders' => 0,
    'pending_orders' => 0,
    'total_products' => 0,
    'low_stock_products' => 0,
    'total_customers' => 0,
    'pending_reviews' => 0,
], $summaryStats ?? []);

$statusLabels = $orderStatusLabels ?? [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'packing' => 'Đang đóng gói',
    'shipping' => 'Đang giao',
    'delivered' => 'Đã giao',
    'failed' => 'Giao thất bại',
    'cancelled' => 'Đã hủy',
];

$formatDateTime = static function (?string $value): string {
    if (!$value) {
        return '-';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date('d/m/Y H:i', $timestamp) : '-';
};

$statCards = [
    ['label' => 'Tổng doanh thu', 'value' => money($summary['total_revenue']), 'icon' => 'fa-chart-line', 'tone' => 'red', 'hint' => 'Không tính đơn hủy/thất bại'],
    ['label' => 'Tổng đơn hàng', 'value' => number_format((int) $summary['total_orders'], 0, ',', '.'), 'icon' => 'fa-receipt', 'tone' => 'navy', 'hint' => 'Toàn bộ đơn trong hệ thống'],
    ['label' => 'Đơn hôm nay', 'value' => number_format((int) $summary['today_orders'], 0, ',', '.'), 'icon' => 'fa-calendar-day', 'tone' => 'blue', 'hint' => 'Đơn tạo trong ngày'],
    ['label' => 'Đơn chờ xử lý', 'value' => number_format((int) $summary['pending_orders'], 0, ',', '.'), 'icon' => 'fa-hourglass-half', 'tone' => 'amber', 'hint' => 'Cần xác nhận'],
    ['label' => 'Tổng sản phẩm', 'value' => number_format((int) $summary['total_products'], 0, ',', '.'), 'icon' => 'fa-box', 'tone' => 'navy', 'hint' => 'Chưa bị xóa mềm'],
    ['label' => 'Sắp hết hàng', 'value' => number_format((int) $summary['low_stock_products'], 0, ',', '.'), 'icon' => 'fa-triangle-exclamation', 'tone' => 'red', 'hint' => 'Tồn kho từ 5 trở xuống'],
    ['label' => 'Tổng khách hàng', 'value' => number_format((int) $summary['total_customers'], 0, ',', '.'), 'icon' => 'fa-users', 'tone' => 'green', 'hint' => 'Tài khoản role khách hàng'],
    ['label' => 'Review chờ duyệt', 'value' => number_format((int) $summary['pending_reviews'], 0, ',', '.'), 'icon' => 'fa-star-half-stroke', 'tone' => 'purple', 'hint' => 'Cần kiểm duyệt'],
];
?>

<div class="admin-dashboard-page">
    <section class="dashboard-hero">
        <div>
            <span class="dashboard-eyebrow">TechZone Command Center</span>
            <h1>Tổng quan vận hành ecommerce</h1>
            <p>Theo dõi doanh thu, đơn hàng, tồn kho, review và các cảnh báo quan trọng từ dữ liệu thật trong hệ thống.</p>
        </div>
        <div class="dashboard-hero-meta">
            <span><i class="fa-regular fa-calendar"></i> <?= date('d/m/Y') ?></span>
            <span><i class="fa-regular fa-clock"></i> <?= date('H:i') ?></span>
            <strong><?= e(current_user()['name'] ?? 'Admin') ?></strong>
        </div>
    </section>

    <section class="dashboard-actions">
        <a href="<?= url('admin/products/create') ?>"><i class="fa-solid fa-plus"></i><span>Thêm sản phẩm</span></a>
        <a href="<?= url('admin/flash-sales') ?>"><i class="fa-solid fa-bolt"></i><span>Tạo flash sale</span></a>
        <a href="<?= url('admin/banners') ?>"><i class="fa-solid fa-image"></i><span>Thêm banner</span></a>
        <a href="<?= url('admin/orders') ?>"><i class="fa-solid fa-receipt"></i><span>Quản lý đơn hàng</span></a>
        <a href="<?= url('admin/users') ?>"><i class="fa-solid fa-users"></i><span>Quản lý khách hàng</span></a>
    </section>

    <section class="dashboard-stat-grid">
        <?php foreach ($statCards as $card): ?>
            <article class="dashboard-stat-card dashboard-tone-<?= e($card['tone']) ?>">
                <div class="dashboard-stat-icon"><i class="fa-solid <?= e($card['icon']) ?>"></i></div>
                <div>
                    <span><?= e($card['label']) ?></span>
                    <strong><?= e($card['value']) ?></strong>
                    <small><?= e($card['hint']) ?></small>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="dashboard-chart-grid">
        <article class="dashboard-panel dashboard-chart-panel">
            <div class="dashboard-panel-head">
                <div>
                    <span>Revenue</span>
                    <h2>Doanh thu 7 ngày gần nhất</h2>
                </div>
            </div>
            <div class="dashboard-chart-box">
                <canvas id="tzRevenue7Chart" data-chart='<?= e(json_encode($revenue7Days ?? [], JSON_UNESCAPED_UNICODE)) ?>'></canvas>
            </div>
        </article>

        <article class="dashboard-panel dashboard-chart-panel">
            <div class="dashboard-panel-head">
                <div>
                    <span>Orders</span>
                    <h2>Trạng thái đơn hàng</h2>
                </div>
            </div>
            <div class="dashboard-chart-box dashboard-chart-box-sm">
                <canvas id="tzOrderStatusChart" data-chart='<?= e(json_encode($orderStatusStats ?? [], JSON_UNESCAPED_UNICODE)) ?>'></canvas>
            </div>
        </article>

        <article class="dashboard-panel dashboard-chart-panel">
            <div class="dashboard-panel-head">
                <div>
                    <span>Best sellers</span>
                    <h2>Top 5 sản phẩm bán chạy</h2>
                </div>
            </div>
            <div class="dashboard-chart-box">
                <canvas id="tzTopProductsChart" data-chart='<?= e(json_encode($topSellingProducts ?? [], JSON_UNESCAPED_UNICODE)) ?>'></canvas>
            </div>
        </article>

        <article class="dashboard-panel dashboard-chart-panel">
            <div class="dashboard-panel-head">
                <div>
                    <span>Monthly</span>
                    <h2>Doanh thu theo tháng</h2>
                </div>
            </div>
            <div class="dashboard-chart-box">
                <canvas id="tzMonthlyRevenueChart" data-chart='<?= e(json_encode($monthlyRevenue ?? [], JSON_UNESCAPED_UNICODE)) ?>'></canvas>
            </div>
        </article>
    </section>

    <section class="dashboard-main-grid">
        <article class="dashboard-panel dashboard-orders-panel">
            <div class="dashboard-panel-head">
                <div>
                    <span>Latest orders</span>
                    <h2>Đơn hàng mới nhất</h2>
                </div>
                <a href="<?= url('admin/orders') ?>">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach (($latestOrders ?? []) as $order): ?>
                        <tr>
                            <td><strong><?= e($order['code']) ?></strong></td>
                            <td><?= e($order['customer_name']) ?></td>
                            <td><?= money($order['grand_total']) ?></td>
                            <td><span class="dashboard-status dashboard-status-<?= e($order['status']) ?>"><?= e($statusLabels[$order['status']] ?? $order['status']) ?></span></td>
                            <td><?= e($formatDateTime($order['created_at'])) ?></td>
                            <td><a class="dashboard-row-action" href="<?= url('admin/orders/show?id=' . (int) $order['id']) ?>">Chi tiết</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($latestOrders)): ?>
                        <tr><td colspan="6"><div class="dashboard-empty">Chưa có đơn hàng mới.</div></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </article>

        <aside class="dashboard-panel dashboard-alerts-panel">
            <div class="dashboard-panel-head">
                <div>
                    <span>Admin alerts</span>
                    <h2>Cảnh báo quản trị</h2>
                </div>
            </div>
            <div class="dashboard-alert-list">
                <?php foreach (($adminAlerts ?? []) as $alert): ?>
                    <a href="<?= url($alert['url']) ?>" class="dashboard-alert dashboard-alert-<?= e($alert['severity']) ?>">
                        <i class="fa-solid <?= e($alert['icon']) ?>"></i>
                        <span>
                            <strong><?= e($alert['title']) ?></strong>
                            <small><?= e($alert['message']) ?></small>
                        </span>
                        <em><?= (int) $alert['count'] ?></em>
                    </a>
                <?php endforeach; ?>
                <?php if (empty($adminAlerts)): ?>
                    <div class="dashboard-empty dashboard-empty-card">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>Không có cảnh báo quan trọng.</span>
                    </div>
                <?php endif; ?>
            </div>
        </aside>
    </section>

    <section class="dashboard-main-grid dashboard-bottom-grid">
        <article class="dashboard-panel dashboard-products-panel">
            <div class="dashboard-panel-head">
                <div>
                    <span>Products</span>
                    <h2>Sản phẩm bán chạy</h2>
                </div>
                <a href="<?= url('admin/products') ?>">Quản lý sản phẩm <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="dashboard-product-list">
                <?php foreach (($topSellingProducts ?? []) as $product): ?>
                    <div class="dashboard-product-item">
                        <img src="<?= e(upload_url($product['thumbnail'] ?: 'products/default.svg')) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                        <div>
                            <strong><?= e($product['name']) ?></strong>
                            <small><?= e($product['sku']) ?> · Tồn kho <?= (int) $product['stock'] ?></small>
                        </div>
                        <span><?= (int) $product['sold'] ?> bán</span>
                        <em><?= money($product['revenue']) ?></em>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($topSellingProducts)): ?>
                    <div class="dashboard-empty dashboard-empty-card">Chưa có dữ liệu bán chạy.</div>
                <?php endif; ?>
            </div>
        </article>

        <article class="dashboard-panel dashboard-notification-feed">
            <div class="dashboard-panel-head">
                <div>
                    <span>Notifications</span>
                    <h2>Thông báo nhanh</h2>
                </div>
            </div>
            <div class="dashboard-feed-list">
                <?php foreach (($notificationFeed ?? []) as $notification): ?>
                    <a href="<?= e(!empty($notification['target_url']) && !str_starts_with((string) $notification['target_url'], 'http') && !str_starts_with((string) $notification['target_url'], '/') ? url($notification['target_url']) : ($notification['target_url'] ?? '#')) ?>" class="dashboard-feed-item">
                        <i class="fa-solid fa-bell"></i>
                        <span>
                            <strong><?= e($notification['title'] ?? 'Thông báo') ?></strong>
                            <small><?= e($notification['message'] ?? '') ?></small>
                            <em><?= e($formatDateTime($notification['created_at'] ?? null)) ?></em>
                        </span>
                    </a>
                <?php endforeach; ?>
                <?php if (empty($notificationFeed)): ?>
                    <div class="dashboard-empty dashboard-empty-card">Chưa có thông báo mới.</div>
                <?php endif; ?>
            </div>
        </article>
    </section>
</div>
