<?php
$fallbackImage = 'landing_monitor.png';
$fallbackImageUrl = upload_url($fallbackImage);
$thumbnail = (string) ($product['thumbnail'] ?? '');
$mainImage = $thumbnail !== '' && $thumbnail !== 'products/default.svg' ? $thumbnail : $fallbackImage;

$gallery = [];
$pushGallery = static function (?string $path) use (&$gallery): void {
    $path = trim((string) $path);
    if ($path !== '' && !in_array($path, $gallery, true)) {
        $gallery[] = $path;
    }
};
$pushGallery($mainImage);
foreach (($images ?? []) as $image) {
    $pushGallery($image['image_path'] ?? '');
}
if (!$gallery) {
    $gallery[] = $fallbackImage;
}
$visibleGallery = array_slice($gallery, 0, 5);
$hiddenGalleryCount = max(0, count($gallery) - count($visibleGallery));

$productId = (int) ($product['id'] ?? 0);
$productName = trim((string) ($product['name'] ?? 'Sản phẩm TechZone'));
$currentPrice = (float) (($product['sale_price'] ?? 0) ?: ($product['price'] ?? 0));
$originalPrice = (float) ($product['price'] ?? 0);
$saving = max(0, $originalPrice - $currentPrice);
$discount = $saving > 0 ? (int) round(($saving / max($originalPrice, 1)) * 100) : 0;
$sold = (int) ($product['sold_count'] ?? 0);
$rating = (float) ($product['rating_avg'] ?? $product['avg_rating'] ?? 0);
$reviewCount = max(count($reviews ?? []), (int) ($product['review_count'] ?? 0));
$stock = (int) ($product['stock'] ?? 0);
$categoryName = $product['category_name'] ?? 'Sản phẩm';
$categorySlug = $product['category_slug'] ?? '';
$categoryUrl = $categorySlug !== '' ? url('products?category=' . $categorySlug) : url('products');
$brandName = $product['brand_name'] ?? 'TechZone';
$brandSlug = $product['brand_slug'] ?? '';

$allSpecs = array_values($specs ?? []);
$highlightRows = array_values($highlightSpecs ?? []);
if (!$highlightRows) {
    $highlightRows = array_values(array_filter($allSpecs, static fn (array $spec): bool => !empty($spec['is_highlight'])));
}
if (!$highlightRows) {
    $highlightRows = array_slice($allSpecs, 0, 6);
}

$dynamicFallbackSpecs = [];
foreach (['cpu' => 'CPU', 'ram' => 'RAM', 'vga' => 'VGA', 'storage' => 'Ổ cứng'] as $field => $label) {
    if (!empty($product[$field])) {
        $dynamicFallbackSpecs[] = [
            'spec_name' => $label,
            'spec_value' => $product[$field],
            'spec_icon' => $field === 'cpu' ? 'fa-microchip' : ($field === 'ram' ? 'fa-memory' : ($field === 'vga' ? 'fa-tv' : 'fa-hard-drive')),
        ];
    }
}
if (!$highlightRows) {
    $highlightRows = $dynamicFallbackSpecs;
}
$sideSpecs = $allSpecs ?: $dynamicFallbackSpecs;
$photoSpecs = array_slice($highlightRows, 0, 4);

$serviceRows = array_values($serviceFeatures ?? []);
$miniServices = array_slice($serviceRows, 0, 3);
$benefitRows = array_slice($serviceRows, 0, 4);
$productBadges = array_values(array_filter($badges ?? [], static fn ($badge): bool => is_array($badge) && trim((string) ($badge['name'] ?? '')) !== ''));
$optionGroups = array_values($optionGroups ?? []);
$promoBanners = array_values($productSidebarBanners ?? []);
$activeFlashSale = $activeFlashSale ?? null;
$flashItems = array_values($activeFlashSale['items'] ?? []);
$flashEnd = (string) ($activeFlashSale['active_end'] ?? '');

$promoRows = [];
foreach (array_slice($flashItems, 0, 3) as $item) {
    $promoRows[] = [
        'icon' => 'fa-bolt',
        'text' => ($item['name'] ?? 'Sản phẩm Flash Sale') . ' chỉ còn ' . money($item['sale_price'] ?? $item['price'] ?? 0),
    ];
}
foreach (array_slice($promoBanners, 0, 3) as $banner) {
    $promoRows[] = [
        'icon' => 'fa-gift',
        'text' => trim(($banner['title'] ?? '') . (!empty($banner['subtitle']) ? ' - ' . $banner['subtitle'] : '')),
    ];
}
if (!$promoRows && $saving > 0) {
    $promoRows[] = ['icon' => 'fa-tag', 'text' => 'Tiết kiệm ' . money($saving) . ' so với giá niêm yết'];
}
?>

