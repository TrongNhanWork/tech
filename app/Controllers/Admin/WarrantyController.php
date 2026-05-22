<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Warranty;

final class WarrantyController extends Controller
{
    public function index(): void
    {
        require_permission('warranty.manage');
        $this->view('admin/warranties/index', [
            'title' => 'Quản lý bảo hành',
            'warranties' => (new Warranty())->all(),
            'products' => (new Product())->allForAdmin(),
            'customers' => (new User())->customers(),
            'orders' => (new Order())->all(),
        ], 'admin');
    }

    public function store(): void
    {
        require_permission('warranty.manage');
        $code = trim((string) ($_POST['warranty_code'] ?? '')) ?: 'WTZ' . date('ymdHis') . random_int(10, 99);
        (new Warranty())->create([
            'warranty_code' => $code,
            'order_id' => (int) ($_POST['order_id'] ?? 0),
            'product_id' => (int) $_POST['product_id'],
            'user_id' => (int) ($_POST['user_id'] ?? 0),
            'serial_number' => trim((string) ($_POST['serial_number'] ?? '')),
            'starts_at' => $_POST['starts_at'],
            'ends_at' => $_POST['ends_at'],
            'status' => $_POST['status'] ?? 'active',
            'note' => trim((string) ($_POST['note'] ?? '')),
        ]);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'warranty_created', 'Tạo bảo hành ' . $code, 'warranties');
        flash('success', 'Đã tạo phiếu bảo hành.');
        $this->redirect('admin/warranties');
    }
}
