<section class="admin-title">
    <div><span class="eyebrow">Bảo hành</span><h1>Quản lý bảo hành</h1></div>
</section>

<form class="panel form-grid" method="post" action="<?= url('admin/warranties/store') ?>">
    <?= csrf_field() ?>
    <h2 class="full">Tạo phiếu bảo hành</h2>
    <label>Mã bảo hành<input name="warranty_code" placeholder="Tự sinh nếu bỏ trống"></label>
    <label>Serial sản phẩm<input name="serial_number" required></label>
    <label>Sản phẩm<select name="product_id"><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= e($product['sku']) ?> - <?= e($product['name']) ?></option><?php endforeach; ?></select></label>
    <label>Khách hàng<select name="user_id"><option value="0">Không gắn khách</option><?php foreach ($customers as $customer): ?><option value="<?= (int) $customer['id'] ?>"><?= e($customer['name']) ?> - <?= e($customer['email']) ?></option><?php endforeach; ?></select></label>
    <label>Đơn hàng<select name="order_id"><option value="0">Không gắn đơn</option><?php foreach ($orders as $order): ?><option value="<?= (int) $order['id'] ?>"><?= e($order['code']) ?></option><?php endforeach; ?></select></label>
    <label>Trạng thái<select name="status"><option value="active">Còn bảo hành</option><option value="claimed">Đang xử lý</option><option value="expired">Hết hạn</option><option value="cancelled">Hủy</option></select></label>
    <label>Ngày bắt đầu<input type="date" name="starts_at" required value="<?= date('Y-m-d') ?>"></label>
    <label>Ngày hết hạn<input type="date" name="ends_at" required value="<?= date('Y-m-d', strtotime('+12 months')) ?>"></label>
    <label class="full">Ghi chú<textarea name="note"></textarea></label>
    <button class="btn btn-primary" type="submit">Lưu bảo hành</button>
</form>

<section class="panel">
    <h2>Danh sách bảo hành</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Mã</th><th>Serial</th><th>Sản phẩm</th><th>Khách hàng</th><th>Đơn hàng</th><th>Thời hạn</th><th>Trạng thái</th></tr></thead>
            <tbody>
            <?php foreach ($warranties as $item): ?>
                <tr><td><?= e($item['warranty_code']) ?></td><td><?= e($item['serial_number']) ?></td><td><?= e($item['sku']) ?> - <?= e($item['product_name']) ?></td><td><?= e($item['customer_name'] ?? '-') ?></td><td><?= e($item['order_code'] ?? '-') ?></td><td><?= e($item['starts_at']) ?> → <?= e($item['ends_at']) ?></td><td><span class="pill"><?= e($item['status']) ?></span></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
