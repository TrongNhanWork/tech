<section class="admin-title">
    <div><span class="eyebrow">Kho hàng</span><h1>Quản lý tồn kho</h1></div>
</section>

<section class="admin-grid">
    <form class="panel form-grid" method="post" action="<?= url('admin/inventory/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full">Nhập / xuất / điều chỉnh</h2>
        <label class="full">Sản phẩm<select name="product_id"><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= e($product['sku']) ?> - <?= e($product['name']) ?> (tồn <?= (int) $product['stock'] ?>)</option><?php endforeach; ?></select></label>
        <label>Loại<select name="type"><option value="import">Nhập kho</option><option value="export">Xuất kho</option><option value="adjust">Điều chỉnh +/-</option></select></label>
        <label>Số lượng<input type="number" name="quantity" required value="1"></label>
        <label class="full">Ghi chú<textarea name="note"></textarea></label>
        <button class="btn btn-primary" type="submit">Lưu biến động</button>
    </form>
    <div class="panel">
        <h2>Cảnh báo sắp hết hàng</h2>
        <div class="table-wrap"><table><thead><tr><th>SKU</th><th>Sản phẩm</th><th>Tồn</th></tr></thead><tbody>
            <?php foreach ($products as $product): if ((int) $product['stock'] > 5) continue; ?>
                <tr><td><?= e($product['sku']) ?></td><td><?= e($product['name']) ?></td><td><span class="pill danger"><?= (int) $product['stock'] ?></span></td></tr>
            <?php endforeach; ?>
        </tbody></table></div>
    </div>
</section>

<section class="panel">
    <h2>Lịch sử tồn kho</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Thời gian</th><th>SKU</th><th>Sản phẩm</th><th>Loại</th><th>SL</th><th>Ghi chú</th><th>Người tạo</th></tr></thead>
            <tbody>
            <?php foreach ($movements as $movement): ?>
                <tr><td><?= e($movement['created_at']) ?></td><td><?= e($movement['sku']) ?></td><td><?= e($movement['product_name']) ?></td><td><span class="pill"><?= e($movement['type']) ?></span></td><td><?= (int) $movement['quantity'] ?></td><td><?= e($movement['note']) ?></td><td><?= e($movement['creator'] ?? '-') ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
