<?php
$editId = (int) ($_GET['edit'] ?? 0);
$editBadge = null;
foreach ($badges as $item) {
    if ((int) $item['id'] === $editId) {
        $editBadge = $item;
        break;
    }
}
?>
<section class="admin-title">
    <span class="eyebrow">Product badges</span>
    <h1>Quản lý badge sản phẩm</h1>
    <p>Badge HOT, NEW, SALE, Official Store có thể gán cho từng sản phẩm ở trang dữ liệu động sản phẩm.</p>
</section>

<section class="admin-grid">
    <form class="panel form-grid" method="post" action="<?= url('admin/badges/store') ?>">
        <?= csrf_field() ?>
        <h2 class="full"><?= $editBadge ? 'Sửa badge' : 'Thêm badge' ?></h2>
        <input type="hidden" name="id" value="<?= (int) ($editBadge['id'] ?? 0) ?>">
        <label>Tên badge<input name="name" required placeholder="HOT" value="<?= e($editBadge['name'] ?? '') ?>"></label>
        <label>Màu nền<input type="color" name="bg_color" value="<?= e($editBadge['bg_color'] ?? '#EF233C') ?>"></label>
        <label>Màu chữ<input type="color" name="text_color" value="<?= e($editBadge['text_color'] ?? '#FFFFFF') ?>"></label>
        <label>Icon FontAwesome<input name="icon" value="<?= e($editBadge['icon'] ?? 'fa-tag') ?>"></label>
        <label class="check"><input type="checkbox" name="status" <?= !isset($editBadge['status']) || !empty($editBadge['status']) ? 'checked' : '' ?>> Hiển thị</label>
        <button class="btn btn-primary" type="submit">Lưu badge</button>
        <?php if ($editBadge): ?><a class="btn btn-outline" href="<?= url('admin/badges') ?>">Hủy sửa</a><?php endif; ?>
    </form>

    <div class="panel">
        <div class="card-header"><h3 class="card-title">Danh sách badge</h3></div>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Badge</th><th>Màu nền</th><th>Màu chữ</th><th>Icon</th><th>Trạng thái</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($badges as $badge): ?>
                    <tr>
                        <td><span class="pill" style="background: <?= e($badge['bg_color']) ?>; color: <?= e($badge['text_color']) ?>;"><i class="fa-solid <?= e($badge['icon'] ?? 'fa-tag') ?>"></i> <?= e($badge['name']) ?></span></td>
                        <td><?= e($badge['bg_color']) ?></td>
                        <td><?= e($badge['text_color']) ?></td>
                        <td><?= e($badge['icon'] ?? '') ?></td>
                        <td><?= !empty($badge['status']) ? 'Bật' : 'Tắt' ?></td>
                        <td class="table-actions">
                            <a class="btn btn-sm btn-outline" href="<?= url('admin/badges?edit=' . (int) $badge['id']) ?>">Sửa</a>
                            <form method="post" action="<?= url('admin/badges/delete') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $badge['id'] ?>">
                                <button class="btn btn-sm btn-danger" data-confirm="Xóa badge?" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
