<?php
$heroImage = upload_url('landing_hero.png');
$storeImage = upload_url('landing_monitor.png');

$stats = [
    ['icon' => 'fa-users', 'value' => 10000, 'suffix' => '+', 'label' => 'khách hàng'],
    ['icon' => 'fa-boxes-stacked', 'value' => 2000, 'suffix' => '+', 'label' => 'sản phẩm công nghệ'],
    ['icon' => 'fa-award', 'value' => 50, 'suffix' => '+', 'label' => 'thương hiệu'],
    ['icon' => 'fa-headset', 'value' => 24, 'suffix' => '/7', 'label' => 'hỗ trợ kỹ thuật'],
    ['icon' => 'fa-face-smile', 'value' => 98, 'suffix' => '%', 'label' => 'khách hàng hài lòng'],
];

$values = [
    ['icon' => 'fa-shield-halved', 'title' => 'Chính hãng', 'desc' => 'Sản phẩm có nguồn gốc rõ ràng, đầy đủ hóa đơn và chính sách bảo hành minh bạch.'],
    ['icon' => 'fa-scale-balanced', 'title' => 'Minh bạch', 'desc' => 'Thông tin giá, cấu hình, tồn kho và ưu đãi được trình bày rõ ràng trước khi đặt hàng.'],
    ['icon' => 'fa-handshake-angle', 'title' => 'Tận tâm', 'desc' => 'Đội ngũ tư vấn theo nhu cầu thật, không ép mua cấu hình vượt ngân sách.'],
    ['icon' => 'fa-bolt', 'title' => 'Đổi mới', 'desc' => 'Luôn cập nhật xu hướng laptop AI, PC gaming, thiết bị mạng và smart home.'],
];

$reasons = [
    'Cam kết hàng chính hãng từ nhà phân phối uy tín.',
    'Bảo hành rõ ràng, hỗ trợ tra cứu và tiếp nhận nhanh.',
    'Giá cạnh tranh, có khuyến mãi và flash sale định kỳ.',
    'Tư vấn build PC, laptop học tập, văn phòng, gaming và đồ họa.',
    'Giao hàng nhanh, đóng gói kỹ và theo dõi đơn thuận tiện.',
    'Đổi trả dễ dàng theo chính sách công khai.',
    'Hỗ trợ sau bán hàng qua hotline, chat và cửa hàng.',
];

$steps = [
    ['icon' => 'fa-magnifying-glass', 'title' => 'Chọn sản phẩm', 'desc' => 'Tìm kiếm, lọc cấu hình và so sánh lựa chọn phù hợp.'],
    ['icon' => 'fa-comments', 'title' => 'Nhận tư vấn', 'desc' => 'Kỹ thuật viên kiểm tra nhu cầu, ngân sách và khả năng nâng cấp.'],
    ['icon' => 'fa-credit-card', 'title' => 'Thanh toán', 'desc' => 'Hỗ trợ COD, chuyển khoản và các phương thức có thể mở rộng.'],
    ['icon' => 'fa-box-open', 'title' => 'Nhận hàng & bảo hành', 'desc' => 'Theo dõi đơn hàng, nhận sản phẩm và kích hoạt bảo hành.'],
];

$team = [
    ['role' => 'Tư vấn gaming', 'name' => 'Build PC theo ngân sách', 'icon' => 'fa-gamepad'],
    ['role' => 'Kỹ thuật laptop', 'name' => 'Tối ưu học tập & văn phòng', 'icon' => 'fa-laptop-code'],
    ['role' => 'CSKH', 'name' => 'Theo dõi đơn & bảo hành', 'icon' => 'fa-headset'],
];
?>

