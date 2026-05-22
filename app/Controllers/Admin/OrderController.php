<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ActivityLog;

final class OrderController extends Controller
{
    public function index(): void
    {
        require_permission('orders.manage');
        $this->view('admin/orders/index', [
            'title' => 'Quản lý đơn hàng',
            'orders' => (new Order())->all(),
        ], 'admin');
    }

    public function show(): void
    {
        require_permission('orders.manage');
        $model = new Order();
        $order = $model->find((int) ($_GET['id'] ?? 0));
        if (!$order) {
            $this->redirect('admin/orders');
        }
        $this->view('admin/orders/show', [
            'title' => 'Chi tiết đơn hàng',
            'order' => $order,
            'items' => $model->items((int) $order['id']),
            'histories' => $model->histories((int) $order['id']),
            'payments' => (new Payment())->byOrder((int) $order['id']),
            'timeline' => ['pending', 'confirmed', 'packing', 'shipping', 'delivered'],
        ], 'admin');
    }

    public function updateStatus(): void
    {
        require_permission('orders.manage');
        $success = (new Order())->updateStatus((int) $_POST['id'], (string) $_POST['status']);
        if ($success) {
            flash('success', 'Đã cập nhật trạng thái đơn hàng.');
        } else {
            flash('error', 'Không thể chuyển trạng thái này. Vui lòng kiểm tra quy trình xử lý đơn hàng.');
        }
        $this->redirect('admin/orders/show?id=' . (int) $_POST['id']);
    }

    public function confirmPayment(): void
    {
        require_permission('orders.manage');
        (new Payment())->confirm((int) $_POST['payment_id']);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'payment_confirmed', 'Xác nhận thanh toán đơn hàng', 'orders', (int) $_POST['order_id']);
        flash('success', 'Đã xác nhận thanh toán.');
        $this->redirect('admin/orders/show?id=' . (int) $_POST['order_id']);
    }

    public function rejectPayment(): void
    {
        require_permission('orders.manage');
        (new Payment())->reject((int) $_POST['payment_id']);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'payment_rejected', 'Từ chối thanh toán đơn hàng', 'orders', (int) $_POST['order_id']);
        flash('success', 'Đã từ chối thanh toán.');
        $this->redirect('admin/orders/show?id=' . (int) $_POST['order_id']);
    }
}
