<?php $total = array_sum(array_column($items, 'line_total')); ?>
<section class="page-title-section section-padding bg-light-gray reveal">
    <div class="container text-center">
        <span class="sub-heading">Giỏ hàng của bạn</span>
        <h1 class="section-title">Chi tiết đơn hàng</h1>
    </div>
</section>

<section class="section-padding reveal">
    <div class="container">
        <div class="cart-layout">
            <form class="content-panel" method="post" action="<?= url('cart/update') ?>" style="padding: 0; overflow: hidden;">
                <?= csrf_field() ?>
                
                <?php if (!$items): ?>
                    <div class="text-center" style="padding: 60px 20px;">
                        <i class="fa-solid fa-cart-shopping" style="font-size: 4rem; color: var(--border); margin-bottom: 24px;"></i>
                        <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 12px;">Giỏ hàng đang trống</h3>
                        <p style="color: var(--text-muted); margin-bottom: 24px;">Bạn chưa chọn sản phẩm nào để mua.</p>
                        <a href="<?= url('products') ?>" class="btn btn-primary">Tiếp tục mua sắm</a>
                    </div>
                <?php else: ?>
                    <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); background: var(--bg-alt); display: grid; grid-template-columns: 1fr 120px 120px; gap: 20px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em;">
                        <div>Sản phẩm</div>
                        <div class="text-center">Số lượng</div>
                        <div class="text-right" style="text-align: right;">Thành tiền</div>
                    </div>
                    
                    <div style="padding: 0 30px;">
                        <?php foreach ($items as $item): ?>
                            <div class="cart-row" style="grid-template-columns: 100px 1fr 120px 120px;">
                                <a href="<?= url('product?id=' . $item['id']) ?>">
                                    <img src="<?= upload_url($item['thumbnail'] ?: 'products/default.svg') ?>" alt="<?= e($item['name']) ?>">
                                </a>
                                <div>
                                    <h4 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 8px;"><a href="<?= url('product?id=' . $item['id']) ?>"><?= e($item['name']) ?></a></h4>
                                    <span style="color: var(--danger); font-weight: 600; font-size: 0.95rem;"><?= money($item['final_price']) ?></span>
                                    <form action="<?= url('cart/remove') ?>" method="post" style="display: inline-block; margin-left: 12px;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="cart_id" value="<?= (int) $item['cart_id'] ?>">
                                        <button type="submit" style="background: none; border: none; color: var(--text-light); font-size: 0.85rem; cursor: pointer; text-decoration: underline;"><i class="fa-regular fa-trash-can"></i> Xóa</button>
                                    </form>
                                </div>
                                <div style="display: flex; justify-content: center;">
                                    <input type="number" name="qty[<?= (int) $item['id'] ?>]" min="1" max="<?= (int) $item['stock'] ?>" value="<?= (int) $item['qty'] ?>" style="width: 70px; text-align: center; height: 40px; min-height: 40px; padding: 4px;">
                                </div>
                                <div style="text-align: right;">
                                    <strong style="color: var(--text-main); font-size: 1.1rem;"><?= money($item['line_total']) ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div style="padding: 24px 30px; background: var(--bg-alt); display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border);">
                        <a href="<?= url('products') ?>" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Mua thêm</a>
                        <button class="btn btn-ghost" type="submit" style="background: #fff;"><i class="fa-solid fa-rotate"></i> Cập nhật giỏ hàng</button>
                    </div>
                <?php endif; ?>
            </form>
            
            <?php if ($items): ?>
                <aside class="summary-card" style="position: sticky; top: 120px;">
                    <h2 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">Tóm tắt đơn hàng</h2>
                    
                    <div style="padding: 8px 0;">
                        <span style="color: var(--text-muted);">Tổng tiền hàng</span>
                        <strong style="color: var(--text-main);"><?= money($total) ?></strong>
                    </div>
                    
                    <div style="padding: 8px 0;">
                        <span style="color: var(--text-muted);">Phí vận chuyển</span>
                        <strong style="color: var(--text-main);"><?= money(30000) ?></strong>
                    </div>
                    
                    <div style="padding: 8px 0; color: var(--success); font-size: 0.9rem;">
                        <span><i class="fa-solid fa-tag"></i> Khuyến mãi</span>
                        <strong>0đ</strong>
                    </div>
                    
                    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px dashed var(--border); border-bottom: none; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 1.1rem; font-weight: 700;">Tổng thanh toán</span>
                        <strong style="font-size: 1.8rem; color: var(--danger); line-height: 1;"><?= money($total + 30000) ?></strong>
                    </div>
                    <div style="text-align: right; color: var(--text-muted); font-size: 0.8rem; margin-bottom: 24px;">(Đã bao gồm VAT)</div>
                    
                    <a class="btn btn-primary btn-block btn-lg" href="<?= url('checkout') ?>">Tiến hành thanh toán <i class="fa-solid fa-arrow-right"></i></a>
                    
                    <div style="margin-top: 24px; text-align: center; color: var(--text-light); font-size: 1.5rem; display: flex; gap: 12px; justify-content: center;">
                        <i class="fa-brands fa-cc-visa"></i>
                        <i class="fa-brands fa-cc-mastercard"></i>
                        <i class="fa-brands fa-cc-paypal"></i>
                    </div>
                </aside>
            <?php endif; ?>
        </div>
    </div>
</section>
