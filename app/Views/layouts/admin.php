<?php
$currentRoute = trim((string) ($_GET['url'] ?? 'admin'), '/');
$currentRoute = $currentRoute === '' ? 'admin' : $currentRoute;
$currentUser = current_user();

$layoutNotifications = $notificationFeed ?? null;
$layoutNotificationCount = isset($notificationCount) ? (int) $notificationCount : null;
if ($layoutNotifications === null || $layoutNotificationCount === null) {
    try {
        $dashboardLayoutModel = new \App\Models\Dashboard();
        $layoutNotifications ??= $dashboardLayoutModel->notificationFeed(6);
        $layoutNotificationCount ??= $dashboardLayoutModel->notificationCount();
    } catch (\Throwable) {
        $layoutNotifications ??= [];
        $layoutNotificationCount ??= 0;
    }
}

$navClass = static function (array $routes) use ($currentRoute): string {
    foreach ($routes as $route) {
        if ($route === 'admin') {
            if ($currentRoute === 'admin') {
                return 'nav-item active';
            }
            continue;
        }
        if ($currentRoute === $route || str_starts_with($currentRoute, $route . '/')) {
            return 'nav-item active';
        }
    }
    return 'nav-item';
};

$notificationUrl = static function (?string $target): string {
    $target = trim((string) $target);
    if ($target === '') {
        return '#';
    }
    if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://') || str_starts_with($target, '/')) {
        return $target;
    }
    return url($target);
};

