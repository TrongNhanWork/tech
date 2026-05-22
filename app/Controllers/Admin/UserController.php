<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\User;

final class UserController extends Controller
{
    public function index(): void
    {
        require_permission('customers.manage');
        $this->view('admin/users/index', [
            'title' => 'Quản lý khách hàng',
            'customers' => (new User())->customers(),
        ], 'admin');
    }
}
