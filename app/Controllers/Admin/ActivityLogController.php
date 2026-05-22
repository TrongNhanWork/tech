<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ActivityLog;

final class ActivityLogController extends Controller
{
    public function index(): void
    {
        require_permission('dashboard.view');
        $this->view('admin/activity_logs/index', [
            'title' => 'Lịch sử hoạt động',
            'logs' => (new ActivityLog())->latest(150),
        ], 'admin');
    }
}