$formatDateTime = static function (?string $value): string {
    if (!$value) {
        return '';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date('d/m/Y H:i', $timestamp) : '';
};
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Quản trị TechZone') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=20260518-ui2">
    <link rel="stylesheet" href="<?= asset('css/dashboard.css') ?>?v=20260519-dashboard">
    <link rel="stylesheet" href="<?= asset('css/admin-stability.css') ?>?v=20260519-layout-fix">
</head>
<body data-base-url="<?= e(rtrim(app_config('base_url'), '/')) ?>" data-admin-route="<?= e($currentRoute) ?>" class="admin-body">
<div class="admin-sidebar-backdrop" data-admin-sidebar-backdrop></div>
<div class="admin-layout">
    <aside class="admin-sidebar" data-admin-sidebar>
        <div class="sidebar-header">
            <a class="brand" href="<?= url('admin') ?>">
                <i class="fa-solid fa-microchip"></i>
                <span>TechZone</span>
            </a>
            <button class="admin-sidebar-close" type="button" data-admin-sidebar-close aria-label="Đóng menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= url('admin') ?>" class="<?= $navClass(['admin']) ?>"><i class="fa-solid fa-chart-line"></i> Tổng quan</a>
            <a href="<?= url('admin/products') ?>" class="<?= $navClass(['admin/products']) ?>"><i class="fa-solid fa-box"></i> Sản phẩm</a>
            <a href="<?= url('admin/product-dynamic') ?>" class="<?= $navClass(['admin/product-dynamic']) ?>"><i class="fa-solid fa-sliders"></i> Dữ liệu sản phẩm</a>
            <a href="<?= url('admin/categories') ?>" class="<?= $navClass(['admin/categories']) ?>"><i class="fa-solid fa-layer-group"></i> Danh mục</a>
            <a href="<?= url('admin/orders') ?>" class="<?= $navClass(['admin/orders']) ?>"><i class="fa-solid fa-receipt"></i> Đơn hàng</a>
            <a href="<?= url('admin/users') ?>" class="<?= $navClass(['admin/users']) ?>"><i class="fa-solid fa-users"></i> Khách hàng</a>
            <a href="<?= url('admin/inventory') ?>" class="<?= $navClass(['admin/inventory']) ?>"><i class="fa-solid fa-warehouse"></i> Tồn kho</a>
            <a href="<?= url('admin/suppliers') ?>" class="<?= $navClass(['admin/suppliers']) ?>"><i class="fa-solid fa-truck-field"></i> Nhà cung cấp</a>
            <a href="<?= url('admin/warranties') ?>" class="<?= $navClass(['admin/warranties']) ?>"><i class="fa-solid fa-shield-halved"></i> Bảo hành</a>
            <a href="<?= url('admin/module?module=brands') ?>" class="<?= $navClass(['admin/module']) ?>"><i class="fa-solid fa-copyright"></i> Thương hiệu</a>
            <a href="<?= url('admin/module?module=vouchers') ?>" class="<?= $navClass(['admin/module']) ?>"><i class="fa-solid fa-ticket"></i> Voucher</a>
            <a href="<?= url('admin/flash-sales') ?>" class="<?= $navClass(['admin/flash-sales']) ?>"><i class="fa-solid fa-bolt"></i> Flash sale</a>
            <a href="<?= url('admin/banners') ?>" class="<?= $navClass(['admin/banners']) ?>"><i class="fa-solid fa-images"></i> Banner</a>
            <a href="<?= url('admin/service-features') ?>" class="<?= $navClass(['admin/service-features']) ?>"><i class="fa-solid fa-handshake"></i> Cam kết</a>
            <a href="<?= url('admin/badges') ?>" class="<?= $navClass(['admin/badges']) ?>"><i class="fa-solid fa-tags"></i> Badge sản phẩm</a>
            <a href="<?= url('admin/reviews') ?>" class="<?= $navClass(['admin/reviews']) ?>"><i class="fa-solid fa-star"></i> Đánh giá</a>
            <a href="<?= url('admin/module?module=chats') ?>" class="<?= $navClass(['admin/module']) ?>"><i class="fa-solid fa-comments"></i> CSKH</a>
            <a href="<?= url('admin/module?module=pc-builds') ?>" class="<?= $navClass(['admin/module']) ?>"><i class="fa-solid fa-screwdriver-wrench"></i> Build PC</a>
            <a href="<?= url('admin/module?module=settings') ?>" class="<?= $navClass(['admin/module']) ?>"><i class="fa-solid fa-gear"></i> Cài đặt</a>
            <a href="<?= url('admin/activity-logs') ?>" class="<?= $navClass(['admin/activity-logs']) ?>"><i class="fa-solid fa-clock-rotate-left"></i> Hoạt động</a>
            <a href="<?= url('admin/reports/sales.csv') ?>" class="nav-item"><i class="fa-solid fa-file-csv"></i> Báo cáo</a>
        </nav>
        <div class="sidebar-footer">
            <a href="<?= url('/') ?>" class="btn btn-outline admin-store-link"><i class="fa-solid fa-store"></i> Xem cửa hàng</a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-header" data-site-header>
            <div class="admin-header-left">
                <button class="admin-menu-toggle" type="button" data-admin-sidebar-toggle aria-label="Mở menu quản trị">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="header-search">
                    <i class="fa-solid fa-search"></i>
                    <input data-table-search placeholder="Tìm nhanh trong bảng...">
                </div>
            </div>
            <div class="header-actions">
                <div class="admin-notification-wrap">
                    <button class="admin-notification" type="button" title="Thông báo" data-admin-notification-toggle aria-expanded="false">
                        <i class="fa-regular fa-bell"></i>
                        <?php if ($layoutNotificationCount > 0): ?><span data-notification-badge><?= min($layoutNotificationCount, 99) ?></span><?php endif; ?>
                    </button>
                    <div class="admin-notification-panel" data-admin-notification-panel>
                        <div class="notification-panel-head">
                            <strong>Thông báo quản trị</strong>
                            <span><?= (int) $layoutNotificationCount ?> mới</span>
                        </div>
                        <div class="notification-list">
                            <?php foreach (array_slice($layoutNotifications, 0, 6) as $notification): ?>
                                <a href="<?= e($notificationUrl($notification['target_url'] ?? null)) ?>" class="notification-item <?= empty($notification['is_read']) ? 'is-unread' : '' ?>">
                                    <i class="fa-solid <?= e(match ($notification['type'] ?? '') {
                                        'inventory' => 'fa-warehouse',
                                        'orders', 'order' => 'fa-receipt',
                                        'reviews', 'review' => 'fa-star',
                                        'flash_sale' => 'fa-bolt',
                                        'vouchers', 'voucher' => 'fa-ticket',
                                        default => 'fa-bell',
                                    }) ?>"></i>
                                    <span>
                                        <strong><?= e($notification['title'] ?? 'Thông báo') ?></strong>
                                        <small><?= e($notification['message'] ?? '') ?></small>
                                        <?php if (!empty($notification['created_at'])): ?><em><?= e($formatDateTime($notification['created_at'])) ?></em><?php endif; ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                            <?php if (empty($layoutNotifications)): ?>
                                <div class="notification-empty">Chưa có thông báo mới.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="admin-profile">
                    <div class="admin-avatar"><?= e(mb_substr($currentUser['name'] ?? 'A', 0, 1)) ?></div>
                    <span><?= e($currentUser['name'] ?? 'Admin') ?></span>
                </div>
                <a href="<?= url('logout') ?>" class="btn btn-sm btn-outline"><i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất</a>
            </div>
        </header>
        <div class="admin-content reveal">
            <?php if ($message = flash('success')): ?><div class="toast success" data-toast="<?= e($message) ?>"></div><?php endif; ?>
            <?php if ($message = flash('error')): ?><div class="toast error" data-toast="<?= e($message) ?>"></div><?php endif; ?>
            <?= $content ?>
        </div>
    </main>
</div>

<button class="back-to-top" type="button" data-back-to-top aria-label="Lên đầu trang">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= asset('js/app.js') ?>?v=20260518-ui2"></script>
<script src="<?= asset('js/dashboard.js') ?>?v=20260519-dashboard"></script>
</body>
</html>
