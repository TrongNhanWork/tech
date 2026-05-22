<?php
$assignedBadgeIds = array_map(static fn (array $badge): int => (int) $badge['id'], $assignedBadges ?? []);
$currentProductName = $product['name'] ?? 'Chưa chọn sản phẩm';
$editSpecId = (int) ($_GET['spec_id'] ?? 0);
$editSpec = null;
foreach (($specs ?? []) as $item) {
    if ((int) $item['id'] === $editSpecId) {
        $editSpec = $item;
        break;
    }
}
$editGroupId = (int) ($_GET['group_id'] ?? 0);
$editGroup = null;
foreach (($options ?? []) as $item) {
    if ((int) $item['id'] === $editGroupId) {
        $editGroup = $item;
        break;
    }
}
?>

<section class="admin-title">
    <span class="eyebrow">Product dynamic data</span>
    <h1>Dữ liệu động sản phẩm</h1>
    <p>Quản lý gallery, thông số kỹ thuật, option/biến thể và badge hiển thị trên card/trang chi tiết sản phẩm.</p>
</section>

<form class="panel admin-toolbar-form" method="get" action="<?= e(rtrim((string) app_config('base_url'), '/') . '/index.php') ?>">
    <input type="hidden" name="url" value="admin/product-dynamic">
    <label>Chọn sản phẩm
        <select name="product_id" onchange="this.form.submit()">
            <?php foreach ($products as $item): ?>
                <option value="<?= (int) $item['id'] ?>" <?= (int) $productId === (int) $item['id'] ? 'selected' : '' ?>>
                    <?= e($item['sku'] ?? '') ?> - <?= e($item['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <noscript><button class="btn btn-primary" type="submit">Tải dữ liệu</button></noscript>
</form>

<?php if (!$product): ?>
    <div class="panel empty-state">Chưa có sản phẩm để quản lý dữ liệu động.</div>
<?php else: ?>
<section class="admin-dynamic-heading panel">
    <div>
        <span class="muted">Đang cấu hình</span>
        <h2><?= e($currentProductName) ?></h2>
        <p><?= e($product['sku'] ?? '') ?> · <?= money($product['sale_price'] ?: $product['price']) ?></p>
    </div>
    <a class="btn btn-outline" href="<?= url('product?slug=' . $product['slug']) ?>" target="_blank" rel="noopener">
        <i class="fa-solid fa-up-right-from-square"></i> Xem ngoài website
    </a>
</section>

<section class="admin-grid admin-grid-wide">
    <form class="panel form-grid" method="post" action="<?= url('admin/product-dynamic/image/upload') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <h2 class="full">Gallery ảnh sản phẩm</h2>
        <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
        <label class="full">Upload nhiều ảnh
            <input type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple required>
        </label>
        <label class="check full"><input type="checkbox" name="is_primary"> Chọn ảnh đầu tiên làm ảnh chính</label>
        <button class="btn btn-primary full" type="submit"><i class="fa-solid fa-upload"></i> Upload ảnh</button>
    </form>

    <div class="panel">
        <div class="card-header">
            <h3 class="card-title">Ảnh hiện có</h3>
        </div>
        <div class="admin-image-grid">
            <?php foreach ($images as $image): ?>
                <article class="admin-image-card">
                    <img src="<?= e(upload_url($image['image_path'])) ?>" alt="<?= e($currentProductName) ?>" loading="lazy">
                    <div>
                        <strong><?= !empty($image['is_primary']) ? 'Ảnh chính' : 'Ảnh phụ' ?></strong>
                        <span class="muted"><?= e($image['image_path']) ?></span>
                    </div>
                    <div class="table-actions">
                        <?php if (empty($image['is_primary'])): ?>
                            <form method="post" action="<?= url('admin/product-dynamic/image/primary') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
                                <input type="hidden" name="id" value="<?= (int) $image['id'] ?>">
                                <button class="btn btn-sm btn-outline" type="submit">Đặt chính</button>
                            </form>
                        <?php endif; ?>
                        <form method="post" action="<?= url('admin/product-dynamic/image/delete') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
                            <input type="hidden" name="id" value="<?= (int) $image['id'] ?>">
                            <button class="btn btn-sm btn-danger" data-confirm="Xóa ảnh sản phẩm?" type="submit"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$images): ?>
                <div class="empty-state">Sản phẩm chưa có ảnh gallery. Frontend sẽ dùng ảnh chính của sản phẩm làm fallback.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="admin-grid admin-grid-wide">
    <form class="panel form-grid" method="post" action="<?= url('admin/product-dynamic/spec/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full"><?= $editSpec ? 'Sửa thông số kỹ thuật' : 'Thêm thông số kỹ thuật' ?></h2>
        <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
        <input type="hidden" name="id" value="<?= (int) ($editSpec['id'] ?? 0) ?>">
        <label>Tên thông số<input name="spec_name" required placeholder="CPU, RAM, Kích thước..." value="<?= e($editSpec['spec_name'] ?? '') ?>"></label>
        <label>Giá trị<input name="spec_value" required placeholder="Intel Core i7, 16GB, 27 inch..." value="<?= e($editSpec['spec_value'] ?? '') ?>"></label>
        <label>Icon FontAwesome<input name="spec_icon" value="<?= e($editSpec['spec_icon'] ?? 'fa-circle-info') ?>"></label>
        <label>Thứ tự<input type="number" name="display_order" value="<?= (int) ($editSpec['display_order'] ?? 0) ?>"></label>
        <label class="check full"><input type="checkbox" name="is_highlight" <?= !empty($editSpec['is_highlight']) ? 'checked' : '' ?>> Hiển thị ở thông số nổi bật</label>
        <button class="btn btn-primary full" type="submit"><i class="fa-solid fa-plus"></i> Lưu thông số</button>
        <?php if ($editSpec): ?><a class="btn btn-outline full" href="<?= url('admin/product-dynamic?product_id=' . (int) $productId) ?>">Hủy sửa</a><?php endif; ?>
    </form>

    <div class="panel">
        <div class="card-header">
            <h3 class="card-title">Thông số hiện có</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Tên</th><th>Giá trị</th><th>Icon</th><th>Nổi bật</th><th>Thứ tự</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($specs as $spec): ?>
                    <tr>
                        <td><strong><?= e($spec['spec_name']) ?></strong></td>
                        <td><?= e($spec['spec_value']) ?></td>
                        <td><i class="fa-solid <?= e($spec['spec_icon'] ?: 'fa-circle-info') ?>"></i> <?= e($spec['spec_icon'] ?: '') ?></td>
                        <td><?= !empty($spec['is_highlight']) ? 'Có' : 'Không' ?></td>
                        <td><?= (int) ($spec['display_order'] ?? 0) ?></td>
                        <td class="table-actions">
                            <a class="btn btn-sm btn-outline" href="<?= url('admin/product-dynamic?product_id=' . (int) $productId . '&spec_id=' . (int) $spec['id']) ?>">Sửa</a>
                            <form method="post" action="<?= url('admin/product-dynamic/spec/delete') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
                                <input type="hidden" name="id" value="<?= (int) $spec['id'] ?>">
                                <button class="btn btn-sm btn-danger" data-confirm="Xóa thông số này?" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$specs): ?>
                    <tr><td colspan="6" class="empty-cell">Chưa có thông số động.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="admin-grid admin-grid-wide">
    <form class="panel form-grid" method="post" action="<?= url('admin/product-dynamic/option-group/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full"><?= $editGroup ? 'Sửa nhóm option' : 'Nhóm option / biến thể' ?></h2>
        <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
        <input type="hidden" name="id" value="<?= (int) ($editGroup['id'] ?? 0) ?>">
        <label>Tên nhóm<input name="group_name" required placeholder="RAM, Dung lượng, Kích thước..." value="<?= e($editGroup['group_name'] ?? '') ?>"></label>
        <label>Thứ tự<input type="number" name="display_order" value="<?= (int) ($editGroup['display_order'] ?? 0) ?>"></label>
        <button class="btn btn-primary full" type="submit"><i class="fa-solid fa-plus"></i> Lưu nhóm</button>
        <?php if ($editGroup): ?><a class="btn btn-outline full" href="<?= url('admin/product-dynamic?product_id=' . (int) $productId) ?>">Hủy sửa</a><?php endif; ?>
    </form>

    <div class="panel dynamic-option-list">
        <div class="card-header">
            <h3 class="card-title">Các nhóm option</h3>
        </div>
        <?php foreach ($options as $group): ?>
            <article class="dynamic-option-card">
                <div class="dynamic-option-head">
                    <div>
                        <strong><?= e($group['group_name']) ?></strong>
                        <span class="muted">Thứ tự <?= (int) ($group['display_order'] ?? 0) ?></span>
                    </div>
                    <div class="table-actions">
                        <a class="btn btn-sm btn-outline" href="<?= url('admin/product-dynamic?product_id=' . (int) $productId . '&group_id=' . (int) $group['id']) ?>">Sửa nhóm</a>
                        <form method="post" action="<?= url('admin/product-dynamic/option-group/delete') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
                            <input type="hidden" name="id" value="<?= (int) $group['id'] ?>">
                            <button class="btn btn-sm btn-danger" data-confirm="Xóa nhóm option và toàn bộ giá trị bên trong?" type="submit"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </div>

                <form class="inline-form option-value-form" method="post" action="<?= url('admin/product-dynamic/option-value/store') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
                    <input type="hidden" name="group_id" value="<?= (int) $group['id'] ?>">
                    <input name="value_name" required placeholder="Giá trị option">
                    <input type="number" name="price_adjustment" value="0" step="1000" placeholder="Cộng/trừ giá">
                    <input type="number" name="display_order" value="0" placeholder="Thứ tự">
                    <label class="check"><input type="checkbox" name="is_default"> Mặc định</label>
                    <button class="btn btn-sm btn-primary" type="submit">Thêm</button>
                </form>

                <div class="option-value-pills">
                    <?php foreach (($group['values'] ?? []) as $value): ?>
                        <form class="option-value-pill" method="post" action="<?= url('admin/product-dynamic/option-value/delete') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
                            <input type="hidden" name="id" value="<?= (int) $value['id'] ?>">
                            <span><?= e($value['value_name']) ?><?= (float) $value['price_adjustment'] !== 0.0 ? ' (' . money($value['price_adjustment']) . ')' : '' ?></span>
                            <?php if (!empty($value['is_default'])): ?><strong>Mặc định</strong><?php endif; ?>
                            <button type="submit" data-confirm="Xóa giá trị option?"><i class="fa-solid fa-xmark"></i></button>
                        </form>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php endforeach; ?>
        <?php if (!$options): ?>
            <div class="empty-state">Chưa có option cho sản phẩm này.</div>
        <?php endif; ?>
    </div>
