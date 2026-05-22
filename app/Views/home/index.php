<?php
$allProducts = [];
foreach (array_merge($featured, $newProducts, $saleProducts) as $item) {
    if (isset($item['id'])) {
        $allProducts[(int) $item['id']] = $item;
    }
}
$allProducts = array_values($allProducts);

$bannerUrl = static function (?array $banner, string $fallback = 'products'): string {
    $link = trim((string) ($banner['link'] ?? $fallback));
    if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
        return $link;
    }
    return url($link ?: $fallback);
};

$bannerImage = static function (?array $banner, string $fallback = 'landing_hero.png'): string {
    return upload_url(($banner['image'] ?? '') ?: $fallback);
};

$productImage = static function (?array $product, string $fallback = 'landing_monitor.png'): string {
    if (!$product) {
        return upload_url($fallback);
    }
    return upload_url(($product['thumbnail'] ?? '') ?: $fallback);
};

$discountPercent = static function (array $product): int {
    $price = (float) ($product['price'] ?? 0);
    $sale = (float) ($product['sale_price'] ?? 0);
    return $sale > 0 && $price > 0 ? max(0, (int) round((1 - $sale / $price) * 100)) : 0;
};

$pickByCategory = static function (array $products, array $keywords, int $limit = 6): array {
    $items = array_values(array_filter($products, static function (array $product) use ($keywords): bool {
        $haystack = mb_strtolower(($product['category_name'] ?? '') . ' ' . ($product['name'] ?? '') . ' ' . ($product['short_description'] ?? ''));
        foreach ($keywords as $keyword) {
            if (str_contains($haystack, mb_strtolower($keyword))) {
                return true;
            }
        }
        return false;
    }));
    return array_slice($items ?: $products, 0, $limit);
};

$heroMain = $homeHeroMain[0] ?? ['title' => 'Nâng cấp trải nghiệm game đỉnh cao', 'subtitle' => 'Hiệu năng mạnh mẽ, hình ảnh sắc nét và linh kiện chính hãng.', 'image' => 'landing_hero.png', 'link' => 'products'];
$sideBanners = $homeHeroSide ?: [
    ['title' => 'Laptop mới 2026', 'subtitle' => 'Hiệu năng vượt trội', 'image' => 'landing_hero.png', 'link' => 'products?category=laptop'],
    ['title' => 'PC Gaming', 'subtitle' => 'Sẵn sàng chiến mọi game', 'image' => 'landing_monitor.png', 'link' => 'products?category=pc-gaming'],
    ['title' => 'Voucher giảm giá', 'subtitle' => 'Giảm đến 2.000.000đ', 'image' => 'landing_keyboard.png', 'link' => 'products?sale=1'],
];
$middleBanner = $homeMiddleBanners[0] ?? ['title' => 'Build PC Gaming', 'subtitle' => 'Tự chọn linh kiện, kiểm tra tương thích, thêm toàn bộ vào giỏ', 'image' => 'landing_monitor.png', 'link' => 'build-pc'];
$serviceItems = $serviceFeatures ?: [];
$flashProducts = array_values(($activeFlashSale['items'] ?? null) ?: ($saleProducts ?: $featured ?: $allProducts));
$newSpotlight = $newProducts[0] ?? $featured[0] ?? $allProducts[0] ?? null;
$miniFlash = array_slice($flashProducts, 0, 3);
$sidebarCategories = $menuCategories ?: array_slice($categories, 0, 8);
$gamingGear = $pickByCategory($allProducts, ['bàn phím', 'chuột', 'tai nghe', 'phụ kiện', 'gear'], 6);
$laptopBest = $pickByCategory($allProducts, ['laptop', 'macbook'], 6);
$monitorGaming = $pickByCategory($allProducts, ['màn hình', 'monitor', 'odyssey'], 6);
$flashDeadline = $activeFlashSale['active_end'] ?? '';
?>

