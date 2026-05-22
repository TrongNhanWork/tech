<section class="page-title reveal"><span class="eyebrow">Tài khoản</span><h1>Lịch sử đơn hàng</h1></section>
<section class="content-panel reveal">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Mã đơn</th><th>Ngày tạo</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr><td><?= e($order['code']) ?></td><td><?= e($order['created_at']) ?></td><td><?= money($order['grand_total']) ?></td><td><?= e($order['payment_method']) ?></td><td><?php $status = $order['status']; require dirname(__DIR__) . '/admin/shared/status.php'; ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