<div class="tz-about-page">
    <section class="about-hero reveal">
        <div class="about-container about-hero-grid">
            <div class="about-hero-copy">
                <nav class="about-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?= url('/') ?>">Trang chủ</a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <span>Giới thiệu</span>
                </nav>
                <span class="about-eyebrow">TechZone Story</span>
                <h1>Về TechZone</h1>
                <p>TechZone là hệ thống bán lẻ công nghệ cung cấp sản phẩm chính hãng, giá tốt và dịch vụ hỗ trợ tận tâm.</p>
                <div class="about-hero-actions">
                    <a href="<?= url('products') ?>" class="about-btn about-btn-red">Khám phá sản phẩm <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="<?= url('contact') ?>" class="about-btn about-btn-dark">Liên hệ tư vấn</a>
                </div>
            </div>
            <div class="about-hero-visual" aria-label="Không gian công nghệ TechZone">
                <div class="about-glow"></div>
                <img src="<?= e($heroImage) ?>" alt="Showroom công nghệ TechZone" loading="lazy">
                <div class="about-floating-card one">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Bảo hành chính hãng</span>
                </div>
                <div class="about-floating-card two">
                    <i class="fa-solid fa-microchip"></i>
                    <span>Tư vấn cấu hình</span>
                </div>
            </div>
        </div>
    </section>

    <section class="about-section reveal">
        <div class="about-container about-story-grid">
            <div class="about-story-copy">
                <span class="about-eyebrow">Câu chuyện thương hiệu</span>
                <h2>Câu chuyện của chúng tôi</h2>
                <p>TechZone bắt đầu từ niềm tin rằng mua đồ công nghệ phải rõ ràng, dễ hiểu và đáng tin. Khách hàng không chỉ cần một cấu hình mạnh, mà còn cần tư vấn đúng nhu cầu, chính sách minh bạch và hỗ trợ sau bán hàng nghiêm túc.</p>
                <p>Chúng tôi tập trung vào laptop, PC gaming, linh kiện, màn hình và phụ kiện chính hãng, đồng thời xây dựng trải nghiệm mua sắm trực quan để người dùng dễ so sánh, đặt hàng và theo dõi đơn.</p>
                <div class="about-story-cards">
                    <div><i class="fa-solid fa-certificate"></i><strong>Sản phẩm chính hãng</strong></div>
                    <div><i class="fa-solid fa-tags"></i><strong>Giá tốt mỗi ngày</strong></div>
                    <div><i class="fa-solid fa-screwdriver-wrench"></i><strong>Hỗ trợ kỹ thuật tận tâm</strong></div>
                </div>
            </div>
            <div class="about-story-media">
                <img src="<?= e($storeImage) ?>" alt="Sản phẩm công nghệ tại TechZone" loading="lazy">
            </div>
        </div>
    </section>

    <section class="about-section about-stats-section reveal">
        <div class="about-container">
            <div class="about-section-head">
                <span class="about-eyebrow">Số liệu nổi bật</span>
                <h2>Niềm tin được xây dựng bằng trải nghiệm thật</h2>
            </div>
            <div class="about-stat-grid stagger">
                <?php foreach ($stats as $stat): ?>
                    <div class="about-stat-card">
                        <i class="fa-solid <?= e($stat['icon']) ?>"></i>
                        <strong><span data-counter="<?= (int) $stat['value'] ?>">0</span><?= e($stat['suffix']) ?></strong>
                        <p><?= e($stat['label']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="about-section reveal">
        <div class="about-container">
            <div class="about-section-head">
                <span class="about-eyebrow">Giá trị cốt lõi</span>
                <h2>Những nguyên tắc TechZone theo đuổi</h2>
            </div>
            <div class="about-value-grid stagger">
                <?php foreach ($values as $value): ?>
                    <article class="about-value-card">
                        <i class="fa-solid <?= e($value['icon']) ?>"></i>
                        <h3><?= e($value['title']) ?></h3>
                        <p><?= e($value['desc']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="about-section about-reasons-section reveal">
        <div class="about-container about-reasons-grid">
            <div>
                <span class="about-eyebrow">Lý do chọn TechZone</span>
                <h2>Không chỉ bán sản phẩm, chúng tôi bán sự yên tâm</h2>
                <p>Toàn bộ quy trình được thiết kế để người dùng dễ ra quyết định, dễ kiểm tra thông tin và có kênh hỗ trợ rõ ràng sau khi mua.</p>
            </div>
            <div class="about-check-grid">
                <?php foreach ($reasons as $reason): ?>
                    <div class="about-check-item"><i class="fa-solid fa-check"></i><span><?= e($reason) ?></span></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="about-section reveal">
        <div class="about-container">
            <div class="about-section-head">
                <span class="about-eyebrow">Quy trình mua hàng</span>
                <h2>4 bước đơn giản để nâng cấp góc công nghệ</h2>
            </div>
            <div class="about-timeline stagger">
                <?php foreach ($steps as $index => $step): ?>
                    <article class="about-step-card">
                        <span><?= $index + 1 ?></span>
                        <i class="fa-solid <?= e($step['icon']) ?>"></i>
                        <h3><?= e($step['title']) ?></h3>
                        <p><?= e($step['desc']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="about-section reveal">
        <div class="about-container about-team-grid">
            <div class="about-team-copy">
                <span class="about-eyebrow">Đội ngũ & cửa hàng</span>
                <h2>Luôn có người hiểu công nghệ đồng hành cùng bạn</h2>
                <p>TechZone xây dựng đội ngũ tư vấn, kỹ thuật và chăm sóc khách hàng theo từng nhóm nhu cầu: học tập, văn phòng, gaming, đồ họa, streaming và doanh nghiệp nhỏ.</p>
            </div>
            <div class="about-team-cards">
                <?php foreach ($team as $member): ?>
                    <article>
                        <i class="fa-solid <?= e($member['icon']) ?>"></i>
                        <span><?= e($member['role']) ?></span>
                        <strong><?= e($member['name']) ?></strong>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="about-final-cta reveal">
        <div class="about-container about-final-box">
            <div>
                <span class="about-eyebrow">Ready to upgrade</span>
                <h2>Sẵn sàng nâng cấp góc công nghệ của bạn?</h2>
                <p>Khám phá sản phẩm chính hãng hoặc để TechZone tư vấn cấu hình phù hợp với nhu cầu thực tế.</p>
            </div>
            <div class="about-final-actions">
                <a href="<?= url('products') ?>" class="about-btn about-btn-red">Mua sắm ngay</a>
                <a href="<?= url('contact') ?>" class="about-btn about-btn-light">Liên hệ TechZone</a>
            </div>
        </div>
    </section>
</div>
