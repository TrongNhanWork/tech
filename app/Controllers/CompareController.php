<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

final class CompareController extends Controller
{
    public function index(): void
    {
        $ids = array_filter(array_map('intval', explode(',', (string) ($_GET['ids'] ?? ''))));
        $products = [];
        $model = new Product();
        foreach (array_slice($ids, 0, 4) as $id) {
            $product = $model->find($id);
            if ($product) {
                $product['specs'] = $model->specs($id);
                $products[] = $product;
            }
        }
        $this->view('compare/index', ['title' => 'So sánh sản phẩm', 'products' => $products]);
    }
}
