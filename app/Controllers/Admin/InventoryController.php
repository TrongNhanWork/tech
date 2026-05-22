<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Inventory;
use App\Models\ActivityLog;
use App\Models\Product;

final class InventoryController extends Controller
{
    public function index(): void
    {
        require_permission('inventory.manage');
        $this->view('admin/inventory/index', [
            'title' => 'Quản lý tồn kho',
            'products' => (new Product())->allForAdmin(),
            'movements' => (new Inventory())->movements(),
        ], 'admin');
    }

    public function store(): void
    {
        require_permission('inventory.manage');
        $payload = [
            'product_id' => (int) $_POST['product_id'],
            'type' => $_POST['type'],
            'quantity' => (int) $_POST['quantity'],
            'note' => trim((string) ($_POST['note'] ?? '')),
            'created_by' => current_user()['id'] ?? null,
        ];
        try {
            (new Inventory())->record($payload);
            (new ActivityLog())->record(current_user()['id'] ?? null, 'inventory_movement', 'Cập nhật tồn kho: ' . $payload['type'] . ' ' . $payload['quantity'], 'products', $payload['product_id']);
            flash('success', 'Đã cập nhật tồn kho.');
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('admin/inventory');
    }
}
