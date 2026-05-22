<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Voucher;
use App\Models\ActivityLog;

final class VoucherController extends Controller
{
    public function index(): void
    {
        require_permission('vouchers.manage');
        $this->view('admin/vouchers/index', [
            'title' => 'Quản lý Voucher',
            'vouchers' => (new Voucher())->all(),
        ], 'admin');
    }

    public function store(): void
    {
        require_permission('vouchers.manage');
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'code' => trim((string) ($_POST['code'] ?? '')),
            'type' => $_POST['type'] ?? 'percent',
            'value' => (float) ($_POST['value'] ?? 0),
            'min_order' => (float) ($_POST['min_order'] ?? 0),
            'max_discount' => (float) ($_POST['max_discount'] ?? 0),
            'usage_limit' => (int) ($_POST['usage_limit'] ?? 0),
            'starts_at' => str_replace('T', ' ', (string) ($_POST['starts_at'] ?? date('Y-m-d H:i:s'))),
            'ends_at' => str_replace('T', ' ', (string) ($_POST['ends_at'] ?? date('Y-m-d H:i:s', strtotime('+7 days')))),
            'status' => isset($_POST['status']) ? 1 : 0,
        ];

        $model = new Voucher();
        if ($id > 0) {
            $model->update($id, $data);
            (new ActivityLog())->record(current_user()['id'] ?? null, 'voucher_updated', 'Cập nhật voucher ' . $data['code'], 'vouchers', $id);
            flash('success', 'Đã cập nhật voucher.');
        } else {
            $id = $model->create($data);
            (new ActivityLog())->record(current_user()['id'] ?? null, 'voucher_created', 'Tạo voucher ' . $data['code'], 'vouchers', $id);
            flash('success', 'Đã tạo voucher.');
        }

        $this->redirect('admin/vouchers');
    }

    public function delete(): void
    {
        require_permission('vouchers.manage');
        $id = (int) $_POST['id'];
        (new Voucher())->delete($id);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'voucher_deleted', 'Xóa voucher', 'vouchers', $id);
        flash('success', 'Đã xóa voucher.');
        $this->redirect('admin/vouchers');
    }
}
