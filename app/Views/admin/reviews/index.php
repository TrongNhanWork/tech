<section class="admin-title">
    <div><span class="eyebrow">Đánh giá sản phẩm</span><h1>Quản lý đánh giá</h1></div>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Khách hàng</th><th>Sản phẩm</th><th>Sao</th><th>Nhận xét</th><th>Ảnh</th><th>Trạng thái</th><th>Duyệt</th></tr></thead>
            <tbody>
            <?php foreach ($reviews as $review): ?>
                <tr>
                    <td><?= e($review['user_name']) ?></td>
                    <td><?= e($review['product_name']) ?></td>
                    <td><?= str_repeat('★', (int) $review['rating']) ?></td>
                    <td><?= e($review['comment']) ?></td>
                    <td><?php if ($review['image']): ?><a href="<?= upload_url($review['image']) ?>" target="_blank">Xem ảnh</a><?php else: ?>Không có<?php endif; ?></td>
                    <td><span class="pill"><?= e($review['status']) ?></span></td>
                    <td>
                        <form class="inline-form" method="post" action="<?= url('admin/reviews/update') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $review['id'] ?>">
                            <select name="status"><option value="pending">Chờ duyệt</option><option value="approved">Duyệt</option><option value="hidden">Ẩn</option></select>
                            <input name="admin_reply" placeholder="Phản hồi của admin">
                            <button class="btn btn-primary" type="submit">Lưu</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
