<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\GenericAdminModel;

final class PlaceholderController extends Controller
{
    private array $modules = [
        'brands' => ['title' => 'Quản lý thương hiệu', 'table' => 'brands', 'description' => 'CRUD thương hiệu, logo, quốc gia, website và mô tả.'],
        'payments' => ['title' => 'Quản lý thanh toán', 'table' => 'payments', 'description' => 'Xác nhận chuyển khoản, từ chối giao dịch, xem ảnh minh chứng.'],
        'inventory' => ['title' => 'Quản lý tồn kho', 'table' => 'inventory_movements', 'description' => 'Nhập kho, xuất kho, điều chỉnh và lịch sử tồn kho.'],
        'vouchers' => ['title' => 'Quản lý voucher', 'table' => 'vouchers', 'description' => 'Mã giảm giá phần trăm, tiền mặt, giới hạn thời gian và lượt dùng.'],
        'flash-sales' => ['title' => 'Quản lý flash sale', 'table' => 'flash_sales', 'description' => 'Chương trình sale, countdown, sản phẩm và số lượng giới hạn.'],
        'banners' => ['title' => 'Quản lý banner', 'table' => 'banners', 'description' => 'Banner trang chủ, danh mục, đăng nhập, sắp xếp và bật tắt.'],
        'reviews' => ['title' => 'Quản lý đánh giá', 'table' => 'reviews', 'description' => 'Duyệt đánh giá, ẩn hiện, xóa và phản hồi khách hàng.'],
        'chats' => ['title' => 'Quản lý chat CSKH', 'table' => 'chats', 'description' => 'Hội thoại, tin nhắn, phân công nhân viên và trạng thái đã đọc.'],
        'posts' => ['title' => 'Quản lý blog', 'table' => 'posts', 'description' => 'Tin công nghệ, hướng dẫn build PC, SEO và ảnh bìa.'],
        'reports' => ['title' => 'Báo cáo thống kê', 'table' => 'orders', 'description' => 'Báo cáo doanh thu, đơn hàng, tồn kho, sản phẩm bán chạy và xuất file.'],
        'settings' => ['title' => 'Cài đặt hệ thống', 'table' => 'settings', 'description' => 'Thông tin website, ngân hàng, phí ship, SMTP và liên hệ.'],
        'pc-builds' => ['title' => 'Build PC', 'table' => 'pc_builds', 'description' => 'Chon linh kien, tinh tong tien, kiem tra tuong thich va luu cau hinh.'],
    ];

    public function show(): void
    {
        require_admin();
        $module = trim((string) ($_GET['module'] ?? 'brands'));
        $config = $this->modules[$module] ?? $this->modules['brands'];
        $model = new GenericAdminModel();

        $this->view('admin/placeholder/index', [
            'title' => $config['title'],
            'module' => $module,
            'description' => $config['description'],
            'count' => $model->count($config['table']),
            'items' => $model->latest($config['table'], 10),
        ], 'admin');
    }
}
