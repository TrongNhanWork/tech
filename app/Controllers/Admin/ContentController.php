<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Upload;
use App\Models\ActivityLog;
use App\Models\DynamicContent;
use App\Models\Product;

final class ContentController extends Controller
{
    public function banners(): void
    {
        require_permission('settings.manage');
        $this->view('admin/content/banners', [
            'title' => 'Quản lý banner',
            'banners' => (new DynamicContent())->listBanners(),
        ], 'admin');
    }

    public function storeBanner(): void
    {
        require_permission('settings.manage');
        $image = trim((string) ($_POST['image'] ?? ''));
        if (!empty($_FILES['image_upload']['name'])) {
            $image = Upload::image($_FILES['image_upload'], 'banners') ?: $image;
        }

        (new DynamicContent())->saveBanner([
            'id' => (int) ($_POST['id'] ?? 0),
            'title' => trim((string) ($_POST['title'] ?? '')),
            'subtitle' => trim((string) ($_POST['subtitle'] ?? '')),
            'image' => $image ?: 'landing_hero.png',
            'link' => trim((string) ($_POST['link'] ?? 'products')),
            'position' => trim((string) ($_POST['position'] ?? 'home_hero_main')),
            'display_order' => (int) ($_POST['display_order'] ?? 0),
            'status' => isset($_POST['status']) ? 1 : 0,
        ]);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'banner_saved', 'Lưu banner trang chủ', 'banners');
        flash('success', 'Đã lưu banner.');
        $this->redirect('admin/banners');
    }

    public function deleteBanner(): void
    {
        require_permission('settings.manage');
        (new DynamicContent())->deleteBanner((int) $_POST['id']);
        flash('success', 'Đã xóa banner.');
        $this->redirect('admin/banners');
    }

    public function serviceFeatures(): void
    {
        require_permission('settings.manage');
        $this->view('admin/content/service_features', [
            'title' => 'Quản lý cam kết dịch vụ',
            'features' => (new DynamicContent())->listServiceFeatures(),
        ], 'admin');
    }

    public function storeServiceFeature(): void
    {
        require_permission('settings.manage');
        (new DynamicContent())->saveServiceFeature([
            'id' => (int) ($_POST['id'] ?? 0),
            'title' => trim((string) ($_POST['title'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'icon' => trim((string) ($_POST['icon'] ?? 'fa-circle-check')),
            'display_order' => (int) ($_POST['display_order'] ?? 0),
            'status' => isset($_POST['status']) ? 1 : 0,
        ]);
        flash('success', 'Đã lưu cam kết dịch vụ.');
        $this->redirect('admin/service-features');
    }

    public function deleteServiceFeature(): void
    {
        require_permission('settings.manage');
        (new DynamicContent())->deleteServiceFeature((int) $_POST['id']);
        flash('success', 'Đã xóa cam kết.');
        $this->redirect('admin/service-features');
    }

    public function badges(): void
    {
        require_permission('products.update');
        $this->view('admin/content/badges', [
            'title' => 'Quản lý badge sản phẩm',
            'badges' => (new DynamicContent())->listBadges(),
        ], 'admin');
    }

    public function storeBadge(): void
    {
        require_permission('products.update');
        (new DynamicContent())->saveBadge([
            'id' => (int) ($_POST['id'] ?? 0),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'bg_color' => trim((string) ($_POST['bg_color'] ?? '#EF233C')),
            'text_color' => trim((string) ($_POST['text_color'] ?? '#FFFFFF')),
            'icon' => trim((string) ($_POST['icon'] ?? 'fa-tag')),
            'status' => isset($_POST['status']) ? 1 : 0,
        ]);
        flash('success', 'Đã lưu badge.');
        $this->redirect('admin/badges');
    }

    public function deleteBadge(): void
    {
        require_permission('products.update');
        (new DynamicContent())->deleteBadge((int) $_POST['id']);
        flash('success', 'Đã xóa badge.');
        $this->redirect('admin/badges');
    }

    public function flashSales(): void
    {
        require_permission('vouchers.manage');
        $model = new DynamicContent();
        $selectedId = (int) ($_GET['id'] ?? 0);
        $sales = $model->listFlashSales();
        if (!$selectedId && $sales) {
            $selectedId = (int) $sales[0]['id'];
        }

        $this->view('admin/content/flash_sales', [
            'title' => 'Quản lý Flash Sale',
            'sales' => $sales,
            'items' => $selectedId ? $model->flashItems($selectedId) : [],
            'selectedId' => $selectedId,
            'products' => (new Product())->allForAdmin(),
        ], 'admin');
    }

    public function storeFlashSale(): void
    {
        require_permission('vouchers.manage');
        $id = (new DynamicContent())->saveFlashSale([
            'id' => (int) ($_POST['id'] ?? 0),
            'title' => trim((string) ($_POST['title'] ?? 'Flash Sale')),
            'start_time' => str_replace('T', ' ', (string) ($_POST['start_time'] ?? date('Y-m-d H:i:s'))),
            'end_time' => str_replace('T', ' ', (string) ($_POST['end_time'] ?? date('Y-m-d H:i:s', strtotime('+7 days')))),
            'status' => isset($_POST['status']) ? 1 : 0,
        ]);
        flash('success', 'Đã lưu chương trình Flash Sale.');
        $this->redirect('admin/flash-sales?id=' . $id);
    }

    public function storeFlashItem(): void
    {
        require_permission('vouchers.manage');
        (new DynamicContent())->saveFlashItem([
            'flash_sale_id' => (int) $_POST['flash_sale_id'],
            'product_id' => (int) $_POST['product_id'],
            'sale_price' => (float) ($_POST['sale_price'] ?? 0),
            'discount_percent' => (float) ($_POST['discount_percent'] ?? 0),
            'sale_quantity' => (int) ($_POST['sale_quantity'] ?? 0),
            'sold_quantity' => (int) ($_POST['sold_quantity'] ?? 0),
            'display_order' => (int) ($_POST['display_order'] ?? 0),
        ]);
        flash('success', 'Đã thêm sản phẩm vào Flash Sale.');
        $this->redirect('admin/flash-sales?id=' . (int) $_POST['flash_sale_id']);
    }

    public function deleteFlashItem(): void
    {
        require_permission('vouchers.manage');
        (new DynamicContent())->deleteFlashItem((int) $_POST['id']);
        flash('success', 'Đã xóa sản phẩm khỏi Flash Sale.');
        $this->redirect('admin/flash-sales?id=' . (int) $_POST['flash_sale_id']);
    }

    public function deleteFlashSale(): void
    {
        require_permission('vouchers.manage');
        (new DynamicContent())->deleteFlashSale((int) $_POST['id']);
        flash('success', 'Đã xóa chương trình Flash Sale.');
        $this->redirect('admin/flash-sales');
    }
}
