<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Upload;
use App\Models\DynamicContent;
use App\Models\Product;

final class ProductDynamicController extends Controller
{
    public function index(): void
    {
        require_permission('products.update');
        $model = new Product();
        $products = $model->allForAdmin();
        $productId = (int) ($_GET['product_id'] ?? ($products[0]['id'] ?? 0));
        $product = $productId ? $model->find($productId) : null;

        $this->view('admin/products/dynamic', [
            'title' => 'Dữ liệu động sản phẩm',
            'products' => $products,
            'product' => $product,
            'productId' => $productId,
            'images' => $productId ? $model->images($productId) : [],
            'specs' => $productId ? $model->specs($productId) : [],
            'options' => $productId ? $model->optionGroups($productId) : [],
            'badges' => (new DynamicContent())->listBadges(),
            'assignedBadges' => $productId ? $model->badges($productId) : [],
        ], 'admin');
    }

    public function storeSpec(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->saveSpecification([
            'id' => (int) ($_POST['id'] ?? 0),
            'product_id' => $productId,
            'spec_name' => trim((string) ($_POST['spec_name'] ?? '')),
            'spec_value' => trim((string) ($_POST['spec_value'] ?? '')),
            'spec_icon' => trim((string) ($_POST['spec_icon'] ?? 'fa-circle-info')),
            'display_order' => (int) ($_POST['display_order'] ?? 0),
            'is_highlight' => isset($_POST['is_highlight']) ? 1 : 0,
        ]);
        flash('success', 'Đã lưu thông số sản phẩm.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function deleteSpec(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->deleteSpecification($productId, (int) $_POST['id']);
        flash('success', 'Đã xóa thông số.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function uploadImage(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        if (!empty($_FILES['images']['name'][0])) {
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
                    (new Product())->addImage($productId, $path, isset($_POST['is_primary']) && $index === 0);
                }
            }
        }
        flash('success', 'Đã upload ảnh sản phẩm.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function primaryImage(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->setPrimaryImage($productId, (int) $_POST['id']);
        flash('success', 'Đã chọn ảnh chính.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function deleteImage(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->deleteImage($productId, (int) $_POST['id']);
        flash('success', 'Đã xóa ảnh.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function storeOptionGroup(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->saveOptionGroup([
            'id' => (int) ($_POST['id'] ?? 0),
            'product_id' => $productId,
            'group_name' => trim((string) ($_POST['group_name'] ?? '')),
            'display_order' => (int) ($_POST['display_order'] ?? 0),
        ]);
        flash('success', 'Đã lưu nhóm option.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function deleteOptionGroup(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->deleteOptionGroup($productId, (int) $_POST['id']);
        flash('success', 'Đã xóa nhóm option.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function storeOptionValue(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->saveOptionValue([
            'id' => (int) ($_POST['id'] ?? 0),
            'group_id' => (int) $_POST['group_id'],
            'value_name' => trim((string) ($_POST['value_name'] ?? '')),
            'price_adjustment' => (float) ($_POST['price_adjustment'] ?? 0),
            'is_default' => isset($_POST['is_default']) ? 1 : 0,
            'display_order' => (int) ($_POST['display_order'] ?? 0),
        ]);
        flash('success', 'Đã lưu giá trị option.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function deleteOptionValue(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->deleteOptionValue((int) $_POST['id']);
        flash('success', 'Đã xóa giá trị option.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function assignBadge(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->assignBadge($productId, (int) $_POST['badge_id']);
        flash('success', 'Đã gán badge cho sản phẩm.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }

    public function removeBadge(): void
    {
        require_permission('products.update');
        $productId = (int) $_POST['product_id'];
        (new Product())->removeBadge($productId, (int) $_POST['badge_id']);
        flash('success', 'Đã gỡ badge khỏi sản phẩm.');
        $this->redirect('admin/product-dynamic?product_id=' . $productId);
    }
}
