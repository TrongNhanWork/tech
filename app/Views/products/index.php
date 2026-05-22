<?php
$filters = array_merge([
    'q' => '',
    'category' => '',
    'brand' => '',
    'min_price' => '',
    'max_price' => '',
    'in_stock' => 0,
    'stock_status' => '',
    'sale' => 0,
    'new' => 0,
    'hot' => 0,
    'min_rating' => '',
    'ram' => '',
    'cpu' => '',
    'vga' => '',
    'storage' => '',
    'color' => '',
    'sort' => 'newest',
], $filters ?? []);

$currentQuery = $_GET;
unset($currentQuery['url']);
$currentView = in_array($_GET['view'] ?? 'grid', ['grid', 'list'], true) ? (string) ($_GET['view'] ?? 'grid') : 'grid';
$categoryMap = array_column($categories, 'name', 'slug');
$brandMap = array_column($brands, 'name', 'slug');

$makeUrl = static function (array $overrides = [], array $remove = []) use ($currentQuery): string {
    $query = $currentQuery;
    foreach ($remove as $key) {
        unset($query[$key]);
    }
    foreach ($overrides as $key => $value) {
        if ($value === null || $value === '') {
            unset($query[$key]);
            continue;
        }
        $query[$key] = $value;
    }
    unset($query['url']);
    return url('products' . ($query ? '?' . http_build_query($query) : ''));
};

$renderHidden = static function (array $query, array $exclude = []): void {
    foreach ($query as $key => $value) {
        if ($key === 'url' || in_array($key, $exclude, true) || $value === '' || $value === null) {
            continue;
        }
        if (is_array($value)) {
            continue;
        }
        echo '<input type="hidden" name="' . e($key) . '" value="' . e($value) . '">' . PHP_EOL;
    }
};

$moneyShort = static function (mixed $value): string {
    if ($value === '' || $value === null) {
        return '';
    }
    return money((float) $value);
};

$activeChips = [];
if ($filters['q'] !== '') {
    $activeChips[] = ['label' => 'Từ khóa: ' . $filters['q'], 'url' => $makeUrl([], ['q', 'page'])];
}
if ($filters['category'] !== '') {
    $activeChips[] = ['label' => 'Danh mục: ' . ($categoryMap[$filters['category']] ?? $filters['category']), 'url' => $makeUrl([], ['category', 'page'])];
}
if ($filters['brand'] !== '') {
    $activeChips[] = ['label' => 'Thương hiệu: ' . ($brandMap[$filters['brand']] ?? $filters['brand']), 'url' => $makeUrl([], ['brand', 'page'])];
}
if ($filters['min_price'] !== '' || $filters['max_price'] !== '') {
    $activeChips[] = ['label' => 'Giá: ' . ($moneyShort($filters['min_price']) ?: '0đ') . ' - ' . ($moneyShort($filters['max_price']) ?: 'không giới hạn'), 'url' => $makeUrl([], ['min_price', 'max_price', 'page'])];
}
if ($filters['stock_status'] === 'in' || $filters['in_stock']) {
    $activeChips[] = ['label' => 'Còn hàng', 'url' => $makeUrl(['stock_status' => null, 'in_stock' => null], ['page'])];
}
if ($filters['stock_status'] === 'out') {
    $activeChips[] = ['label' => 'Hết hàng', 'url' => $makeUrl(['stock_status' => null], ['page'])];
}
if ($filters['min_rating'] !== '') {
    $activeChips[] = ['label' => 'Từ ' . $filters['min_rating'] . ' sao', 'url' => $makeUrl([], ['min_rating', 'page'])];
}
foreach (['sale' => 'Đang giảm giá', 'new' => 'Sản phẩm mới', 'hot' => 'Sản phẩm hot'] as $key => $label) {
    if (!empty($filters[$key])) {
        $activeChips[] = ['label' => $label, 'url' => $makeUrl([$key => null], ['page'])];
    }
}
foreach (['ram' => 'RAM', 'cpu' => 'CPU', 'vga' => 'VGA', 'storage' => 'Lưu trữ', 'color' => 'Màu sắc'] as $key => $label) {
    if ($filters[$key] !== '') {
        $activeChips[] = ['label' => $label . ': ' . $filters[$key], 'url' => $makeUrl([], [$key, 'page'])];
    }
}

