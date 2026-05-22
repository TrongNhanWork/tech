<?php
$selectedSale = null;
foreach ($sales as $sale) {
    if ((int) $sale['id'] === (int) $selectedId) {
        $selectedSale = $sale;
        break;
    }
}
$formatDateTime = static function (?string $value): string {
    if (!$value) {
        return '';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date('Y-m-d\TH:i', $timestamp) : '';
};
?>

<section class="admin-title">
    <span class="eyebrow">Flash Sale</span>
    <h1>Quản lý Flash Sale</h1>
    <p>Tạo chương trình, chọn sản phẩm, giá khuyến mãi, số lượng giới hạn và thứ tự hiển thị ngoài trang chủ.</p>
</section>

<section class="admin-grid admin-grid-wide">
    <form class="panel form-grid" method="post" action="<?= url('admin/flash-sales/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full"><?= $selectedSale ? 'Cập nhật chương trình' : 'Thêm chương trình Flash Sale' ?></h2>
        <input type="hidden" name="id" value="<?= (int) ($selectedSale['id'] ?? 0) ?>">

        <label class="full">Tên chương trình
            <input name="title" required value="<?= e($selectedSale['display_title'] ?? 'Flash Sale TechZone') ?>">
        </label>
        <label>Bắt đầu
            <input type="datetime-local" name="start_time" required value="<?= e($formatDateTime($selectedSale['active_start'] ?? null)) ?>">
        </label>
        <label>Kết thúc
            <input type="datetime-local" name="end_time" required value="<?= e($formatDateTime($selectedSale['active_end'] ?? null)) ?>">
        </label>
        <label class="check"><input type="checkbox" name="status" <?= !isset($selectedSale['status']) || (int) $selectedSale['status'] === 1 ? 'checked' : '' ?>> Đang bật</label>

        <button class="btn btn-primary full" type="submit"><i class="fa-solid fa-floppy-disk"></i> Lưu chương trình</button>
    </form>

    <div class="panel">
        <div class="card-header">
            <h3 class="card-title">Danh sách chương trình</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Chương trình</th>
                        <th>Thời gian</th>
                        <th>Sản phẩm</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($sales as $sale): ?>
                    <tr class="<?= (int) $sale['id'] === (int) $selectedId ? 'is-selected-row' : '' ?>">
                        <td><strong><?= e($sale['display_title'] ?? $sale['name'] ?? 'Flash Sale') ?></strong></td>
                        <td>
                            <span class="muted"><?= e($sale['active_start'] ?? '-') ?></span><br>
                            <span class="muted"><?= e($sale['active_end'] ?? '-') ?></span>
                        </td>
                        <td><span class="pill"><?= (int) ($sale['item_count'] ?? 0) ?> sản phẩm</span></td>
                        <td><span class="pill <?= !empty($sale['status']) ? 'success' : 'danger' ?>"><?= !empty($sale['status']) ? 'Đang bật' : 'Đã tắt' ?></span></td>
                        <td class="table-actions">
                            <a class="btn btn-sm btn-outline" href="<?= url('admin/flash-sales?id=' . (int) $sale['id']) ?>">Chọn</a>
                            <form method="post" action="<?= url('admin/flash-sales/delete') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $sale['id'] ?>">
                                <button class="btn btn-sm btn-danger" data-confirm="Xóa chương trình Flash Sale?" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$sales): ?>
                    <tr><td colspan="5" class="empty-cell">Chưa có chương trình Flash Sale.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php if ($selectedId): ?>
<section class="admin-grid admin-grid-wide">
    <form class="panel form-grid" method="post" action="<?= url('admin/flash-sales/item/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full">Thêm sản phẩm vào Flash Sale</h2>
        <input type="hidden" name="flash_sale_id" value="<?= (int) $selectedId ?>">

        <label class="full">Sản phẩm
            <select name="product_id" required>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['id'] ?>"><?= e($product['sku'] ?? '') ?> - <?= e($product['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Giá sale
            <input type="number" name="sale_price" min="0" step="1000" required>
        </label>
        <label>% giảm
            <input type="number" name="discount_percent" min="0" max="100" step="0.1" value="0">
        </label>
        <label>Số lượng giới hạn
            <input type="number" name="sale_quantity" min="0" value="0">
        </label>
        <label>Đã bán
            <input type="number" name="sold_quantity" min="0" value="0">
        </label>
        <label>Thứ tự
            <input type="number" name="display_order" value="0">
        </label>
        <button class="btn btn-primary full" type="submit"><i class="fa-solid fa-plus"></i> Thêm sản phẩm sale</button>
    </form>

    <div class="panel">
        <div class="card-header">
            <h3 class="card-title">Sản phẩm trong chương trình</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá gốc</th>
                        <th>Giá sale</th>
                        <th>Giảm</th>
                        <th>Đã bán / Giới hạn</th>
                        <th>Thứ tự</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><strong><?= e($item['product_name']) ?></strong></td>
                        <td><?= money($item['product_price'] ?? 0) ?></td>
                        <td><strong><?= money($item['sale_price'] ?? 0) ?></strong></td>
                        <td><?= (float) ($item['discount_percent'] ?? 0) ?>%</td>
                        <td><?= (int) ($item['sold_quantity'] ?? 0) ?> / <?= (int) ($item['sale_quantity'] ?? $item['quantity_limit'] ?? 0) ?></td>
                        <td><?= (int) ($item['display_order'] ?? 0) ?></td>
                        <td>
                            <form method="post" action="<?= url('admin/flash-sales/item/delete') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="flash_sale_id" value="<?= (int) $selectedId ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button class="btn btn-sm btn-danger" data-confirm="Xóa sản phẩm khỏi Flash Sale?" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$items): ?>
                    <tr><td colspan="7" class="empty-cell">Chưa có sản phẩm trong chương trình này.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php endif; ?>
