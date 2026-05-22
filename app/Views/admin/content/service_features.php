<?php
$editId = (int) ($_GET['edit'] ?? 0);
$editFeature = null;
foreach ($features as $item) {
    if ((int) $item['id'] === $editId) {
        $editFeature = $item;
        break;
    }
}
?>
<section class="admin-title">
    <span class="eyebrow">Trust blocks</span>
    <h1>Quản lý cam kết dịch vụ</h1>
    <p>Các box như chính hãng, giao nhanh, đổi trả và hỗ trợ kỹ thuật sẽ được lấy từ bảng này.</p>
</section>

<section class="admin-grid">
    <form class="panel form-grid" method="post" action="<?= url('admin/service-features/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full"><?= $editFeature ? 'Sửa cam kết' : 'Thêm cam kết' ?></h2>
        <input type="hidden" name="id" value="<?= (int) ($editFeature['id'] ?? 0) ?>">
        <label>Tiêu đề<input name="title" required value="<?= e($editFeature['title'] ?? '') ?>"></label>
        <label>Mô tả<input name="description" value="<?= e($editFeature['description'] ?? '') ?>"></label>
        <label>Icon FontAwesome<input name="icon" value="<?= e($editFeature['icon'] ?? 'fa-circle-check') ?>"></label>
        <label>Thứ tự<input type="number" name="display_order" value="<?= (int) ($editFeature['display_order'] ?? 0) ?>"></label>
        <label class="check"><input type="checkbox" name="status" <?= !isset($editFeature['status']) || !empty($editFeature['status']) ? 'checked' : '' ?>> Hiển thị</label>
        <button class="btn btn-primary" type="submit">Lưu cam kết</button>
        <?php if ($editFeature): ?><a class="btn btn-outline" href="<?= url('admin/service-features') ?>">Hủy sửa</a><?php endif; ?>
    </form>

    <div class="panel">
        <div class="card-header"><h3 class="card-title">Danh sách cam kết</h3></div>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Icon</th><th>Tiêu đề</th><th>Mô tả</th><th>Thứ tự</th><th>Trạng thái</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($features as $feature): ?>
                    <tr>
                        <td><i class="fa-solid <?= e($feature['icon']) ?>"></i></td>
                        <td><?= e($feature['title']) ?></td>
                        <td><?= e($feature['description'] ?? '') ?></td>
                        <td><?= (int) $feature['display_order'] ?></td>
                        <td><span class="pill"><?= !empty($feature['status']) ? 'Bật' : 'Tắt' ?></span></td>
                        <td class="table-actions">
                            <a class="btn btn-sm btn-outline" href="<?= url('admin/service-features?edit=' . (int) $feature['id']) ?>">Sửa</a>
                            <form method="post" action="<?= url('admin/service-features/delete') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $feature['id'] ?>">
                                <button class="btn btn-sm btn-danger" data-confirm="Xóa cam kết?" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
