<section class="page-title reveal">
    <span class="eyebrow">So sánh</span>
    <h1>So sánh sản phẩm</h1>
    <p>So sánh giá, cấu hình, bảo hành và đánh giá giữa laptop, VGA, CPU hoặc màn hình.</p>
</section>

<section class="section reveal">
    <?php if (!$products): ?>
        <div class="content-panel">Chưa có sản phẩm để so sánh. Truyền URL dạng <strong>?ids=1,2,3</strong>.</div>
    <?php else: ?>
        <div class="table-wrap content-panel">
            <table>
                <thead><tr><th>Tiêu chí</th><?php foreach ($products as $product): ?><th><?= e($product['name']) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                    <tr><td>Giá</td><?php foreach ($products as $product): ?><td><?= money($product['sale_price'] ?: $product['price']) ?></td><?php endforeach; ?></tr>
                    <tr><td>CPU</td><?php foreach ($products as $product): ?><td><?= e($product['cpu'] ?? '-') ?></td><?php endforeach; ?></tr>
                    <tr><td>RAM</td><?php foreach ($products as $product): ?><td><?= e($product['ram'] ?? '-') ?></td><?php endforeach; ?></tr>
                    <tr><td>VGA</td><?php foreach ($products as $product): ?><td><?= e($product['vga'] ?? '-') ?></td><?php endforeach; ?></tr>
                    <tr><td>Lưu trữ</td><?php foreach ($products as $product): ?><td><?= e($product['storage'] ?? '-') ?></td><?php endforeach; ?></tr>
                    <tr><td>Bảo hành</td><?php foreach ($products as $product): ?><td><?= (int) $product['warranty_months'] ?> tháng</td><?php endforeach; ?></tr>
                    <tr><td>Đánh giá</td><?php foreach ($products as $product): ?><td><?= number_format((float) $product['rating_avg'], 1) ?>/5</td><?php endforeach; ?></tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
