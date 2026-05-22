<section class="page-title-section section-padding bg-light-gray reveal">
    <div class="container text-center">
        <span class="sub-heading">Thanh toán</span>
        <h1 class="section-title">Xác nhận đơn hàng</h1>
    </div>
</section>

<section class="section-padding reveal">
    <div class="container">
        <div class="cart-layout">
            <!-- Checkout Form -->
            <form class="content-panel" method="post" action="<?= url('checkout') ?>" enctype="multipart/form-data" style="padding: 40px;">
                <?= csrf_field() ?>
                
                <h3 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 16px;">
                    <i class="fa-regular fa-address-card" style="color: var(--primary);"></i> Thông tin giao hàng
                </h3>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Họ tên người nhận *</label>
                        <input name="customer_name" required value="<?= e(current_user()['name'] ?? '') ?>" placeholder="Nhập họ tên...">
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại *</label>
                        <input type="tel" name="customer_phone" required value="<?= e(current_user()['phone'] ?? '') ?>" placeholder="0901234567">
                    </div>
                    <div class="form-group full">
                        <label>Địa chỉ giao hàng chi tiết *</label>
                        <textarea name="shipping_address" required placeholder="Ví dụ: Số nhà, Tên đường, Phường/Xã, Quận/Huyện, Tỉnh/Thành phố..." style="min-height: 80px;"></textarea>
                    </div>
                </div>

                <h3 style="font-size: 1.3rem; font-weight: 800; margin: 40px 0 24px; border-bottom: 1px solid var(--border); padding-bottom: 16px;">
                    <i class="fa-solid fa-truck" style="color: var(--primary);"></i> Phương thức vận chuyển & Thanh toán
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Vận chuyển</label>
                        <select name="shipping_method">
                            <option value="standard">🚚 Tiêu chuẩn (2-3 ngày) - 30.000đ</option>
                            <option value="express">🚀 Hỏa tốc (Trong 2h) - 60.000đ</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Thanh toán</label>
                        <select name="payment_method">
                            <option value="cod">💵 Tiền mặt khi nhận hàng (COD)</option>
                            <option value="bank">💳 Chuyển khoản ngân hàng</option>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Ảnh minh chứng chuyển khoản (Nếu chọn chuyển khoản)</label>
                        <input type="file" name="payment_proof" accept="image/png,image/jpeg,image/webp" style="padding: 9px;">
                    </div>
                </div>

                <h3 style="font-size: 1.3rem; font-weight: 800; margin: 40px 0 24px; border-bottom: 1px solid var(--border); padding-bottom: 16px;">
                    <i class="fa-solid fa-tag" style="color: var(--primary);"></i> Khuyến mãi & Ghi chú
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Mã giảm giá (Voucher)</label>
                        <input name="voucher_code" data-voucher-code data-voucher-url="<?= url('checkout/voucher') ?>" placeholder="Nhập mã giảm giá nếu có...">
                    </div>
                    <div class="form-group full">
                        <label>Ghi chú đơn hàng (Không bắt buộc)</label>
                        <textarea name="note" placeholder="Ví dụ: Giao hàng vào giờ hành chính..." style="min-height: 80px;"></textarea>
                    </div>
                </div>

                <button class="btn btn-primary btn-lg btn-block" type="submit" style="margin-top: 32px; font-size: 1.1rem; height: 54px;">Hoàn tất đặt hàng <i class="fa-solid fa-check"></i></button>
            </form>

            <!-- Order Summary Sidebar -->
            <aside class="summary-card" style="position: sticky; top: 120px;">
                <h2 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">Đơn hàng của bạn</h2>
                
                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px;">
                    <?php foreach ($items as $item): ?>
                        <div style="display: flex; gap: 16px; align-items: center;">
                            <img src="<?= upload_url($item['thumbnail'] ?: 'products/default.svg') ?>" alt="<?= e($item['name']) ?>" style="width: 60px; height: 60px; object-fit: contain; background: var(--bg-alt); border-radius: var(--radius-sm); border: 1px solid var(--border);">
                            <div style="flex: 1;">
                                <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 4px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= e($item['name']) ?></h4>
                                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                    <span style="color: var(--text-muted);">x<?= (int) $item['qty'] ?></span>
                                    <strong style="color: var(--text-main);"><?= money($item['line_total']) ?></strong>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="padding: 12px 0; border-top: 1px dashed var(--border);">
                    <span style="color: var(--text-muted);">Tạm tính (<?= count($items) ?> sản phẩm)</span>
                    <strong style="color: var(--text-main);"><?= money($subtotal) ?></strong>
                </div>
                
                <div style="padding: 12px 0; color: var(--success);">
                    <span><i class="fa-solid fa-tag"></i> Voucher giảm giá</span>
                    <strong data-voucher-discount>0đ</strong>
                </div>
                
                <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border); border-bottom: none; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 1.1rem; font-weight: 700;">Tổng cộng</span>
                    <strong data-voucher-total style="font-size: 1.8rem; color: var(--danger); line-height: 1;"><?= money($subtotal + 30000) ?></strong>
                </div>
            </aside>
        </div>
    </div>
</section>
