<?php $isEdit = (bool) $product; ?>
<section class="admin-title"><span class="eyebrow">Product form</span><h1><?= e($title) ?></h1></section>
<form class="panel form-grid" method="post" action="<?= url($isEdit ? 'admin/products/update' : 'admin/products/store') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><?php endif; ?>
    <label>Tên sản phẩm<input name="name" required value="<?= e($product['name'] ?? '') ?>"></label>
    <label>Slug<input name="slug" value="<?= e($product['slug'] ?? '') ?>"></label>
    <label>SKU<input name="sku" required value="<?= e($product['sku'] ?? '') ?>"></label>
    <label>Thumbnail<input name="thumbnail" value="<?= e($product['thumbnail'] ?? 'products/default.svg') ?>"></label>
    <label class="full">Tải ảnh sản phẩm<input type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple></label>
    <label>Danh mục<select name="category_id"><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= ($product['category_id'] ?? 0) == $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
    <label>Thương hiệu<select name="brand_id"><?php foreach ($brands as $brand): ?><option value="<?= (int) $brand['id'] ?>" <?= ($product['brand_id'] ?? 0) == $brand['id'] ? 'selected' : '' ?>><?= e($brand['name']) ?></option><?php endforeach; ?></select></label>
    <label>Giá gốc<input type="number" name="price" required value="<?= e($product['price'] ?? '') ?>"></label>
    <label>Giá sale<input type="number" name="sale_price" value="<?= e($product['sale_price'] ?? '') ?>"></label>
    <label>Tồn kho<input type="number" name="stock" value="<?= e($product['stock'] ?? 0) ?>"></label>
    <label>Bảo hành tháng<input type="number" name="warranty_months" value="<?= e($product['warranty_months'] ?? 12) ?>"></label>
    <label>Trạng thái<select name="status"><option value="active">Hiển thị</option><option value="inactive">Ẩn</option></select></label>
    <label class="check"><input type="checkbox" name="is_featured" <?= !empty($product['is_featured']) ? 'checked' : '' ?>> Sản phẩm nổi bật</label>
    <label class="check"><input type="checkbox" name="is_flash_sale" <?= !empty($product['is_flash_sale']) ? 'checked' : '' ?>> Flash sale</label>
    <label class="full">Mô tả ngắn<textarea name="short_description"><?= e($product['short_description'] ?? '') ?></textarea></label>
    <label class="full">Mô tả chi tiết<textarea name="description"><?= e($product['description'] ?? '') ?></textarea></label>
    <label class="full">Thông số kỹ thuật, mỗi dòng một cặp tên: giá trị<textarea name="specs" placeholder="CPU: Intel Core i7&#10;RAM: 16GB DDR5&#10;VGA: RTX 4060"></textarea></label>
    <button class="btn btn-primary" type="submit">Lưu sản phẩm</button>
</form>
