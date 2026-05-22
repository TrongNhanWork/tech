<section class="page-title reveal">
    <span class="eyebrow">Build PC</span>
    <h1>Tự build cấu hình PC</h1>
    <p>Chọn CPU, mainboard, RAM, VGA, SSD, nguồn và case. Hệ thống tính tổng tiền và cảnh báo cấu hình thiếu linh kiện.</p>
</section>

<section class="cart-layout reveal">
    <form class="content-panel form-grid" method="post" action="<?= url('build-pc/save') ?>" data-pc-build>
        <?= csrf_field() ?>
        <label class="full">Tên cấu hình<input name="name" value="Cấu hình TechZone"></label>
        <?php foreach ($groups as $type => $products): ?>
            <label><?= e($labels[$type]) ?>
                <select name="<?= e($type) ?>" data-build-part>
                    <option value="" data-price="0">Chưa chọn</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= (int) $product['id'] ?>" data-price="<?= (float) ($product['sale_price'] ?: $product['price']) ?>"><?= e($product['name']) ?> - <?= money($product['sale_price'] ?: $product['price']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endforeach; ?>
        <button class="btn btn-primary" type="submit">Lưu build và thêm vào giỏ</button>
    </form>
    <aside class="summary-card">
        <h2>Tổng cấu hình</h2>
        <div><span>Tạm tính</span><strong data-build-total>0đ</strong></div>
        <div><span>Cảnh báo</span><strong data-build-warning>Chưa đủ linh kiện</strong></div>
        <p class="muted">Kiểm tra tương thích cơ bản: cần CPU, mainboard, RAM, VGA, SSD, PSU và case. Nếu chọn VGA cao cấp, nên dùng nguồn công suất tốt.</p>
    </aside>
</section>
