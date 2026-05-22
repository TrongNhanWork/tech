<section class="admin-title">
    <span class="eyebrow">Cây danh mục</span>
    <h1>Quản lý danh mục</h1>
    <p>Danh mục cha/con, icon, ảnh minh họa và thứ tự hiển thị được dùng trực tiếp cho mega menu ngoài website.</p>
</section>

<section class="admin-grid">
    <form class="panel form-grid" method="post" action="<?= url('admin/categories/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <h2 class="full">Thêm danh mục</h2>
        <label>Danh mục cha
            <select name="parent_id">
                <option value="0">Không có</option>
                <?php foreach ($categories as $cat): ?><option value="<?= (int) $cat['id'] ?>"><?= e($cat['name']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label>Tên danh mục<input name="name" required></label>
        <label>Slug<input name="slug" required></label>
        <label>Icon FontAwesome<input name="icon" value="fa-microchip"></label>
        <label>Ảnh hiện tại / đường dẫn<input name="image" placeholder="landing_hero.png"></label>
        <label>Upload ảnh<input type="file" name="image" accept="image/png,image/jpeg,image/webp"></label>
        <label>Thứ tự<input type="number" name="display_order" value="0"></label>
        <label class="check"><input type="checkbox" name="status" checked> Hiển thị</label>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-plus"></i> Thêm danh mục</button>
    </form>

    <div class="panel">
        <div class="card-header">
            <h3 class="card-title">Danh sách danh mục</h3>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Danh mục</th>
                        <th>Cha</th>
                        <th>Slug</th>
                        <th>Icon</th>
                        <th>Ảnh</th>
                        <th>Thứ tự</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <form method="post" action="<?= url('admin/categories/update') ?>" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                            <td>
                                <input name="name" value="<?= e($cat['name']) ?>">
                                <select name="parent_id">
                                    <option value="0">Không có</option>
                                    <?php foreach ($categories as $parent): if ((int) $parent['id'] === (int) $cat['id']) continue; ?>
                                        <option value="<?= (int) $parent['id'] ?>" <?= (int) ($cat['parent_id'] ?? 0) === (int) $parent['id'] ? 'selected' : '' ?>><?= e($parent['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><?= e($cat['parent_name'] ?? '-') ?></td>
                            <td><input name="slug" value="<?= e($cat['slug']) ?>"></td>
                            <td><input name="icon" value="<?= e($cat['icon'] ?? 'fa-microchip') ?>"></td>
                            <td>
                                <input name="image" value="<?= e($cat['image'] ?? '') ?>" placeholder="landing_hero.png">
                                <input type="file" name="image" accept="image/png,image/jpeg,image/webp">
                            </td>
                            <td><input type="number" name="display_order" value="<?= (int) ($cat['display_order'] ?? 0) ?>"></td>
                            <td><label class="check"><input type="checkbox" name="status" <?= !empty($cat['status']) ? 'checked' : '' ?>> Bật</label></td>
                            <td class="table-actions">
                                <button class="btn btn-sm btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i></button>
                        </form>
                                <form method="post" action="<?= url('admin/categories/delete') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                                    <button class="btn btn-sm btn-danger" data-confirm="Xóa danh mục?" type="submit"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
