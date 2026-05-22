<section class="admin-title"><span class="eyebrow">Thông tin khách hàng</span><h1>Quản lý khách hàng</h1></section>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Khách hàng</th><th>Email</th><th>SĐT</th><th>Đơn hàng</th><th>Đã chi</th><th>Trạng thái</th></tr></thead>
            <tbody>
            <?php foreach ($customers as $customer): ?>
                <tr><td><?= e($customer['name']) ?></td><td><?= e($customer['email']) ?></td><td><?= e($customer['phone']) ?></td><td><?= (int) $customer['order_count'] ?></td><td><?= money($customer['total_spent']) ?></td><td><span class="pill"><?= e($customer['status']) ?></span></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
