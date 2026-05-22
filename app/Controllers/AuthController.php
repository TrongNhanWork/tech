<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\User;

final class AuthController extends Controller
{
    public function login(): void
    {
        $this->view('auth/login', ['title' => 'Đăng nhập']);
    }

    public function authenticate(): void
    {
        $user = (new User())->findByEmail(trim((string) ($_POST['email'] ?? '')));
        if ($user && $user['status'] === 'active' && password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            if (!empty($_POST['remember'])) {
                $token = bin2hex(random_bytes(32));
                (new User())->setRememberToken((int) $user['id'], $token);
                setcookie('remember_token', $token, time() + 60 * 60 * 24 * 30, app_config('base_url'), '', false, true);
            }
            flash('success', 'Đăng nhập thành công.');
            $this->redirect(in_array($user['role_slug'], ['super-admin', 'admin'], true) ? 'admin' : '/');
            return;
        }

        if ($user && $user['status'] === 'locked') {
            flash('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
        } else {
            flash('error', 'Email hoặc mật khẩu không đúng.');
        }
        $this->redirect('login');
    }

    public function register(): void
    {
        $this->view('auth/register', ['title' => 'Đăng ký']);
    }

    public function store(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $validator = (new Validator())->required($_POST, ['name', 'email', 'password'])->email($_POST, 'email')->minLength($_POST, 'password', 6);
        if ($validator->fails()) {
            flash('error', 'Thông tin đăng ký không hợp lệ.');
            $this->redirect('register');
        }

        // Check duplicate email
        if ((new User())->findByEmail($email)) {
            flash('error', 'Email này đã được sử dụng. Vui lòng dùng email khác hoặc đăng nhập.');
            $this->redirect('register');
        }

        (new User())->createCustomer([
            'name' => $name,
            'email' => $email,
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'password' => $password,
        ]);
        flash('success', 'Tạo tài khoản thành công. Vui lòng đăng nhập.');
        $this->redirect('login');
    }

    public function logout(): void
    {
        if (current_user()) {
            (new User())->setRememberToken((int) current_user()['id'], '');
        }
        setcookie('remember_token', '', time() - 3600, app_config('base_url'), '', false, true);
        session_destroy();
        $this->redirect('/');
    }

    public function forgot(): void
    {
        $this->view('auth/forgot', ['title' => 'Quên mật khẩu']);
    }

    public function sendReset(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $token = bin2hex(random_bytes(24));
        (new User())->setResetToken($email, $token);
        $_SESSION['last_reset_link'] = url('reset-password?token=' . $token);
        flash('success', 'Đã tạo liên kết đặt lại mật khẩu demo. Trong môi trường thật, liên kết này sẽ được gửi qua email.');
        $this->redirect('forgot-password');
    }

    public function reset(): void
    {
        $token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));
        $user = (new User())->findByResetToken($token);
        if (!$user) {
            flash('error', 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            $this->redirect('forgot-password');
        }
        $this->view('auth/reset', ['title' => 'Dat lai mat khau', 'token' => $token]);
    }

    public function updatePassword(): void
    {
        $token = trim((string) ($_POST['token'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if (strlen($password) < 6 || $password !== (string) ($_POST['password_confirmation'] ?? '')) {
            flash('error', 'Mật khẩu xác nhận không hợp lệ.');
            $this->redirect('reset-password?token=' . $token);
        }
        (new User())->resetPassword($token, $password);
        flash('success', 'Đã đặt lại mật khẩu. Vui lòng đăng nhập.');
        $this->redirect('login');
    }
}
