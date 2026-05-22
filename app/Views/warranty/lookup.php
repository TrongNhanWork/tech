<?php
$result = $warrantyResult ?? null;
$hasCode = trim((string) ($code ?? '')) !== '';
?>

<div class="warranty-page">
    <section class="warranty-hero reveal">
        <div class="warranty-container">
            <nav class="warranty-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= url('/') ?>"><i class="fa-solid fa-house"></i> Trang chủ</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Bảo hành</span>
            </nav>
            <span class="warranty-eyebrow">TechZone Care</span>
            <h1>Tra cứu bảo hành</h1>
            <p>Nhập mã bảo hành hoặc serial sản phẩm để kiểm tra thời hạn, trạng thái và thông tin hỗ trợ sau bán hàng.</p>
        </div>
    </section>

    <section class="warranty-main">
        <div class="warranty-container warranty-grid">
            <form class="warranty-card warranty-form-card reveal" method="get" action="<?= url('warranty') ?>" novalidate>
                <input type="hidden" name="url" value="warranty">

                <div class="warranty-card-head">
                    <div class="warranty-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <span>Kiểm tra nhanh</span>
                        <h2>Mã bảo hành / Serial</h2>
                    </div>
                </div>

                <label class="warranty-input-label" for="warrantyCode">Nhập mã cần tra cứu</label>
                <div class="warranty-input-wrap <?= !empty($errorMessage) ? 'has-error' : '' ?>">
                    <i class="fa-solid fa-barcode"></i>
                    <input
                        id="warrantyCode"
                        name="code"
                        value="<?= e($code ?? '') ?>"
                        placeholder="Ví dụ: WTZ260101001 hoặc SN-TZ-0001"
                        autocomplete="off"
                        autocapitalize="off"
                        spellcheck="false">
                </div>

                <?php if (!empty($errorMessage)): ?>
                    <div class="warranty-message is-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($errorMessage) ?></div>
                <?php endif; ?>

                <button class="warranty-submit" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Tra cứu
                </button>

                <div class="warranty-helper">
                    <div><i class="fa-solid fa-circle-info"></i> Mã bảo hành thường có trên hóa đơn, phiếu bảo hành hoặc email xác nhận đơn hàng.</div>
                    <div><i class="fa-solid fa-headset"></i> Nếu cần hỗ trợ, liên hệ hotline 1900 1234.</div>
                </div>
            </form>

            <aside class="warranty-card warranty-result-card reveal">
                <div class="warranty-card-head">
                    <div class="warranty-icon is-red"><i class="fa-solid fa-clipboard-check"></i></div>
                    <div>
                        <span>Kết quả</span>
                        <h2>Thông tin bảo hành</h2>
                    </div>
                </div>

                <?php if ($result): ?>
                    <div class="warranty-status <?= e($result['status_class']) ?>">
                        <i class="fa-solid <?= $result['status_class'] === 'is-active' ? 'fa-circle-check' : 'fa-circle-xmark' ?>"></i>
                        <div>
                            <strong><?= e($result['status_label']) ?></strong>
                            <span>Cập nhật theo dữ liệu bảo hành TechZone</span>
                        </div>
                    </div>

                    <div class="warranty-product">
                        <span>Sản phẩm</span>
                        <strong><?= e($result['product_name']) ?></strong>
                        <?php if ($result['sku'] !== ''): ?><small>SKU: <?= e($result['sku']) ?></small><?php endif; ?>
                    </div>

                    <div class="warranty-info-list">
                        <div><span>Mã bảo hành</span><strong><?= e($result['warranty_code'] ?: 'Đang cập nhật') ?></strong></div>
                        <div><span>Serial</span><strong><?= e($result['serial_number'] ?: 'Đang cập nhật') ?></strong></div>
                        <div><span>Ngày mua</span><strong><?= e($result['purchased_at']) ?></strong></div>
                        <div><span>Bắt đầu bảo hành</span><strong><?= e($result['starts_at']) ?></strong></div>
                        <div><span>Hết hạn bảo hành</span><strong><?= e($result['ends_at']) ?></strong></div>
                        <?php if ($result['order_code'] !== ''): ?><div><span>Mã đơn hàng</span><strong><?= e($result['order_code']) ?></strong></div><?php endif; ?>
                    </div>
                <?php elseif (!empty($isSubmitted) && $hasCode): ?>
                    <div class="warranty-empty is-not-found">
                        <i class="fa-regular fa-face-frown"></i>
                        <strong>Không tìm thấy thông tin bảo hành</strong>
                        <p>Vui lòng kiểm tra lại mã bảo hành hoặc serial. Nếu sản phẩm vừa mua, dữ liệu có thể cần thêm thời gian để cập nhật.</p>
                        <a href="<?= url('contact') ?>">Liên hệ hỗ trợ</a>
                    </div>
                <?php else: ?>
                    <div class="warranty-empty">
                        <i class="fa-solid fa-shield-heart"></i>
                        <strong>Thông tin sẽ hiển thị tại đây</strong>
                        <p>Nhập mã bảo hành hoặc serial sản phẩm để xem trạng thái bảo hành, thời hạn còn lại và thông tin sản phẩm.</p>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </section>
</div>
