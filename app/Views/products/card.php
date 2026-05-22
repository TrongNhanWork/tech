<?php
$regularPrice = (float) ($product['price'] ?? 0);
$salePrice = (float) ($product['sale_price'] ?? 0);
$finalPrice = $salePrice > 0 ? $salePrice : $regularPrice;
$discount = $salePrice > 0 && $regularPrice > 0 ? (int) round((1 - ($salePrice / $regularPrice)) * 100) : 0;
$rating = (float) ($product['rating_avg'] ?? $product['avg_rating'] ?? 0);
$reviewCount = (int) ($product['review_count'] ?? 0);
$stock = (int) ($product['stock'] ?? 0);
$isNew = !empty($product['created_at']) && strtotime((string) $product['created_at']) >= strtotime('-30 days');
$isHot = !empty($product['is_featured']) || (int) ($product['sold_count'] ?? 0) >= 20;
$dbBadges = array_values(array_filter($product['badges'] ?? [], static fn ($badge): bool => is_array($badge) && trim((string) ($badge['name'] ?? '')) !== ''));
$productId = (int) ($product['id'] ?? 0);
$thumbnail = trim((string) ($product['thumbnail'] ?? ''));
$image = upload_url($thumbnail !== '' ? $thumbnail : 'products/default.svg');
$fallbackImage = upload_url('products/default.svg');
$name = trim((string) ($product['name'] ?? 'Sản phẩm TechZone'));
$slug = trim((string) ($product['slug'] ?? ''));
$detailUrl = $slug !== '' ? url('product?slug=' . $slug) : url('products');
$brandName = trim((string) ($product['brand_name'] ?? 'TechZone'));
$categoryName = trim((string) ($product['category_name'] ?? 'Chưa phân loại'));
$shortDescription = trim((string) ($product['short_description'] ?? ''));
$description = trim((string) ($product['description'] ?? ''));
$quickDescription = $shortDescription !== '' ? $shortDescription : $description;
?>

<article class="product-card reveal"
    data-product-card
    data-product-id="<?= $productId ?>"
    data-quick-name="<?= e($name) ?>"
    data-quick-price="<?= e($finalPrice > 0 ? money($finalPrice) : 'Liên hệ') ?>"
    data-quick-old-price="<?= $salePrice > 0 ? e(money($regularPrice)) : '' ?>"
    data-quick-image="<?= e($image) ?>"
    data-quick-url="<?= e($detailUrl) ?>"
    data-quick-rating="<?= e($rating > 0 ? number_format($rating, 1) : '') ?>"
    data-quick-stock="<?= $stock ?>"
    data-quick-brand="<?= e($brandName) ?>"
    data-quick-desc="<?= e(excerpt($quickDescription !== '' ? $quickDescription : 'Thông tin sản phẩm đang được cập nhật.', 150)) ?>">
    <a class="product-media" href="<?= e($detailUrl) ?>">
        <img src="<?= e($image) ?>" data-fallback-src="<?= e($fallbackImage) ?>" alt="<?= e($name) ?>" loading="lazy" decoding="async">
        <span class="product-badges">
            <?php if ($dbBadges): ?>
                <?php foreach (array_slice($dbBadges, 0, 3) as $badge): ?>
                    <span style="background: <?= e($badge['bg_color'] ?? '#EF233C') ?>; color: <?= e($badge['text_color'] ?? '#FFFFFF') ?>;">
                        <?php if (!empty($badge['icon'])): ?><i class="fa-solid <?= e($badge['icon']) ?>"></i><?php endif; ?> <?= e($badge['name']) ?>
                    </span>
                <?php endforeach; ?>
            <?php else: ?>
                <?php if ($salePrice > 0): ?><span class="sale-badge">-<?= $discount ?>%</span><?php endif; ?>
                <?php if ($isHot): ?><span class="hot-badge">HOT</span><?php endif; ?>
                <?php if ($isNew): ?><span class="new-badge">NEW</span><?php endif; ?>
            <?php endif; ?>
        </span>
        <span class="stock-badge <?= $stock > 0 ? 'in-stock' : 'out-stock' ?>"><?= $stock > 0 ? 'Còn hàng' : 'Hết hàng' ?></span>
        <span class="quick-pill" role="button" tabindex="0" data-quick-view><i class="fa-solid fa-bolt"></i> Xem nhanh</span>
    </a>
    <div class="product-body">
        <span class="meta"><?= e($brandName) ?> / <?= e($categoryName) ?></span>
        <h3><a href="<?= e($detailUrl) ?>" title="<?= e($name) ?>"><?= e($name) ?></a></h3>
        <p><?= e(excerpt($quickDescription !== '' ? $quickDescription : 'Thông tin sản phẩm đang được cập nhật.', 92)) ?></p>
        <div class="rating">
            <?php if ($rating > 0): ?>
                <span class="stars"><i class="fa-solid fa-star"></i> <?= number_format($rating, 1) ?></span>
                <span><?= $reviewCount > 0 ? (int) $reviewCount . ' đánh giá' : 'Đã bán ' . (int) ($product['sold_count'] ?? 0) ?></span>
            <?php else: ?>
                <span>Chưa có đánh giá</span>
                <span><?= (int) ($product['sold_count'] ?? 0) > 0 ? 'Đã bán ' . (int) ($product['sold_count'] ?? 0) : '' ?></span>
            <?php endif; ?>
        </div>
        <div class="price-row">
            <strong><?= $finalPrice > 0 ? money($finalPrice) : 'Liên hệ' ?></strong>
            <?php if ($salePrice > 0): ?>
                <del><?= money($regularPrice) ?></del>
            <?php endif; ?>
        </div>
        <div class="product-spec-mini">
            <?php if (!empty($product['cpu'])): ?><span><?= e($product['cpu']) ?></span><?php endif; ?>
            <?php if (!empty($product['ram'])): ?><span><?= e($product['ram']) ?></span><?php endif; ?>
            <?php if (!empty($product['vga'])): ?><span><?= e($product['vga']) ?></span><?php endif; ?>
            <?php if (!empty($product['storage'])): ?><span><?= e($product['storage']) ?></span><?php endif; ?>
        </div>
        <div class="card-actions">
            <form method="post" action="<?= url('cart/add') ?>" data-ajax-cart>
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $productId ?>">
                <button class="btn btn-primary" type="submit" <?= $stock <= 0 ? 'disabled' : '' ?>><i class="fa-solid fa-cart-plus"></i> Thêm giỏ</button>
            </form>
            <button class="btn icon-only" type="button" data-wishlist data-product-id="<?= $productId ?>" aria-label="Thêm yêu thích"><i class="fa-regular fa-heart"></i></button>
            <a class="btn product-detail-link" href="<?= e($detailUrl) ?>">Chi tiết</a>
        </div>
    </div>
</article>