$priceRanges = [
    ['Dưới 1 triệu', '', '1000000'],
    ['1 - 5 triệu', '1000000', '5000000'],
    ['5 - 10 triệu', '5000000', '10000000'],
    ['10 - 20 triệu', '10000000', '20000000'],
    ['Trên 20 triệu', '20000000', ''],
];

$pages = (int) ceil($total / $limit);
$showingFrom = $total > 0 ? (($page - 1) * $limit) + 1 : 0;
$showingTo = min((int) $total, $page * $limit);
?>

<div class="tz-products-page" data-products-page>
    <section class="products-hero reveal">
        <div class="products-container products-hero-grid">
            <div>
                <nav class="products-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?= url('/') ?>">Trang chủ</a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <span>Sản phẩm</span>
                </nav>
                <span class="products-eyebrow">TechZone Catalog</span>
                <h1>Tất cả sản phẩm</h1>
                <p>Khám phá laptop, PC gaming, màn hình, linh kiện và phụ kiện công nghệ chính hãng.</p>
            </div>
            <div class="products-hero-card">
                <i class="fa-solid fa-microchip"></i>
                <strong><?= (int) $total ?></strong>
                <span>sản phẩm phù hợp với bộ lọc hiện tại</span>
            </div>
        </div>
    </section>

    <section class="products-section">
        <div class="products-container">
            <div class="products-toolbar reveal">
                <div class="products-result-count">
                    <span>Hiển thị <?= (int) $showingFrom ?> - <?= (int) $showingTo ?></span>
                    <strong><?= (int) $total ?> sản phẩm</strong>
                </div>

                <form class="products-toolbar-search" action="<?= url('products') ?>" method="get" data-show-skeleton="products">
                    <input type="hidden" name="url" value="products">
                    <?php $renderHidden($currentQuery, ['q', 'page']); ?>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm laptop, màn hình, RTX, SSD...">
                </form>

                <form class="products-sort-form" action="<?= url('products') ?>" method="get" data-products-sort-form data-show-skeleton="products">
                    <input type="hidden" name="url" value="products">
                    <?php $renderHidden($currentQuery, ['sort', 'page']); ?>
                    <select name="sort" data-products-sort aria-label="Sắp xếp sản phẩm">
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Mặc định</option>
                        <option value="latest" <?= $filters['sort'] === 'latest' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                        <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                        <option value="best_seller" <?= $filters['sort'] === 'best_seller' ? 'selected' : '' ?>>Bán chạy</option>
                        <option value="rating" <?= $filters['sort'] === 'rating' ? 'selected' : '' ?>>Đánh giá cao</option>
                        <option value="sale" <?= $filters['sort'] === 'sale' ? 'selected' : '' ?>>Đang khuyến mãi</option>
                    </select>
                </form>

                <div class="products-view-toggle" aria-label="Đổi kiểu hiển thị">
                    <a href="<?= $makeUrl(['view' => 'grid'], ['page']) ?>" class="<?= $currentView === 'grid' ? 'active' : '' ?>" data-products-view="grid"><i class="fa-solid fa-grip"></i></a>
                    <a href="<?= $makeUrl(['view' => 'list'], ['page']) ?>" class="<?= $currentView === 'list' ? 'active' : '' ?>" data-products-view="list"><i class="fa-solid fa-list"></i></a>
                </div>

                <button class="products-filter-open" type="button" data-filter-open>
                    <i class="fa-solid fa-sliders"></i>
                    Bộ lọc
                </button>
            </div>

            <?php if ($activeChips): ?>
                <div class="products-active-filters reveal">
                    <span>Đang lọc:</span>
                    <?php foreach ($activeChips as $chip): ?>
                        <a href="<?= e($chip['url']) ?>"><?= e($chip['label']) ?> <i class="fa-solid fa-xmark"></i></a>
                    <?php endforeach; ?>
                    <a class="clear-all" href="<?= url('products') ?>">Xóa tất cả</a>
                </div>
            <?php endif; ?>

            <div class="products-layout">
                <aside class="products-filter-panel" data-filter-panel>
                    <div class="products-filter-head">
                        <div>
                            <span>Bộ lọc</span>
                            <strong>Tinh chỉnh sản phẩm</strong>
                        </div>
                        <button type="button" data-filter-close aria-label="Đóng bộ lọc"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <form method="get" action="<?= url('products') ?>" class="products-filter-form" data-show-skeleton="products">
                        <input type="hidden" name="url" value="products">
                        <?php if ($filters['sort'] !== ''): ?><input type="hidden" name="sort" value="<?= e($filters['sort']) ?>"><?php endif; ?>
                        <?php if ($currentView !== ''): ?><input type="hidden" name="view" value="<?= e($currentView) ?>"><?php endif; ?>
                        <?php if ($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>

                        <div class="filter-block">
                            <h3>Danh mục sản phẩm</h3>
                            <label class="filter-option">
                                <input type="radio" name="category" value="" <?= $filters['category'] === '' ? 'checked' : '' ?>>
                                <span>Tất cả danh mục</span>
                            </label>
                            <div class="filter-scroll">
                                <?php foreach ($categories as $category): ?>
                                    <label class="filter-option">
                                        <input type="radio" name="category" value="<?= e($category['slug']) ?>" <?= $filters['category'] === $category['slug'] ? 'checked' : '' ?>>
                                        <span><i class="fa-solid <?= e($category['icon'] ?? 'fa-microchip') ?>"></i><?= e($category['name']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="filter-block">
                            <h3>Thương hiệu</h3>
                            <label class="filter-option">
                                <input type="radio" name="brand" value="" <?= $filters['brand'] === '' ? 'checked' : '' ?>>
                                <span>Tất cả thương hiệu</span>
                            </label>
                            <div class="filter-scroll compact">
                                <?php foreach ($brands as $brand): ?>
                                    <label class="filter-option">
                                        <input type="radio" name="brand" value="<?= e($brand['slug']) ?>" <?= $filters['brand'] === $brand['slug'] ? 'checked' : '' ?>>
                                        <span><?= e($brand['name']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="filter-block">
                            <h3>Khoảng giá</h3>
                            <div class="filter-price-inputs">
                                <input name="min_price" inputmode="numeric" value="<?= e($filters['min_price']) ?>" placeholder="Từ">
                                <input name="max_price" inputmode="numeric" value="<?= e($filters['max_price']) ?>" placeholder="Đến">
                            </div>
                            <div class="filter-price-chips">
                                <?php foreach ($priceRanges as $range): ?>
                                    <?php $activeRange = (string) $filters['min_price'] === $range[1] && (string) $filters['max_price'] === $range[2]; ?>
                                    <a class="<?= $activeRange ? 'active' : '' ?>" href="<?= $makeUrl(['min_price' => $range[1], 'max_price' => $range[2]], ['page']) ?>"><?= e($range[0]) ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="filter-block">
                            <h3>Tình trạng</h3>
                            <label class="filter-option"><input type="radio" name="stock_status" value="" <?= $filters['stock_status'] === '' && !$filters['in_stock'] ? 'checked' : '' ?>><span>Tất cả</span></label>
                            <label class="filter-option"><input type="radio" name="stock_status" value="in" <?= $filters['stock_status'] === 'in' || $filters['in_stock'] ? 'checked' : '' ?>><span>Còn hàng</span></label>
                            <label class="filter-option"><input type="radio" name="stock_status" value="out" <?= $filters['stock_status'] === 'out' ? 'checked' : '' ?>><span>Hết hàng</span></label>
                        </div>

                        <div class="filter-block">
                            <h3>Đánh giá</h3>
                            <label class="filter-option"><input type="radio" name="min_rating" value="" <?= $filters['min_rating'] === '' ? 'checked' : '' ?>><span>Tất cả đánh giá</span></label>
                            <?php foreach ([5, 4, 3] as $rating): ?>
                                <label class="filter-option">
                                    <input type="radio" name="min_rating" value="<?= $rating ?>" <?= (string) $filters['min_rating'] === (string) $rating ? 'checked' : '' ?>>
                                    <span><?= str_repeat('★', $rating) ?><?= $rating < 5 ? ' trở lên' : '' ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="filter-block">
                            <h3>Khuyến mãi</h3>
                            <label class="filter-option"><input type="checkbox" name="sale" value="1" <?= $filters['sale'] ? 'checked' : '' ?>><span>Đang giảm giá</span></label>
                            <label class="filter-option"><input type="checkbox" name="new" value="1" <?= $filters['new'] ? 'checked' : '' ?>><span>Sản phẩm mới</span></label>
                            <label class="filter-option"><input type="checkbox" name="hot" value="1" <?= $filters['hot'] ? 'checked' : '' ?>><span>Sản phẩm hot</span></label>
                        </div>

                        <div class="filter-block">
                            <h3>Thông số nhanh</h3>
                            <div class="filter-spec-grid">
                                <input name="ram" value="<?= e($filters['ram']) ?>" placeholder="RAM">
                                <input name="cpu" value="<?= e($filters['cpu']) ?>" placeholder="CPU">
                                <input name="vga" value="<?= e($filters['vga']) ?>" placeholder="VGA">
                                <input name="storage" value="<?= e($filters['storage']) ?>" placeholder="Lưu trữ">
                            </div>
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="products-btn products-btn-red"><i class="fa-solid fa-filter"></i> Áp dụng bộ lọc</button>
                            <a href="<?= url('products') ?>" class="products-btn products-btn-light">Xóa bộ lọc</a>
                        </div>
                    </form>
                </aside>

                <main class="products-main">
                    <?php if (empty($products)): ?>
                        <div class="products-empty-state reveal">
                            <i class="fa-regular fa-face-frown-open"></i>
                            <h2>Không tìm thấy sản phẩm phù hợp</h2>
                            <p>Hãy thử xóa bộ lọc, giảm khoảng giá hoặc tìm bằng từ khóa khác.</p>
                            <a href="<?= url('products') ?>" class="products-btn products-btn-red">Xóa bộ lọc</a>
                        </div>
                    <?php else: ?>
                        <div class="product-grid products-grid <?= $currentView === 'list' ? 'is-list' : '' ?> stagger" data-products-grid data-skeleton-container="products">
                            <?php foreach ($products as $product): require __DIR__ . '/card.php'; endforeach; ?>
                        </div>

                        <?php if ($pages > 1): ?>
                            <nav class="products-pagination" aria-label="Phân trang sản phẩm">
                                <a class="page-arrow <?= $page <= 1 ? 'disabled' : '' ?>" href="<?= $page <= 1 ? '#' : $makeUrl(['page' => $page - 1]) ?>"><i class="fa-solid fa-chevron-left"></i></a>
                                <?php for ($i = 1; $i <= $pages; $i++): ?>
                                    <?php if ($i === 1 || $i === $pages || abs($i - $page) <= 2): ?>
                                        <a class="page-link <?= $i === $page ? 'active' : '' ?>" href="<?= $makeUrl(['page' => $i]) ?>"><?= $i ?></a>
                                    <?php elseif (abs($i - $page) === 3): ?>
                                        <span class="page-dots">...</span>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                <a class="page-arrow <?= $page >= $pages ? 'disabled' : '' ?>" href="<?= $page >= $pages ? '#' : $makeUrl(['page' => $page + 1]) ?>"><i class="fa-solid fa-chevron-right"></i></a>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </main>
            </div>
        </div>
    </section>

    <div class="products-filter-backdrop" data-filter-backdrop></div>
    <div class="products-mobile-bar">
        <button type="button" data-filter-open><i class="fa-solid fa-sliders"></i><span>Bộ lọc</span></button>
        <a href="#top" data-products-scroll-top><i class="fa-solid fa-arrow-up-wide-short"></i><span>Lên đầu</span></a>
        <a href="<?= url('cart') ?>"><i class="fa-solid fa-cart-shopping"></i><span>Giỏ hàng</span></a>
    </div>
</div>
