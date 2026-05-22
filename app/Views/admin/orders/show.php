<section class="admin-title">
    <div>
        <span class="eyebrow">Order detail</span>
        <h1><?= e($order['code']) ?></h1>
    </div>
    <button class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> In hoa don</button>
</section>

<section class="admin-grid">
    <div class="panel">
        <h2>Thong tin khach hang</h2>
        <p><strong><?= e($order['customer_name']) ?></strong></p>
        <p class="muted"><?= e($order['customer_phone']) ?></p>
        <p class="muted"><?= e($order['shipping_address']) ?></p>
        <p>Thanh toán: <strong><?= e($order['payment_method']) ?> / <?= e($order['payment_status']) ?></strong></p>
    </div>
    <div class="panel">
        <h2>Tiến trình trạng thái</h2>
        <div class="timeline">
            <?php foreach ($timeline as $step): ?>
                <span class="<?= $step === $order['status'] ? 'active' : '' ?>"><?= e($step) ?></span>
            <?php endforeach; ?>
        </div>
        <form class="inline-form" method="post" action="<?= url('admin/orders/status') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
            <select name="status"><option value="pending">Chờ xác nhận</option><option value="confirmed">Đã xác nhận</option><option value="packing">Đang đóng gói</option><option value="shipping">Đang giao</option><option value="delivered">Đã giao</option><option value="failed">Giao thất bại</option><option value="cancelled">Đã hủy</option></select>
            <button class="btn btn-primary" type="submit">Cập nhật</button>
        </form>
    </div>
</section>

<section class="panel">
    <h2>Lịch sử trạng thái</h2>
    <div class="timeline">
        <?php foreach ($histories as $history): ?>
            <span><?= e($history['created_at']) ?> - <?= e($history['user_name'] ?? 'Hệ thống') ?>: <?= e($history['old_status'] ?: '-') ?> → <?= e($history['new_status']) ?><?= $history['note'] ? ' - ' . e($history['note']) : '' ?></span>
        <?php endforeach; ?>
    </div>
</section>

<section class="panel">
    <h2>Thanh toán</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Phương thức</th><th>Số tiền</th><th>Minh chứng</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= e($payment['method']) ?></td>
                        <td><?= money($payment['amount']) ?></td>
                        <td><?php if ($payment['proof_image']): ?><a href="<?= upload_url($payment['proof_image']) ?>" target="_blank">Xem ảnh</a><?php else: ?>Chưa có<?php endif; ?></td>
                        <td><span class="pill"><?= e($payment['status']) ?></span></td>
                        <td class="actions">
                            <form method="post" action="<?= url('admin/orders/payment/confirm') ?>"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>"><input type="hidden" name="payment_id" value="<?= (int) $payment['id'] ?>"><button class="btn btn-primary" type="submit">Xác nhận</button></form>
                            <form method="post" action="<?= url('admin/orders/payment/reject') ?>"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>"><input type="hidden" name="payment_id" value="<?= (int) $payment['id'] ?>"><button class="btn btn-danger" type="submit">Từ chối</button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel invoice">
    <h2>Sản phẩm trong đơn</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Sản phẩm</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr><td><?= e($item['product_name']) ?></td><td><?= (int) $item['quantity'] ?></td><td><?= money($item['price']) ?></td><td><?= money($item['total']) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="invoice-total">
        <span>Tiền hàng: <?= money($order['subtotal']) ?></span>
        <span>Giảm giá: <?= money($order['discount']) ?></span>
        <span>Phi ship: <?= money($order['shipping_fee']) ?></span>
        <strong>Tong: <?= money($order['grand_total']) ?></strong>
    </div>
</section>
