<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;

final class SupplierController extends Controller
{
    public function index(): void
    {
        require_permission('suppliers.manage');
        $this->view('admin/suppliers/index', [
            'title' => 'Quản lý nhà cung cấp',
            'suppliers' => (new Supplier())->all(),
            'products' => (new Product())->allForAdmin(),
            'purchaseOrders' => (new PurchaseOrder())->all(),
        ], 'admin');
    }

    public function store(): void
    {
        require_permission('suppliers.manage');
        (new Supplier())->create($this->payload());
        (new ActivityLog())->record(current_user()['id'] ?? null, 'supplier_created', 'Thêm nhà cung cấp ' . $_POST['name'], 'suppliers');
        flash('success', 'Đã thêm nhà cung cấp.');
        $this->redirect('admin/suppliers');
    }

    public function purchase(): void
    {
        require_permission('suppliers.manage');
        $id = (new PurchaseOrder())->create([
            'supplier_id' => (int) $_POST['supplier_id'],
            'product_id' => (int) $_POST['product_id'],
            'quantity' => (int) $_POST['quantity'],
            'unit_cost' => (float) $_POST['unit_cost'],
            'created_by' => current_user()['id'] ?? null,
        ]);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'purchase_order_created', 'Tạo phiếu nhập #' . $id, 'purchase_orders', $id);
        flash('success', 'Đã tạo phiếu nhập hàng.');
        $this->redirect('admin/suppliers');
    }

    public function receive(): void
    {
        require_permission('suppliers.manage');
        $id = (int) $_POST['id'];
        (new PurchaseOrder())->receive($id);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'purchase_order_received', 'Nhận hàng phiếu nhập #' . $id, 'purchase_orders', $id);
        flash('success', 'Đã nhận hàng và cập nhật tồn kho.');
        $this->redirect('admin/suppliers');
    }

    private function payload(): array
    {
        return [
            'name' => trim((string) $_POST['name']),
            'contact_name' => trim((string) ($_POST['contact_name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'note' => trim((string) ($_POST['note'] ?? '')),
            'status' => isset($_POST['status']) ? 1 : 0,
        ];
    }
}
