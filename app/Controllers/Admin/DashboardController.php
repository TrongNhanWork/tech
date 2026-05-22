<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Dashboard;

final class DashboardController extends Controller
{
    public function index(): void
    {
        require_permission('dashboard.view');
        $dashboard = new Dashboard();
        $notificationFeed = $dashboard->notificationFeed(8);

        $this->view('admin/dashboard/index', [
            'title' => 'Dashboard Admin',
            'summaryStats' => $dashboard->summaryStats(),
            'revenue7Days' => $dashboard->revenue7Days(),
            'orderStatusStats' => $dashboard->orderStatusStats(),
            'topSellingProducts' => $dashboard->topSellingProducts(5),
            'monthlyRevenue' => $dashboard->monthlyRevenue(),
            'latestOrders' => $dashboard->latestOrders(8),
            'adminAlerts' => $dashboard->adminAlerts(),
            'notificationFeed' => $notificationFeed,
            'notificationCount' => $dashboard->notificationCount(),
            'orderStatusLabels' => $dashboard->orderStatusLabels(),
        ], 'admin');
    }
}
