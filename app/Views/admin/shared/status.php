<?php
$labels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'packing' => 'Đang đóng gói',
    'shipping' => 'Đang giao',
    'delivered' => 'Đã giao',
    'failed' => 'Giao thất bại',
    'cancelled' => 'Đã hủy',
];
?>
<span class="pill <?= in_array($status, ['cancelled', 'failed'], true) ? 'danger' : '' ?>"><?= e($labels[$status] ?? $status) ?></span>
