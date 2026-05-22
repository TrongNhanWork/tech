<section class="admin-title">
    <span class="eyebrow">Vận hành đơn hàng</span>
    <h1>Quản lý đơn hàng</h1>
</section>

<section class="panel reveal">
    <div class="table-wrap" data-skeleton-container="table">
        <table>
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Tổng</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><a href="<?= url('admin/orders/show?id=' . $order['id']) ?>"><?= e($order['code']) ?></a></td>
                    <td><?= e($order['customer_name']) ?></td>
                    <td><?= e($order['customer_phone']) ?></td>
                    <td><?= money($order['grand_total']) ?></td>
                    <td><?= e($order['payment_method']) ?> / <?= e($order['payment_status']) ?></td>
                    <td><?php $status = $order['status']; require __DIR__ . '/../shared/status.php'; ?></td>
                    <td>
                        <form class="inline-form" method="post" action="<?= url('admin/orders/status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                            <select name="status">
                                <option value="pending">Chờ xác nhận</option>
                                <option value="confirmed">Đã xác nhận</option>
                                <option value="packing">Đang đóng gói</option>
                                <option value="shipping">Đang giao</option>
                                <option value="delivered">Đã giao</option>
                                <option value="failed">Giao thất bại</option>
                                <option value="cancelled">Đã hủy</option>
                            </select>
                            <button class="btn btn-ghost" type="submit">Lưu</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
