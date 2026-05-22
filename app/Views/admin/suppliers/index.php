<section class="admin-title">
    <div><span class="eyebrow">Chuỗi cung ứng</span><h1>Nhà cung cấp & phiếu nhập</h1></div>
</section>

<section class="admin-grid">
    <form class="panel form-grid" method="post" action="<?= url('admin/suppliers/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full">Thêm nhà cung cấp</h2>
        <label>Tên nhà cung cấp<input name="name" required></label>
        <label>Người liên hệ<input name="contact_name"></label>
        <label>Số điện thoại<input name="phone"></label>
        <label>Email<input type="email" name="email"></label>
        <label class="full">Địa chỉ<input name="address"></label>
        <label class="full">Ghi chú<textarea name="note"></textarea></label>
        <label class="check"><input type="checkbox" name="status" checked> Đang hợp tác</label>
        <button class="btn btn-primary" type="submit">Lưu nhà cung cấp</button>
    </form>

    <form class="panel form-grid" method="post" action="<?= url('admin/purchase-orders/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full">Tạo phiếu nhập hàng</h2>
        <label>Nhà cung cấp<select name="supplier_id"><?php foreach ($suppliers as $supplier): ?><option value="<?= (int) $supplier['id'] ?>"><?= e($supplier['name']) ?></option><?php endforeach; ?></select></label>
        <label>Sản phẩm<select name="product_id"><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= e($product['sku']) ?> - <?= e($product['name']) ?></option><?php endforeach; ?></select></label>
        <label>Số lượng<input type="number" name="quantity" value="1" min="1" required></label>
        <label>Giá nhập<input type="number" name="unit_cost" value="0" min="0" required></label>
        <button class="btn btn-primary" type="submit">Tạo phiếu</button>
    </form>
</section>

<section class="panel">
    <h2>Danh sách nhà cung cấp</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Tên</th><th>Liên hệ</th><th>Email</th><th>SĐT</th><th>Số phiếu</th><th>Tổng nhập</th></tr></thead>
            <tbody>
            <?php foreach ($suppliers as $supplier): ?>
                <tr><td><?= e($supplier['name']) ?></td><td><?= e($supplier['contact_name']) ?></td><td><?= e($supplier['email']) ?></td><td><?= e($supplier['phone']) ?></td><td><?= (int) $supplier['purchase_count'] ?></td><td><?= money($supplier['total_import_value']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel">
    <h2>Lịch sử phiếu nhập</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Nhà cung cấp</th><th>Sản phẩm</th><th>SL</th><th>Giá nhập</th><th>Tổng</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($purchaseOrders as $po): ?>
                <tr>
                    <td>#<?= (int) $po['id'] ?></td>
                    <td><?= e($po['supplier_name']) ?></td>
                    <td><?= e($po['sku']) ?> - <?= e($po['product_name']) ?></td>
                    <td><?= (int) $po['quantity'] ?></td>
                    <td><?= money($po['unit_cost']) ?></td>
                    <td><?= money($po['total_cost']) ?></td>
                    <td><span class="pill"><?= e($po['status']) ?></span></td>
                    <td><?php if ($po['status'] !== 'received'): ?><form method="post" action="<?= url('admin/purchase-orders/receive') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $po['id'] ?>"><button class="btn btn-primary" type="submit">Nhận hàng</button></form><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
