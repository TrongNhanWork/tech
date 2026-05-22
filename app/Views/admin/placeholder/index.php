<section class="admin-title">
    <div>
        <span class="eyebrow">Khung module</span>
        <h1><?= e($title) ?></h1>
    </div>
</section>

<section class="admin-grid">
    <div class="panel">
        <h2>Phạm vi module</h2>
        <p class="muted"><?= e($description) ?></p>
        <p>Bảng database đã sẵn sàng, có khóa chính/khóa ngoại trong database/schema.sql. Controller và view này là khung để mở rộng CRUD riêng cho từng module.</p>
    </div>
    <div class="stat-card">
        <span>Bản ghi hiện có</span>
        <strong><?= (int) $count ?></strong>
        <i class="fa-solid fa-database"></i>
    </div>
</section>

<section class="panel">
    <h2>Dữ liệu mới nhất</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <?php foreach (array_keys($items[0] ?? ['id' => '']) as $column): ?>
                        <th><?= e($column) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <?php foreach ($item as $value): ?>
                            <td><?= e(is_scalar($value) ? (string) $value : '') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
