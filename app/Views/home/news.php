<?php
$posts = [
    [
        'category' => 'Tin công nghệ',
        'title' => 'Màn hình gaming 165Hz có còn là lựa chọn tốt trong năm 2026?',
        'excerpt' => 'Tần số quét cao, độ trễ thấp và tấm nền tốt đang trở thành tiêu chuẩn mới cho cả game thủ lẫn người làm việc sáng tạo.',
        'image' => upload_url('products/default.svg'),
        'date' => '18/05/2026',
        'author' => 'TechZone Editorial',
        'views' => 1860,
    ],
    [
        'category' => 'Đánh giá sản phẩm',
        'title' => 'Đánh giá nhanh laptop RTX 4060: hiệu năng mạnh, nhiệt độ ổn định',
        'excerpt' => 'Dòng laptop gaming tầm trung mới cân bằng tốt giữa hiệu năng, thiết kế và mức giá cho sinh viên công nghệ.',
        'image' => upload_url('landing_hero.png'),
        'date' => '16/05/2026',
        'author' => 'Minh Quân',
        'views' => 1290,
    ],
    [
        'category' => 'Mẹo mua hàng',
        'title' => 'Cách chọn SSD cho PC gaming: dung lượng, tốc độ và độ bền',
        'excerpt' => 'Không phải mọi SSD đều giống nhau. Hãy xem các tiêu chí quan trọng trước khi nâng cấp máy.',
        'image' => upload_url('landing_monitor.png'),
        'date' => '14/05/2026',
        'author' => 'An Nhiên',
        'views' => 980,
    ],
    [
        'category' => 'Khuyến mãi',
        'title' => 'Flash Sale cuối tuần: màn hình, phím cơ và chuột gaming giảm sâu',
        'excerpt' => 'Tổng hợp các deal đáng chú ý trong tuần, số lượng có hạn và áp dụng cho nhiều thương hiệu lớn.',
        'image' => upload_url('landing_keyboard.png'),
        'date' => '12/05/2026',
        'author' => 'TechZone Deals',
        'views' => 2440,
    ],
    [
        'category' => 'Hướng dẫn sử dụng',
        'title' => '5 bước tối ưu Windows sau khi build PC mới',
        'excerpt' => 'Từ driver, BIOS đến thiết lập hiệu năng, đây là checklist cơ bản giúp máy mới chạy ổn định hơn.',
        'image' => upload_url('landing_headset.png'),
        'date' => '10/05/2026',
        'author' => 'Hoàng Nam',
        'views' => 760,
    ],
    [
        'category' => 'Tin công nghệ',
        'title' => 'AI PC là gì và khi nào bạn nên nâng cấp?',
        'excerpt' => 'NPU đang dần xuất hiện trên laptop và desktop. Cùng TechZone tìm hiểu lợi ích thực tế cho người dùng phổ thông.',
        'image' => upload_url('products/default.svg'),
        'date' => '08/05/2026',
        'author' => 'TechZone Lab',
        'views' => 1510,
    ],
];

$featured = $posts[0];
$sideFeatured = array_slice($posts, 1, 4);
$latest = array_slice($posts, 0, 4);
$popular = $posts;
usort($popular, static fn (array $a, array $b): int => $b['views'] <=> $a['views']);
$categories = ['Tất cả', 'Tin công nghệ', 'Đánh giá sản phẩm', 'Mẹo mua hàng', 'Khuyến mãi', 'Hướng dẫn sử dụng'];
$tags = ['Build PC', 'Gaming Gear', 'Laptop', 'SSD', 'RTX', 'Màn hình', 'AI PC', 'Bảo hành'];
?>

