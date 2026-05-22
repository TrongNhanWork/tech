<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Dashboard;

final class ReportController extends Controller
{
    public function salesCsv(): void
    {
        require_permission('reports.view');
        $rows = (new Dashboard())->topProducts();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=bao-cao-san-pham-ban-chay.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['SKU', 'Sản phẩm', 'Đã bán', 'Doanh thu']);
        foreach ($rows as $row) {
            fputcsv($out, [$row['sku'], $row['name'], $row['sold'], $row['revenue']]);
        }
        fclose($out);
        exit;
    }
}
