<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;
use App\Models\User;

final class AccountController extends Controller
{
    public function orders(): void
    {
        require_auth();
        $this->view('account/orders', [
            'title' => 'Đơn hàng của tôi',
            'orders' => (new Order())->byUser((int) current_user()['id']),
        ]);
    }

    public function profile(): void
    {
        require_auth();
        $this->view('account/profile', [
            'title' => 'Thông tin cá nhân',
            'user' => current_user(),
        ]);
    }

    public function updateProfile(): void
    {
        require_auth();
        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));

        if ($name === '') {
            flash('error', 'Họ tên không được để trống.');
            $this->redirect('account/profile');
            return;
        }

        (new User())->updateProfile((int) current_user()['id'], [
            'name' => $name,
            'phone' => $phone,
        ]);
        // Reset cached user
        current_user(true);
        flash('success', 'Đã cập nhật thông tin cá nhân.');
        $this->redirect('account/profile');
    }

    public function changePassword(): void
    {
        require_auth();
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirmation'] ?? '');

        if (!password_verify($current, current_user()['password'])) {
            flash('error', 'Mật khẩu hiện tại không đúng.');
            $this->redirect('account/profile');
            return;
        }

        if (strlen($new) < 6) {
            flash('error', 'Mật khẩu mới phải có ít nhất 6 ký tự.');
            $this->redirect('account/profile');
            return;
        }

        if ($new !== $confirm) {
            flash('error', 'Mật khẩu xác nhận không khớp.');
            $this->redirect('account/profile');
            return;
        }

        (new User())->updatePassword((int) current_user()['id'], $new);
        flash('success', 'Đã đổi mật khẩu thành công.');
        $this->redirect('account/profile');
    }

    public function showOrder(): void
    {
        require_auth();
        $id = (int) ($_GET['id'] ?? 0);
        $model = new Order();
        $order = $model->find($id);

        if (!$order || (int) $order['user_id'] !== (int) current_user()['id']) {
            flash('error', 'Không tìm thấy đơn hàng.');
            $this->redirect('account/orders');
            return;
        }

        $this->view('account/order_show', [
            'title' => 'Chi tiết đơn hàng #' . $order['code'],
            'order' => $order,
            'items' => $model->items($id),
            'histories' => $model->histories($id),
        ]);
    }

    public function cancelOrder(): void
    {
        require_auth();
        $id = (int) $_POST['id'];
        $model = new Order();
        $order = $model->find($id);

        if (!$order || (int) $order['user_id'] !== (int) current_user()['id']) {
            flash('error', 'Không tìm thấy đơn hàng.');
            $this->redirect('account/orders');
            return;
        }

        if ($order['status'] !== 'pending') {
            flash('error', 'Chỉ có thể hủy đơn hàng ở trạng thái chờ xác nhận.');
            $this->redirect('account/orders');
            return;
        }

        $model->updateStatus($id, 'cancelled');
        flash('success', 'Đã hủy đơn hàng thành công.');
        $this->redirect('account/orders');
    }
}