<div class="tz-news-page">
    <section class="news-hero">
        <div class="news-container">
            <nav class="news-breadcrumb">
                <a href="<?= url('/') ?>">Trang chủ</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Tin tức</span>
            </nav>
            <div class="news-hero-grid">
                <div>
                    <span class="news-eyebrow">TechZone Magazine</span>
                    <h1>Tin tức công nghệ</h1>
                    <p>Cập nhật xu hướng công nghệ, đánh giá sản phẩm và mẹo mua sắm thông minh.</p>
                </div>
                <form class="news-search" data-news-search-form>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" placeholder="Tìm bài viết, sản phẩm, hướng dẫn..." data-news-search>
                    <button type="submit">Tìm kiếm</button>
                </form>
            </div>
        </div>
    </section>

    <section class="news-category-strip">
        <div class="news-container">
            <div class="news-chips" data-news-categories>
                <?php foreach ($categories as $index => $category): ?>
                    <button class="<?= $index === 0 ? 'is-active' : '' ?>" type="button" data-category="<?= e($category) ?>"><?= e($category) ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="news-featured-section reveal">
        <div class="news-container news-featured-grid">
            <article class="news-featured-card" data-news-card data-category="<?= e($featured['category']) ?>">
                <a class="news-image" href="#">
                    <img src="<?= e($featured['image']) ?>" alt="<?= e($featured['title']) ?>" loading="lazy">
                </a>
                <div class="news-featured-body">
                    <span class="news-badge"><?= e($featured['category']) ?></span>
                    <h2><a href="#"><?= e($featured['title']) ?></a></h2>
                    <p><?= e($featured['excerpt']) ?></p>
                    <div class="news-meta">
                        <span><i class="fa-regular fa-calendar"></i> <?= e($featured['date']) ?></span>
                        <span><i class="fa-regular fa-user"></i> <?= e($featured['author']) ?></span>
                    </div>
                </div>
            </article>

            <div class="news-featured-side">
                <?php foreach ($sideFeatured as $post): ?>
                    <article class="news-mini-card" data-news-card data-category="<?= e($post['category']) ?>">
                        <a class="news-mini-image" href="#"><img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy"></a>
                        <div>
                            <span class="news-badge"><?= e($post['category']) ?></span>
                            <h3><a href="#"><?= e($post['title']) ?></a></h3>
                            <div class="news-meta"><span><i class="fa-regular fa-calendar"></i> <?= e($post['date']) ?></span></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="news-main-section">
        <div class="news-container news-layout">
            <main>
                <div class="news-section-head">
                    <div>
                        <span>Bài viết mới</span>
                        <h2>Cập nhật từ TechZone</h2>
                    </div>
                    <p data-news-count><?= count($posts) ?> bài viết</p>
                </div>

                <div class="news-card-grid stagger" data-news-list>
                    <?php foreach ($posts as $post): ?>
                        <article class="news-card" data-news-card data-category="<?= e($post['category']) ?>" data-title="<?= e(mb_strtolower($post['title'] . ' ' . $post['excerpt'])) ?>">
                            <a class="news-card-image" href="#"><img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy"></a>
                            <div class="news-card-body">
                                <span class="news-badge"><?= e($post['category']) ?></span>
                                <h3><a href="#"><?= e($post['title']) ?></a></h3>
                                <p><?= e($post['excerpt']) ?></p>
                                <div class="news-meta">
                                    <span><i class="fa-regular fa-calendar"></i> <?= e($post['date']) ?></span>
                                    <span><i class="fa-regular fa-eye"></i> <?= number_format($post['views'], 0, ',', '.') ?></span>
                                </div>
                                <a class="news-read-more" href="#">Đọc tiếp <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="news-empty" data-news-empty>
                    <i class="fa-regular fa-folder-open"></i>
                    <strong>Không tìm thấy bài viết</strong>
                    <span>Thử đổi từ khóa hoặc chọn danh mục khác.</span>
                </div>

                <div class="news-pagination">
                    <a class="is-active" href="#">1</a>
                    <a href="#">2</a>
                    <a href="#">3</a>
                    <a href="#"><i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </main>

            <aside class="news-sidebar">
                <div class="news-widget">
                    <h3>Bài viết mới nhất</h3>
                    <?php foreach ($latest as $post): ?>
                        <a class="news-sidebar-post" href="#">
                            <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
                            <span><?= e($post['title']) ?><small><?= e($post['date']) ?></small></span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="news-widget">
                    <h3>Xem nhiều</h3>
                    <?php foreach (array_slice($popular, 0, 4) as $index => $post): ?>
                        <a class="news-popular" href="#"><strong><?= $index + 1 ?></strong><span><?= e($post['title']) ?><small><?= number_format($post['views'], 0, ',', '.') ?> lượt xem</small></span></a>
                    <?php endforeach; ?>
                </div>

                <div class="news-widget">
                    <h3>Tag phổ biến</h3>
                    <div class="news-tags">
                        <?php foreach ($tags as $tag): ?><a href="#"><?= e($tag) ?></a><?php endforeach; ?>
                    </div>
                </div>

                <form class="news-subscribe" data-news-subscribe>
                    <span><i class="fa-regular fa-paper-plane"></i></span>
                    <h3>Nhận bản tin TechZone</h3>
                    <p>Deal công nghệ, hướng dẫn build PC và đánh giá sản phẩm mới mỗi tuần.</p>
                    <input type="email" required placeholder="Email của bạn">
                    <button type="submit">Đăng ký</button>
                </form>
            </aside>
        </div>
    </section>
</div>
