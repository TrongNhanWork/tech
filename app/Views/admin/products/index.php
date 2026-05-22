<div class="page-header">
    <div>
        <h1 class="page-title">Quản lý sản phẩm</h1>
        <div class="page-breadcrumb">Bảng điều khiển / Sản phẩm</div>
    </div>
    <a class="btn btn-primary" href="<?= url('admin/products/create') ?>"><i class="fa-solid fa-plus"></i> Thêm sản phẩm mới</a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Danh sách sản phẩm</h3>
    </div>
    <div class="table-responsive" data-skeleton-container="table">
        <table class="data-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><span style="font-size: .85rem; font-weight: 700; color: var(--text-muted);"><?= e($product['sku']) ?></span></td>
                    <td>
                        <strong style="color: var(--secondary);"><?= e($product['name']) ?></strong><br>
                        <span style="font-size: .85rem; color: var(--primary); font-weight: 700;"><?= e($product['brand_name']) ?></span>
                    </td>
                    <td><?= e($product['category_name']) ?></td>
                    <td><strong style="color: var(--primary);"><?= money($product['sale_price'] ?: $product['price']) ?></strong></td>
                    <td>
                        <?php if ($product['stock'] > 10): ?>
                            <span class="badge badge-success"><?= (int) $product['stock'] ?></span>
                        <?php else: ?>
                            <span class="badge badge-danger"><?= (int) $product['stock'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-info"><?= e($product['status']) ?></span></td>
                    <td>
                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                            <a class="btn btn-sm btn-outline" href="<?= url('admin/products/edit?id=' . $product['id']) ?>"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" action="<?= url('admin/products/delete') ?>" style="margin: 0;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                <button class="btn btn-sm" style="color: var(--danger); border-color: var(--danger); background: transparent;" data-confirm="Xóa mềm sản phẩm này?" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
