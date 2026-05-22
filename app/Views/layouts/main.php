<?php
$menuCategories = [];
try {
    $menuCategories = (new \App\Models\DynamicContent())->menuCategories(6);
} catch (\Throwable) {
    $menuCategories = [];
}

$categoryUrl = static fn (array $category): string => url('products?category=' . ($category['slug'] ?? ''));
$categoryImage = static fn (array $category): string => upload_url(($category['image'] ?? '') ?: (($category['slug'] ?? '') === 'phu-kien-cong-nghe' ? 'landing_headset.png' : 'landing_monitor.png'));
$categoryIcon = static fn (array $category): string => trim((string) ($category['icon'] ?? 'fa-microchip')) ?: 'fa-microchip';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? app_config('app_name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= asset('css/storefront.css') ?>?v=20260518-ui2">
    <link rel="stylesheet" href="<?= asset('css/product-detail.css') ?>?v=20260519-dynamic">
    <link rel="stylesheet" href="<?= asset('css/news.css') ?>?v=20260518-news">
    <link rel="stylesheet" href="<?= asset('css/contact.css') ?>?v=20260518-contact">
    <link rel="stylesheet" href="<?= asset('css/home.css') ?>?v=20260519-dynamic">
    <link rel="stylesheet" href="<?= asset('css/about.css') ?>?v=20260518-about">
    <link rel="stylesheet" href="<?= asset('css/products.css') ?>?v=20260518-products">
    <link rel="stylesheet" href="<?= asset('css/warranty.css') ?>?v=20260519-warranty">
    <link rel="stylesheet" href="<?= asset('css/ui-stability.css') ?>?v=20260519-layout-fix">
</head>
<body data-base-url="<?= e(rtrim(app_config('base_url'), '/')) ?>">
<div class="page-transition"></div>

<div class="top-bar">
    <div class="container top-bar-inner">
        <div class="top-bar-left">
            <span><i class="fa-solid fa-truck-fast"></i> Miễn phí vận chuyển</span>
            <span><i class="fa-solid fa-shield-halved"></i> Bảo hành chính hãng</span>
            <span><i class="fa-solid fa-headset"></i> Hỗ trợ 24/7</span>
        </div>
        <div class="top-bar-right">
            <a href="<?= url('warranty') ?>">Tra cứu bảo hành</a>
            <a href="<?= url('about') ?>">Về TechZone</a>
            <a href="tel:19001234"><i class="fa-solid fa-phone"></i> 1900 1234</a>
        </div>
    </div>
</div>

<div class="sticky-header-shell" data-site-header>
<header class="site-header">
    <div class="container header-inner">
        <button class="mobile-menu-toggle" type="button" data-mobile-menu-open aria-label="Mở menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <a class="brand" href="<?= url('/') ?>">
            <div class="brand-icon"><i class="fa-solid fa-microchip"></i></div>
            <div class="brand-text">
                <strong>TechZone</strong>
                <span>Hi-end Store</span>
            </div>
        </a>

        <div class="search-container">
            <form class="quick-search" action="<?= url('products') ?>" method="get">
                <input type="hidden" name="url" value="products">
                <input name="q" data-ajax-search data-search-url="<?= url('ajax/search') ?>" placeholder="Bạn đang tìm kiếm gì hôm nay?" value="<?= e($_GET['q'] ?? '') ?>" autocomplete="off">
                <button type="submit" class="search-btn" aria-label="Tìm kiếm"><i class="fa-solid fa-magnifying-glass"></i></button>
                <div class="search-suggest" data-search-suggest></div>
            </form>
        </div>

        <div class="header-actions">
            <a class="action-item" href="<?= url('account/wishlist') ?>" title="Yêu thích">
                <div class="action-icon"><i class="fa-regular fa-heart"></i></div>
                <span class="action-label">Yêu thích</span>
            </a>

            <div class="action-item dropdown-parent">
                <div class="action-icon"><i class="fa-regular fa-user"></i></div>
                <span class="action-label">Tài khoản</span>
                <div class="dropdown-menu">
                    <?php if (current_user()): ?>
                        <div class="dropdown-header">Xin chào, <?= e(current_user()['name']) ?></div>
                        <a href="<?= url('account/profile') ?>"><i class="fa-solid fa-user-pen"></i> Thông tin cá nhân</a>
                        <a href="<?= url('account/orders') ?>"><i class="fa-solid fa-box"></i> Đơn hàng của tôi</a>
                        <?php if (is_admin()): ?><a href="<?= url('admin') ?>"><i class="fa-solid fa-gauge-high"></i> Bảng điều khiển</a><?php endif; ?>
                        <a href="<?= url('logout') ?>" class="text-danger"><i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất</a>
                    <?php else: ?>
                        <a href="<?= url('login') ?>" class="btn btn-primary btn-block mb-2">Đăng nhập</a>
                        <a href="<?= url('register') ?>" class="btn btn-ghost btn-block">Đăng ký tài khoản</a>
                    <?php endif; ?>
                </div>
            </div>

            <a class="action-item cart-action" href="<?= url('cart') ?>">
                <div class="action-icon">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-badge"><?= cart_count() ?></span>
                </div>
                <div class="cart-info">
                    <span class="action-label">Giỏ hàng</span>
                    <strong class="cart-total"><?= money(cart_total()) ?></strong>
                </div>
            </a>
        </div>
    </div>
</header>

<nav class="main-nav" data-main-nav>
    <div class="container nav-inner">
        <div class="nav-links">
            <a href="<?= url('/') ?>" class="nav-link"><i class="fa-solid fa-house"></i> Trang chủ</a>
            <div class="nav-mega-item" data-mega-menu>
                <button class="nav-link nav-category-link" type="button" data-mega-toggle aria-expanded="false">
                    <i class="fa-solid fa-list"></i> Danh mục sản phẩm <i class="fa-solid fa-chevron-down"></i>
                </button>
                <?php if ($menuCategories): ?>
                    <div class="mega-menu-panel" data-mega-panel>
                        <div class="mega-menu-grid">
                            <?php foreach (array_slice($menuCategories, 0, 6) as $category): ?>
                                <section class="mega-column">
                                    <div class="mega-column-head">
                                        <i class="fa-solid <?= e($categoryIcon($category)) ?>"></i>
                                        <h3><?= e($category['name']) ?></h3>
                                    </div>
                                    <ul>
                                        <?php foreach (array_slice($category['children'] ?? [], 0, 6) as $child): ?>
                                            <li><a href="<?= $categoryUrl($child) ?>"><?= e($child['name']) ?></a></li>
                                        <?php endforeach; ?>
                                        <?php if (empty($category['children'])): ?>
                                            <li><a href="<?= $categoryUrl($category) ?>">Tất cả <?= e($category['name']) ?></a></li>
                                        <?php endif; ?>
                                    </ul>
                                    <img src="<?= e($categoryImage($category)) ?>" alt="<?= e($category['name']) ?>" loading="lazy">
                                    <a class="mega-all-link" href="<?= $categoryUrl($category) ?>">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
                                </section>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <a href="<?= url('news') ?>" class="nav-link"><i class="fa-regular fa-newspaper"></i> Tin tức</a>
            <a href="<?= url('contact') ?>" class="nav-link"><i class="fa-regular fa-envelope"></i> Liên hệ</a>
            <a href="<?= url('about') ?>" class="nav-link"><i class="fa-regular fa-circle-question"></i> Giới thiệu</a>
            <a href="<?= url('products?sale=1') ?>" class="nav-link nav-sale-link"><i class="fa-solid fa-fire"></i> Khuyến mãi</a>
            <a href="<?= url('build-pc') ?>" class="nav-link nav-build-link"><i class="fa-solid fa-screwdriver-wrench"></i> Build PC</a>
        </div>
    </div>
</nav>
</div>

<aside class="mobile-drawer" data-mobile-drawer aria-hidden="true">
    <div class="mobile-drawer-header">
        <a class="brand" href="<?= url('/') ?>">
            <div class="brand-icon"><i class="fa-solid fa-microchip"></i></div>
            <div class="brand-text"><strong>TechZone</strong><span>Hi-end Store</span></div>
        </a>
        <button class="mobile-menu-close" type="button" data-mobile-menu-close aria-label="Đóng menu"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <nav class="mobile-drawer-nav">
        <a href="<?= url('/') ?>"><i class="fa-solid fa-house"></i> Trang chủ</a>
        <details class="mobile-menu-group">
            <summary><i class="fa-solid fa-list"></i> Danh mục sản phẩm <i class="fa-solid fa-chevron-down"></i></summary>
            <div class="mobile-submenu">
                <?php foreach ($menuCategories as $category): ?>
                    <a href="<?= $categoryUrl($category) ?>"><?= e($category['name']) ?></a>
                    <?php foreach (array_slice($category['children'] ?? [], 0, 4) as $child): ?>
                        <a href="<?= $categoryUrl($child) ?>">- <?= e($child['name']) ?></a>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </details>
        <a href="<?= url('build-pc') ?>"><i class="fa-solid fa-screwdriver-wrench"></i> Xây dựng cấu hình</a>
        <a href="<?= url('products?sale=1') ?>"><i class="fa-solid fa-fire"></i> Khuyến mãi</a>
        <a href="<?= url('about') ?>"><i class="fa-regular fa-circle-question"></i> Giới thiệu</a>
        <a href="<?= url('account/wishlist') ?>"><i class="fa-regular fa-heart"></i> Yêu thích</a>
        <a href="<?= url('cart') ?>"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng</a>
        <a href="<?= url('warranty') ?>"><i class="fa-solid fa-shield-halved"></i> Tra cứu bảo hành</a>
        <a href="<?= url('news') ?>"><i class="fa-regular fa-newspaper"></i> Tin tức</a>
        <a href="<?= url('contact') ?>"><i class="fa-regular fa-envelope"></i> Liên hệ</a>
    </nav>
</aside>
<div class="mobile-backdrop" data-mobile-backdrop></div>

<?php if ($message = flash('success')): ?><div class="toast success" data-toast="<?= e($message) ?>"></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="toast error" data-toast="<?= e($message) ?>"></div><?php endif; ?>

<main class="main-content"><?= $content ?></main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-col">
            <a class="brand footer-brand" href="<?= url('/') ?>">
                <div class="brand-icon"><i class="fa-solid fa-microchip"></i></div>
                <div class="brand-text"><strong>TechZone</strong></div>
            </a>
            <p class="footer-desc">TechZone phân phối laptop, PC gaming, linh kiện và phụ kiện công nghệ chính hãng, hướng tới trải nghiệm mua sắm nhanh, rõ ràng và đáng tin cậy.</p>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Danh mục nhanh</h3>
            <ul>
                <?php foreach (array_slice($menuCategories, 0, 6) as $category): ?>
                    <li><a href="<?= $categoryUrl($category) ?>"><?= e($category['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Chính sách</h3>
            <ul>
                <li><a href="<?= url('warranty') ?>">Bảo hành</a></li>
                <li><a href="#">Đổi trả</a></li>
                <li><a href="#">Vận chuyển</a></li>
                <li><a href="#">Trả góp</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Liên hệ</h3>
            <ul class="contact-list">
                <li><i class="fa-solid fa-location-dot"></i> 123 Đường Công Nghệ, Quận 1, TP.HCM</li>
                <li><i class="fa-solid fa-phone"></i> Hotline: 1900 1234</li>
                <li><i class="fa-solid fa-envelope"></i> support@techzone.vn</li>
            </ul>
            <form class="footer-newsletter" data-home-newsletter>
                <input type="email" required placeholder="Nhận tin khuyến mãi">
                <button type="submit" aria-label="Đăng ký nhận tin"><i class="fa-solid fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> TechZone. All rights reserved.</p>
            <div class="payment-methods">
                <i class="fa-brands fa-cc-visa"></i>
                <i class="fa-brands fa-cc-mastercard"></i>
                <i class="fa-brands fa-cc-paypal"></i>
            </div>
        </div>
    </div>
</footer>

<button class="back-to-top" type="button" data-back-to-top aria-label="Lên đầu trang">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= asset('js/app.js') ?>?v=20260518-ui2"></script>
<script src="<?= asset('js/product-detail.js') ?>?v=20260519-dynamic"></script>
<script src="<?= asset('js/news.js') ?>?v=20260518-news"></script>
<script src="<?= asset('js/contact.js') ?>?v=20260518-contact"></script>
<script src="<?= asset('js/home.js') ?>?v=20260519-dynamic"></script>
<script src="<?= asset('js/about.js') ?>?v=20260518-about"></script>
<script src="<?= asset('js/products.js') ?>?v=20260518-products"></script>
</body>
</html>