</section>

<section class="admin-grid admin-grid-wide">
    <form class="panel form-grid" method="post" action="<?= url('admin/product-dynamic/badge/assign') ?>">
        <?= csrf_field() ?>
        <h2 class="full">Gán badge sản phẩm</h2>
        <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
        <label class="full">Badge
            <select name="badge_id" required>
                <?php foreach ($badges as $badge): ?>
                    <option value="<?= (int) $badge['id'] ?>"><?= e($badge['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-primary full" type="submit"><i class="fa-solid fa-tag"></i> Gán badge</button>
    </form>

    <div class="panel">
        <div class="card-header">
            <h3 class="card-title">Badge đang gán</h3>
        </div>
        <div class="assigned-badges">
            <?php foreach ($badges as $badge): ?>
                <?php if (!in_array((int) $badge['id'], $assignedBadgeIds, true)) continue; ?>
                <form method="post" action="<?= url('admin/product-dynamic/badge/remove') ?>" class="assigned-badge">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $productId ?>">
                    <input type="hidden" name="badge_id" value="<?= (int) $badge['id'] ?>">
                    <span style="background: <?= e($badge['bg_color']) ?>; color: <?= e($badge['text_color']) ?>;">
                        <i class="fa-solid <?= e($badge['icon'] ?: 'fa-tag') ?>"></i> <?= e($badge['name']) ?>
                    </span>
                    <button type="submit" data-confirm="Gỡ badge khỏi sản phẩm?"><i class="fa-solid fa-xmark"></i></button>
                </form>
            <?php endforeach; ?>
            <?php if (!$assignedBadgeIds): ?>
                <div class="empty-state">Sản phẩm chưa được gán badge nào.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