<div class="tz-product-page">
    <section class="tz-product-shell">
        <div class="tz-detail-container">
            <nav class="tz-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= url('/') ?>"><i class="fa-solid fa-house"></i> Trang chủ</a>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="<?= e($categoryUrl) ?>"><?= e($categoryName) ?></a>
                <?php if ($brandSlug): ?>
                    <i class="fa-solid fa-chevron-right"></i>
                    <a href="<?= url('products?brand=' . $brandSlug) ?>"><?= e($brandName) ?></a>
                <?php endif; ?>
                <i class="fa-solid fa-chevron-right"></i>
                <strong><?= e($productName) ?></strong>
            </nav>

            <div class="tz-product-layout">
                <section class="tz-product-gallery">
                    <div class="tz-thumb-rail" data-product-thumbs>
                        <?php foreach ($visibleGallery as $index => $path): ?>
                            <button class="tz-thumb <?= $index === 0 ? 'is-active' : '' ?>" type="button" data-image="<?= e(upload_url($path)) ?>" aria-label="Ảnh sản phẩm <?= $index + 1 ?>">
                                <img src="<?= e(upload_url($path)) ?>" data-fallback-src="<?= e($fallbackImageUrl) ?>" alt="<?= e($productName) ?>" loading="lazy">
                                <?php if ($hiddenGalleryCount > 0 && $index === count($visibleGallery) - 1): ?><span>+<?= $hiddenGalleryCount ?></span><?php endif; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="tz-main-photo">
                        <span class="tz-brand-badge"><?= e(mb_strtoupper($brandName)) ?></span>
                        <?php if ($productBadges): ?>
                            <div class="tz-db-badges">
                                <?php foreach (array_slice($productBadges, 0, 3) as $badge): ?>
                                    <span style="background: <?= e($badge['bg_color'] ?? '#EF233C') ?>; color: <?= e($badge['text_color'] ?? '#FFFFFF') ?>;">
                                        <?php if (!empty($badge['icon'])): ?><i class="fa-solid <?= e($badge['icon']) ?>"></i><?php endif; ?>
                                        <?= e($badge['name']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <button type="button" class="tz-favorite-float" data-wishlist data-product-id="<?= $productId ?>" aria-label="Thêm yêu thích">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                        <img id="mainImage" class="main-image" src="<?= e(upload_url($visibleGallery[0])) ?>" data-fallback-src="<?= e($fallbackImageUrl) ?>" alt="<?= e($productName) ?>" loading="eager" decoding="async" data-product-main-image>
                        <?php if ($photoSpecs): ?>
                            <div class="tz-photo-specs">
                                <?php foreach ($photoSpecs as $spec): ?>
                                    <span><i class="fa-solid <?= e(($spec['spec_icon'] ?? '') ?: 'fa-circle-info') ?>"></i> <?= e($spec['spec_value'] ?? '') ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="tz-product-info">
                    <div class="tz-brand-kicker"><?= e(mb_strtoupper($brandName)) ?></div>
                    <h1><?= e($productName) ?></h1>

                    <div class="tz-rating-row">
                        <span class="tz-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?><i class="fa-solid fa-star <?= $rating > 0 && $i <= round($rating) ? 'is-on' : '' ?>"></i><?php endfor; ?>
                        </span>
                        <strong><?= $rating > 0 ? number_format($rating, 1) : 'Chưa có đánh giá' ?></strong>
                        <?php if ($rating > 0): ?><span>(<?= $reviewCount ?> đánh giá)</span><?php endif; ?>
                        <i class="tz-divider"></i>
                        <span>Đã bán <?= $sold ?></span>
                        <i class="tz-divider"></i>
                        <span class="tz-stock <?= $stock > 0 ? 'is-in' : 'is-out' ?>"><i class="fa-solid fa-check"></i> <?= $stock > 0 ? 'Còn hàng' : 'Hết hàng' ?></span>
                    </div>

                    <div class="tz-price-row">
                        <strong><?= $currentPrice > 0 ? money($currentPrice) : 'Liên hệ' ?></strong>
                        <?php if ($discount > 0): ?><span>-<?= $discount ?>%</span><?php endif; ?>
                    </div>
                    <?php if ($saving > 0): ?>
                        <div class="tz-saving-row">
                            <del><?= money($originalPrice) ?></del>
                            <span>Tiết kiệm: <strong><?= money($saving) ?></strong></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($promoRows): ?>
                        <div class="tz-promo-box">
                            <div class="tz-promo-head">
                                <strong><i class="fa-solid fa-gift"></i> <?= e($activeFlashSale['display_title'] ?? 'Ưu đãi hôm nay') ?></strong>
                                <?php if ($flashEnd): ?>
                                    <span><i class="fa-regular fa-clock"></i> Kết thúc sau: <b data-product-countdown data-deadline="<?= e($flashEnd) ?>"></b></span>
                                <?php endif; ?>
                            </div>
                            <ul>
                                <?php foreach (array_slice($promoRows, 0, 3) as $row): ?>
                                    <li><i class="fa-solid <?= e($row['icon']) ?>"></i> <?= e($row['text']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form class="tz-buy-form" method="post" action="<?= url('cart/add') ?>" data-ajax-cart>
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= $productId ?>">
                        <input type="hidden" name="qty" value="1">

                        <?php if ($optionGroups): ?>
                            <div class="tz-option-groups">
                                <?php foreach ($optionGroups as $group): ?>
                                    <div class="tz-option-row">
                                        <strong><?= e($group['group_name'] ?? 'Tùy chọn') ?></strong>
                                        <div>
                                            <?php foreach (($group['values'] ?? []) as $value): ?>
                                                <button class="tz-option-pill <?= !empty($value['is_default']) ? 'is-active' : '' ?>" type="button" data-price-adjustment="<?= (float) ($value['price_adjustment'] ?? 0) ?>">
                                                    <?= e($value['value_name'] ?? 'Tùy chọn') ?>
                                                    <?php if ((float) ($value['price_adjustment'] ?? 0) !== 0.0): ?>
                                                        <small><?= money((float) ($value['price_adjustment'] ?? 0)) ?></small>
                                                    <?php endif; ?>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="tz-buy-actions">
                            <button class="tz-btn tz-btn-outline" type="submit" <?= $stock > 0 ? '' : 'disabled' ?>>
                                <i class="fa-solid fa-cart-shopping"></i> Thêm vào giỏ
                            </button>
                            <button class="tz-btn tz-btn-red" type="button" data-buy-now-action <?= $stock > 0 ? '' : 'disabled' ?>>
                                <i class="fa-solid fa-bolt"></i> Mua ngay
                            </button>
                        </div>
                    </form>

                    <?php if ($miniServices): ?>
                        <div class="tz-mini-services">
                            <?php foreach ($miniServices as $item): ?>
                                <div>
                                    <i class="fa-solid <?= e(($item['icon'] ?? '') ?: 'fa-circle-check') ?>"></i>
                                    <span><strong><?= e($item['title'] ?? 'Dịch vụ TechZone') ?></strong><small><?= e($item['description'] ?? '') ?></small></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <aside class="tz-product-sidebar">
                    <div class="tz-side-card">
                        <h2>Thông tin sản phẩm</h2>
                        <div class="tz-side-specs">
                            <?php foreach (array_slice($sideSpecs, 0, 7) as $spec): ?>
                                <div>
                                    <i class="fa-solid <?= e(($spec['spec_icon'] ?? '') ?: 'fa-circle-info') ?>"></i>
                                    <span><?= e($spec['spec_name'] ?? '') ?>: <strong><?= e($spec['spec_value'] ?? '') ?></strong></span>
                                </div>
                            <?php endforeach; ?>
                            <?php if (!$sideSpecs): ?>
                                <p class="tz-muted">Chưa có thông số hiển thị nhanh.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="tz-chat-card">
                        <div class="tz-chat-head">
                            <div class="tz-avatar">TZ</div>
                            <div>
                                <strong>Tư vấn nhanh</strong>
                                <span>Online - Sẵn sàng hỗ trợ</span>
                            </div>
                            <div class="tz-chat-icons">
                                <i class="fa-solid fa-phone"></i>
                                <i class="fa-brands fa-facebook-messenger"></i>
                            </div>
                        </div>
                        <button type="button" data-product-chat>Chat với chúng tôi</button>
                    </div>
                </aside>
            </div>

            <?php if ($benefitRows): ?>
                <div class="tz-benefit-strip">
                    <?php foreach ($benefitRows as $item): ?>
                        <div>
                            <i class="fa-solid <?= e(($item['icon'] ?? '') ?: 'fa-circle-check') ?>"></i>
                            <span><strong><?= e($item['title'] ?? 'Dịch vụ TechZone') ?></strong><small><?= e($item['description'] ?? '') ?></small></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="tz-lower-section">
        <div class="tz-detail-container tz-lower-grid">
            <div class="tz-highlight-box">
                <h2>Thông số nổi bật</h2>
                <?php if ($highlightRows): ?>
                    <div class="tz-highlight-specs">
                        <?php foreach (array_slice($highlightRows, 0, 6) as $spec): ?>
                            <div>
                                <i class="fa-solid <?= e(($spec['spec_icon'] ?? '') ?: 'fa-circle-info') ?>"></i>
                                <strong><?= e($spec['spec_value'] ?? '') ?></strong>
                                <span><?= e($spec['spec_name'] ?? '') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="tz-muted">Chưa có thông số nổi bật.</p>
                <?php endif; ?>

                <div class="tz-tabs-wrap">
                    <div class="tz-tab-menu" data-detail-tabs>
                        <button class="is-active" type="button" data-tab-target="description">Mô tả sản phẩm</button>
                        <button type="button" data-tab-target="specs">Thông số kỹ thuật</button>
                        <button type="button" data-tab-target="reviews">Đánh giá</button>
                        <button type="button" data-tab-target="qa">Hỏi đáp</button>
                    </div>

                    <div class="tz-tab-content">
                        <section class="tz-tab-panel is-active" data-tab-panel="description">
                            <h3>Mô tả sản phẩm</h3>
                            <p><?= nl2br(e($product['description'] ?? $product['short_description'] ?? '')) ?></p>
                        </section>

                        <section class="tz-tab-panel" data-tab-panel="specs">
                            <h3>Thông số kỹ thuật</h3>
                            <?php if (!$allSpecs): ?>
                                <p class="tz-muted">Chưa có thông số kỹ thuật chi tiết.</p>
                            <?php else: ?>
                                <div class="tz-spec-table">
                                    <?php foreach ($allSpecs as $spec): ?>
                                        <div><span><?= e($spec['spec_name'] ?? '') ?></span><strong><?= e($spec['spec_value'] ?? '') ?></strong></div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </section>

                        <section class="tz-tab-panel" data-tab-panel="reviews">
                            <h3>Đánh giá khách hàng</h3>
                            <?php if (empty($reviews)): ?>
                                <div class="tz-empty-review"><i class="fa-regular fa-comment-dots"></i><span>Sản phẩm chưa có đánh giá nào.</span></div>
                            <?php endif; ?>
                            <?php foreach (($reviews ?? []) as $review): ?>
                                <?php $reviewRating = max(1, min(5, (int) ($review['rating'] ?? 5))); ?>
                                <article class="tz-review-card">
                                    <div>
                                        <strong><?= e($review['user_name'] ?? 'Khách hàng TechZone') ?></strong>
                                        <span><?= str_repeat('★', $reviewRating) ?><?= str_repeat('☆', 5 - $reviewRating) ?></span>
                                    </div>
                                    <p><?= e($review['comment'] ?? '') ?></p>
                                </article>
                            <?php endforeach; ?>
                            <form class="tz-review-form" method="post" action="<?= url('reviews/store') ?>" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= $productId ?>">
                                <select name="rating">
                                    <option value="5">★★★★★ 5 sao - Tuyệt vời</option>
                                    <option value="4">★★★★☆ 4 sao - Rất tốt</option>
                                    <option value="3">★★★☆☆ 3 sao - Bình thường</option>
                                    <option value="2">★★☆☆☆ 2 sao - Tạm được</option>
                                    <option value="1">★☆☆☆☆ 1 sao - Không hài lòng</option>
                                </select>
                                <input type="file" name="image" accept="image/png,image/jpeg,image/webp">
                                <textarea name="comment" required placeholder="Chia sẻ cảm nhận của bạn..."></textarea>
                                <button class="tz-btn tz-btn-red" type="submit">Gửi đánh giá</button>
                            </form>
                        </section>

                        <section class="tz-tab-panel" data-tab-panel="qa">
                            <h3>Hỏi đáp sản phẩm</h3>
                            <div class="tz-qa-box">
                                <i class="fa-regular fa-comments"></i>
                                <div>
                                    <strong>Bạn cần tư vấn thêm?</strong>
                                    <p>TechZone hỗ trợ tư vấn cấu hình, bảo hành và phương thức thanh toán phù hợp.</p>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

            <aside class="tz-related-box">
                <div class="tz-related-heading">
                    <h2>Sản phẩm tương tự</h2>
                    <a href="<?= e($categoryUrl) ?>">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <?php if (!empty($related)): ?>
                    <div class="tz-related-grid">
                        <?php foreach (array_slice($related, 0, 3) as $relatedProduct): ?>
                            <?php $product = $relatedProduct; require __DIR__ . '/card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="tz-related-empty">Chưa có sản phẩm tương tự.</div>
                <?php endif; ?>
            </aside>
        </div>
    </section>
</div>
