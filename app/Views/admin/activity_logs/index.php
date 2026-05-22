<section class="admin-title">
    <div><span class="eyebrow">Audit trail</span><h1>Lịch sử hoạt động</h1></div>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Thời gian</th><th>Người dùng</th><th>Vai trò</th><th>Hành động</th><th>Đối tượng</th><th>IP</th><th>Mô tả</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= e($log['created_at']) ?></td>
                    <td><?= e($log['user_name'] ?? 'Hệ thống') ?></td>
                    <td><?= e($log['role_name'] ?? '-') ?></td>
                    <td><span class="pill"><?= e($log['action']) ?></span></td>
                    <td><?= e(($log['target_type'] ?? '-') . ($log['target_id'] ? '#' . $log['target_id'] : '')) ?></td>
                    <td><?= e($log['ip_address'] ?? '-') ?></td>
                    <td><?= e($log['description']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
