<?php
$editId = (int) ($_GET['edit'] ?? 0);
$editBanner = null;
foreach ($banners as $item) {
    if ((int) $item['id'] === $editId) {
        $editBanner = $item;
        break;
    }
}
?>
<section class="admin-title">
    <span class="eyebrow">Homepage content</span>
    <h1>Quản lý banner</h1>
    <p>Banner hero, banner phụ, banner giữa trang và sidebar sản phẩm được render trực tiếp ngoài frontend.</p>
</section>

<section class="admin-grid">
    <form class="panel form-grid" method="post" action="<?= url('admin/banners/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <h2 class="full"><?= $editBanner ? 'Sửa banner' : 'Thêm banner' ?></h2>
        <input type="hidden" name="id" value="<?= (int) ($editBanner['id'] ?? 0) ?>">
        <label>Tiêu đề<input name="title" required value="<?= e($editBanner['title'] ?? '') ?>"></label>
        <label>Subtitle<input name="subtitle" value="<?= e($editBanner['subtitle'] ?? '') ?>"></label>
        <label>Vị trí
            <select name="position">
                <?php foreach (['home_hero_main', 'home_hero_side', 'home_middle', 'product_sidebar'] as $position): ?>
                    <option value="<?= e($position) ?>" <?= ($editBanner['position'] ?? '') === $position ? 'selected' : '' ?>><?= e($position) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Link<input name="link" value="<?= e($editBanner['link'] ?? 'products') ?>"></label>
        <label>Ảnh / đường dẫn<input name="image" value="<?= e($editBanner['image'] ?? 'landing_hero.png') ?>"></label>
        <label>Upload ảnh<input type="file" name="image_upload" accept="image/png,image/jpeg,image/webp"></label>
        <label>Thứ tự<input type="number" name="display_order" value="<?= (int) ($editBanner['display_order'] ?? 0) ?>"></label>
        <label class="check"><input type="checkbox" name="status" <?= !isset($editBanner['status']) || !empty($editBanner['status']) ? 'checked' : '' ?>> Hiển thị</label>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Lưu banner</button>
        <?php if ($editBanner): ?><a class="btn btn-outline" href="<?= url('admin/banners') ?>">Hủy sửa</a><?php endif; ?>
    </form>

    <div class="panel">
        <div class="card-header"><h3 class="card-title">Danh sách banner</h3></div>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Tiêu đề</th><th>Vị trí</th><th>Ảnh</th><th>Link</th><th>Thứ tự</th><th>Trạng thái</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($banners as $banner): ?>
                    <tr>
                        <td><strong><?= e($banner['title']) ?></strong><br><span class="muted"><?= e($banner['subtitle'] ?? '') ?></span></td>
                        <td><?= e($banner['position']) ?></td>
                        <td><?= e($banner['image']) ?></td>
                        <td><?= e($banner['link'] ?? '') ?></td>
                        <td><?= (int) ($banner['display_order'] ?? 0) ?></td>
                        <td><span class="pill"><?= !empty($banner['status']) ? 'Bật' : 'Tắt' ?></span></td>
                        <td class="table-actions">
                            <a class="btn btn-sm btn-outline" href="<?= url('admin/banners?edit=' . (int) $banner['id']) ?>">Sửa</a>
                            <form method="post" action="<?= url('admin/banners/delete') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $banner['id'] ?>">
                                <button class="btn btn-sm btn-danger" data-confirm="Xóa banner?" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
