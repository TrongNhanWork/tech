<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\DynamicContent;
use App\Models\Product;
use App\Models\Review;

final class ProductController extends Controller
{
    public function index(): void
    {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'category' => trim((string) ($_GET['category'] ?? '')),
            'brand' => trim((string) ($_GET['brand'] ?? '')),
            'min_price' => trim((string) ($_GET['min_price'] ?? '')),
            'max_price' => trim((string) ($_GET['max_price'] ?? '')),
            'in_stock' => isset($_GET['in_stock']) ? 1 : 0,
            'stock_status' => trim((string) ($_GET['stock_status'] ?? '')),
            'sale' => isset($_GET['sale']) ? 1 : 0,
            'new' => isset($_GET['new']) ? 1 : 0,
            'hot' => isset($_GET['hot']) ? 1 : 0,
            'min_rating' => trim((string) ($_GET['min_rating'] ?? '')),
            'ram' => trim((string) ($_GET['ram'] ?? '')),
            'cpu' => trim((string) ($_GET['cpu'] ?? '')),
            'vga' => trim((string) ($_GET['vga'] ?? '')),
            'storage' => trim((string) ($_GET['storage'] ?? '')),
            'color' => trim((string) ($_GET['color'] ?? '')),
            'sort' => $_GET['sort'] ?? 'newest',
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 12;
        $offset = ($page - 1) * $limit;
        $model = new Product();

        $this->view('products/index', [
            'title' => 'Sản phẩm công nghệ',
            'products' => $model->filter($filters, $limit, $offset),
            'total' => $model->countFiltered($filters),
            'page' => $page,
            'limit' => $limit,
            'filters' => $filters,
            'categories' => (new Category())->active(),
            'brands' => (new Brand())->active(),
        ]);
    }

    public function show(): void
    {
        $slug = trim((string) ($_GET['slug'] ?? ''));
        $model = new Product();
        $product = $model->findBySlug($slug);

        if (!$product) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }

        $_SESSION['viewed_products'] = array_values(array_unique(array_merge([$product['id']], $_SESSION['viewed_products'] ?? [])));
        $_SESSION['viewed_products'] = array_slice($_SESSION['viewed_products'], 0, 8);
        $dynamic = new DynamicContent();

        $this->view('products/show', [
            'title' => $product['name'],
            'product' => $product,
            'images' => $model->images((int) $product['id']),
            'specs' => $model->specs((int) $product['id']),
            'highlightSpecs' => $model->highlightSpecs((int) $product['id']),
            'optionGroups' => $model->optionGroups((int) $product['id']),
            'badges' => $model->badges((int) $product['id']),
            'serviceFeatures' => $dynamic->serviceFeatures(4),
            'productSidebarBanners' => $dynamic->banners('product_sidebar', 3),
            'activeFlashSale' => $dynamic->activeFlashSale(4),
            'related' => $model->related((int) $product['category_id'], (int) $product['id']),
            'reviews' => (new Review())->approvedForProduct((int) $product['id']),
        ]);
    }
}
