<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\PcBuild;
use App\Models\Product;

final class PcBuildController extends Controller
{
    private array $map = [
        'cpu' => 'cpu',
        'mainboard' => 'mainboard',
        'ram' => 'ram',
        'vga' => 'card-man-hinh',
        'ssd' => 'ssd-hdd',
        'psu' => 'phu-kien-cong-nghe',
        'case' => 'pc-gaming',
    ];

    public function index(): void
    {
        $product = new Product();
        $groups = [];
        foreach ($this->map as $type => $slug) {
            $groups[$type] = $product->filter(['category' => $slug, 'sort' => 'newest'], 20, 0);
        }
        $this->view('pcbuild/index', [
            'title' => 'Build PC',
            'groups' => $groups,
            'labels' => ['cpu'=>'CPU','mainboard'=>'Mainboard','ram'=>'RAM','vga'=>'VGA','ssd'=>'SSD/HDD','psu'=>'Nguồn/PSU','case'=>'Case'],
        ]);
    }

    public function save(): void
    {
        $model = new Product();
        $items = [];
        foreach (array_keys($this->map) as $type) {
            $id = (int) ($_POST[$type] ?? 0);
            if ($id > 0 && ($item = $model->find($id))) {
                $items[$type] = $item;
            }
        }
        if (!$items) {
            flash('error', 'Vui lòng chọn ít nhất một linh kiện.');
            $this->redirect('build-pc');
        }
        $buildId = (new PcBuild())->save(current_user()['id'] ?? null, trim((string) ($_POST['name'] ?? 'Cấu hình TechZone')), $items);
        foreach ($items as $item) {
            $_SESSION['cart'][(int) $item['id']] = ($_SESSION['cart'][(int) $item['id']] ?? 0) + 1;
        }
        flash('success', 'Đã lưu cấu hình #' . $buildId . ' và thêm linh kiện vào giỏ hàng.');
        $this->redirect('cart');
    }
}