<div class="tz-home-page">
    <section class="home-hero">
        <div class="home-container home-hero-layout">
            <div class="home-hero-primary">
                <article class="home-main-banner reveal">
                    <div class="home-banner-copy">
                        <span><?= e($heroMain['eyebrow'] ?? 'TechZone Gaming') ?></span>
                        <h1><?= e($heroMain['title']) ?></h1>
                        <p><?= e($heroMain['subtitle'] ?? '') ?></p>
                        <a href="<?= $bannerUrl($heroMain) ?>" class="home-btn home-btn-red">Khám phá ngay</a>
                    </div>
                    <img src="<?= e($bannerImage($heroMain)) ?>" data-fallback-src="<?= e(upload_url('landing_hero.png')) ?>" alt="<?= e($heroMain['title']) ?>" loading="eager">
                    <div class="home-banner-dots" aria-hidden="true"><span></span><span></span><span class="is-active"></span></div>
                </article>

                <aside class="home-promo-stack reveal">
                    <?php foreach (array_slice($sideBanners, 0, 3) as $banner): ?>
                        <a href="<?= $bannerUrl($banner) ?>" class="home-promo-card">
                            <div>
                                <span><?= e($banner['title'] ?? 'TechZone') ?></span>
                                <strong><?= e(($banner['subtitle'] ?? '') !== '' ? $banner['subtitle'] : ($banner['title'] ?? 'Khuyến mãi công nghệ')) ?></strong>
                                <small>Xem ngay <i class="fa-solid fa-arrow-right"></i></small>
                            </div>
                            <img src="<?= e($bannerImage($banner, 'landing_monitor.png')) ?>" data-fallback-src="<?= e(upload_url('landing_monitor.png')) ?>" alt="<?= e($banner['title'] ?? 'TechZone') ?>" loading="lazy">
                        </a>
                    <?php endforeach; ?>
                </aside>

                <?php if ($serviceItems): ?>
                    <div class="home-service-strip reveal">
                        <?php foreach (array_slice($serviceItems, 0, 5) as $item): ?>
                            <div>
                                <i class="fa-solid <?= e($item['icon'] ?? 'fa-circle-check') ?>"></i>
                                <span><strong><?= e($item['title']) ?></strong><small><?= e($item['description'] ?? '') ?></small></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <section class="home-flash-section reveal" data-home-rail-wrap>
                    <div class="home-compact-head">
                        <div class="home-title-row">
                            <span><i class="fa-solid fa-fire"></i> <?= e($activeFlashSale['display_title'] ?? 'Flash Sale') ?></span>
                            <div class="home-inline-countdown" data-home-countdown data-deadline="<?= e($flashDeadline) ?>">
                                <small>Kết thúc sau:</small>
                                <strong data-hours>00</strong><b>:</b><strong data-minutes>00</strong><b>:</b><strong data-seconds>00</strong>
                            </div>
                        </div>
                        <div class="home-rail-actions">
                            <button type="button" data-rail-prev aria-label="Sản phẩm trước"><i class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" data-rail-next aria-label="Sản phẩm sau"><i class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                    <div class="home-product-rail home-flash-rail" data-home-rail>
                        <?php if ($flashProducts): ?>
                            <?php foreach (array_slice($flashProducts, 0, 10) as $product): require dirname(__DIR__) . '/products/card.php'; endforeach; ?>
                        <?php else: ?>
                            <div class="home-empty-rail">
                                <i class="fa-solid fa-bolt"></i>
                                <strong>Flash Sale đang được cập nhật</strong>
                                <span>Admin có thể thêm sản phẩm flash sale để hiển thị tại đây.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <aside class="home-right-sidebar reveal">
                <section class="home-sidebar-box home-new-box">
                    <div class="home-box-head">
                        <h2>Sản phẩm mới</h2>
                        <?php if ($newSpotlight && $discountPercent($newSpotlight) > 0): ?><span>-<?= $discountPercent($newSpotlight) ?>%</span><?php endif; ?>
                    </div>
                    <?php if ($newSpotlight): ?>
                        <?php
                        $newSpotlightName = trim((string) ($newSpotlight['name'] ?? 'Sản phẩm TechZone'));
                        $newSpotlightSlug = trim((string) ($newSpotlight['slug'] ?? ''));
                        $newSpotlightUrl = $newSpotlightSlug !== '' ? url('product?slug=' . $newSpotlightSlug) : url('products');
                        $newSpotlightPrice = (float) (($newSpotlight['sale_price'] ?? 0) ?: ($newSpotlight['price'] ?? 0));
                        ?>
                        <a href="<?= e($newSpotlightUrl) ?>" class="home-new-product">
                            <img src="<?= e($productImage($newSpotlight)) ?>" data-fallback-src="<?= e(upload_url('products/default.svg')) ?>" alt="<?= e($newSpotlightName) ?>" loading="lazy">
                            <strong><?= e($newSpotlightName) ?></strong>
                            <small><i class="fa-solid fa-star"></i> <?= number_format((float) ($newSpotlight['rating_avg'] ?? $newSpotlight['avg_rating'] ?? 5), 1) ?> (<?= (int) ($newSpotlight['review_count'] ?? $newSpotlight['sold_count'] ?? 0) ?>)</small>
                            <span><?= $newSpotlightPrice > 0 ? money($newSpotlightPrice) : 'Liên hệ' ?></span>
                            <?php if (!empty($newSpotlight['sale_price']) && !empty($newSpotlight['price'])): ?><del><?= money($newSpotlight['price']) ?></del><?php endif; ?>
                        </a>
                    <?php else: ?>
                        <div class="home-empty-mini">Chưa có sản phẩm mới.</div>
                    <?php endif; ?>
                </section>

                <section class="home-sidebar-box home-mini-sale" data-mini-sale>
                    <div class="home-box-head">
                        <h2><?= e($activeFlashSale['display_title'] ?? 'Flash Sale') ?></h2>
                        <div class="home-mini-arrows">
                            <button type="button" data-mini-prev aria-label="Trước"><i class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" data-mini-next aria-label="Sau"><i class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                    <div class="home-mini-sale-rail" data-mini-rail>
                        <?php if ($miniFlash): ?>
                            <?php foreach ($miniFlash as $product): ?>
                            <?php
                            $miniProductName = trim((string) ($product['name'] ?? 'Sản phẩm TechZone'));
                            $miniProductSlug = trim((string) ($product['slug'] ?? ''));
                            $miniProductUrl = $miniProductSlug !== '' ? url('product?slug=' . $miniProductSlug) : url('products');
                            $miniProductPrice = (float) (($product['sale_price'] ?? 0) ?: ($product['price'] ?? 0));
                            ?>
                            <a href="<?= e($miniProductUrl) ?>" class="home-mini-sale-card">
                                <?php if ($discountPercent($product) > 0): ?><span>-<?= $discountPercent($product) ?>%</span><?php endif; ?>
                                <img src="<?= e($productImage($product)) ?>" data-fallback-src="<?= e(upload_url('products/default.svg')) ?>" alt="<?= e($miniProductName) ?>" loading="lazy">
                                <strong><?= e($miniProductName) ?></strong>
                                <small><?= $miniProductPrice > 0 ? money($miniProductPrice) : 'Liên hệ' ?></small>
                            </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="home-empty-mini">Chưa có sản phẩm Flash Sale.</div>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="home-sidebar-box home-category-menu">
                    <h2>Menu danh mục</h2>
                    <div>
                        <?php foreach (array_slice($sidebarCategories, 0, 8) as $category): ?>
                            <a href="<?= url('products?category=' . $category['slug']) ?>">
                                <i class="fa-solid <?= e($category['icon'] ?? 'fa-microchip') ?>"></i>
                                <span><?= e($category['name']) ?></span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            </aside>
        </div>
    </section>

    <?php
    $sections = [
        ['Sản phẩm nổi bật', 'Những thiết bị được khách hàng TechZone quan tâm nhất.', $featured, 'products'],
        ['Sản phẩm mới', 'Hàng vừa cập bến showroom và kho online.', $newProducts, 'products?sort=newest'],
        ['Gaming gear', 'Phụ kiện gọn đẹp, phản hồi nhanh cho góc máy.', $gamingGear, 'products?category=phu-kien-cong-nghe'],
        ['Laptop bán chạy', 'Hiệu năng tốt, thiết kế đẹp và dễ nâng cấp.', $laptopBest, 'products?category=laptop'],
        ['Màn hình gaming', 'Tần số quét cao, màu sắc tốt, chơi game mượt.', $monitorGaming, 'products?category=man-hinh'],
    ];
    foreach ($sections as $section):
    ?>
        <section class="home-product-section reveal">
            <div class="home-container">
                <div class="home-section-head">
                    <div>
                        <span>TechZone Picks</span>
                        <h2><?= e($section[0]) ?></h2>
                        <p><?= e($section[1]) ?></p>
                    </div>
                    <a href="<?= url($section[3]) ?>">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="product-grid stagger" data-skeleton-container="products">
                    <?php foreach (array_slice($section[2], 0, 6) as $product): require dirname(__DIR__) . '/products/card.php'; endforeach; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>

    <section class="home-mid-banner reveal">
        <div class="home-container">
            <div class="home-wide-banner">
                <div>
                    <span><?= e($middleBanner['position'] ?? 'TechZone') ?></span>
                    <h2><?= e($middleBanner['title']) ?></h2>
                    <p><?= e($middleBanner['subtitle'] ?? '') ?></p>
                    <a href="<?= $bannerUrl($middleBanner, 'build-pc') ?>" class="home-btn home-btn-red">Khám phá ngay</a>
                </div>
                <img src="<?= e($bannerImage($middleBanner, 'landing_monitor.png')) ?>" data-fallback-src="<?= e(upload_url('landing_monitor.png')) ?>" alt="<?= e($middleBanner['title']) ?>" loading="lazy">
            </div>
        </div>
    </section>
</div>
