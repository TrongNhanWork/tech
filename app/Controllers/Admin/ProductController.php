<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Upload;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Models\Product;

final class ProductController extends Controller
{
    public function index(): void
    {
        require_permission('products.view');
        $this->view('admin/products/index', [
            'title' => 'Quản lý sản phẩm',
            'products' => (new Product())->allForAdmin(),
        ], 'admin');
    }

    public function create(): void
    {
        require_permission('products.create');
        $this->form();
    }

    public function store(): void
    {
        require_permission('products.create');
        $model = new Product();
        $payload = $this->payload();
        $images = $this->uploadedImages();
        if ($images) {
            $payload['thumbnail'] = $images[0];
        }
        $productId = $model->create($payload);
        foreach ($images as $index => $image) {
            $model->addImage($productId, $image, $index === 0);
        }
        $model->replaceSpecs($productId, $this->parseSpecs((string) ($_POST['specs'] ?? '')));
        (new ActivityLog())->record(current_user()['id'] ?? null, 'product_created', 'Thêm sản phẩm ' . $payload['name'], 'products', $productId);
        flash('success', 'Đã thêm sản phẩm.');
        $this->redirect('admin/products');
    }

    public function edit(): void
    {
        require_permission('products.update');
        $product = (new Product())->find((int) ($_GET['id'] ?? 0));
        if (!$product) {
            $this->redirect('admin/products');
        }
        $this->form($product);
    }

    public function update(): void
    {
        require_permission('products.update');
        $model = new Product();
        $productId = (int) $_POST['id'];
        $payload = $this->payload();
        $images = $this->uploadedImages();
        if ($images) {
            $payload['thumbnail'] = $images[0];
        }
        $model->update($productId, $payload);
        foreach ($images as $index => $image) {
            $model->addImage($productId, $image, $index === 0);
        }
        $model->replaceSpecs($productId, $this->parseSpecs((string) ($_POST['specs'] ?? '')));
        (new ActivityLog())->record(current_user()['id'] ?? null, 'product_updated', 'Cập nhật sản phẩm ' . $payload['name'], 'products', $productId);
        flash('success', 'Đã cập nhật sản phẩm.');
        $this->redirect('admin/products');
    }

    public function delete(): void
    {
        require_permission('products.delete');
        $productId = (int) $_POST['id'];
        (new Product())->softDelete($productId);
        (new ActivityLog())->record(current_user()['id'] ?? null, 'product_deleted', 'Xóa mềm sản phẩm', 'products', $productId);
        flash('success', 'Đã xóa mềm sản phẩm.');
        $this->redirect('admin/products');
    }

    private function form(?array $product = null): void
    {
        $this->view('admin/products/form', [
            'title' => $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm',
            'product' => $product,
            'categories' => (new Category())->active(),
            'brands' => (new Brand())->active(),
        ], 'admin');
    }

    private function payload(): array
    {
        $name = trim((string) $_POST['name']);
        return [
            'category_id' => (int) $_POST['category_id'],
            'brand_id' => (int) $_POST['brand_id'],
            'name' => $name,
            'slug' => trim((string) ($_POST['slug'] ?: strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name)))),
            'sku' => trim((string) $_POST['sku']),
            'short_description' => trim((string) $_POST['short_description']),
            'description' => trim((string) $_POST['description']),
            'price' => (float) $_POST['price'],
            'sale_price' => $_POST['sale_price'] !== '' ? (float) $_POST['sale_price'] : null,
            'stock' => (int) $_POST['stock'],
            'warranty_months' => (int) $_POST['warranty_months'],
            'status' => $_POST['status'] ?? 'active',
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_flash_sale' => isset($_POST['is_flash_sale']) ? 1 : 0,
            'thumbnail' => trim((string) ($_POST['thumbnail'] ?? 'products/default.svg')),
        ];
    }

    private function uploadedImages(): array
    {
        $paths = [];
        if (empty($_FILES['images']['name'][0])) {
            return $paths;
        }

        foreach ($_FILES['images']['name'] as $index => $name) {
            $file = [
                'name' => $name,
                'type' => $_FILES['images']['type'][$index],
                'tmp_name' => $_FILES['images']['tmp_name'][$index],
                'error' => $_FILES['images']['error'][$index],
                'size' => $_FILES['images']['size'][$index],
            ];
            $path = Upload::image($file, 'products');
            if ($path) {
                $paths[] = $path;
            }
        }
        return $paths;
    }

    private function parseSpecs(string $raw): array
    {
        $specs = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
            if (!str_contains($line, ':')) {
                continue;
            }
            [$key, $value] = array_map('trim', explode(':', $line, 2));
            $specs[$key] = $value;
        }
        return $specs;
    }
}
