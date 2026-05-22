<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Upload;
use App\Models\Category;

final class CategoryController extends Controller
{
    public function index(): void
    {
        require_permission('products.view');
        $this->view('admin/categories/index', [
            'title' => 'Quản lý danh mục',
            'categories' => (new Category())->all(),
        ], 'admin');
    }

    public function store(): void
    {
        require_permission('products.create');
        (new Category())->create($this->payload());
        flash('success', 'Đã thêm danh mục.');
        $this->redirect('admin/categories');
    }

    public function update(): void
    {
        require_permission('products.update');
        (new Category())->update((int) $_POST['id'], $this->payload());
        flash('success', 'Đã cập nhật danh mục.');
        $this->redirect('admin/categories');
    }

    public function delete(): void
    {
        require_permission('products.delete');
        (new Category())->delete((int) $_POST['id']);
        flash('success', 'Đã xóa danh mục.');
        $this->redirect('admin/categories');
    }

    private function payload(): array
    {
        $image = trim((string) ($_POST['image'] ?? ''));
        if (!empty($_FILES['image']['name'])) {
            $image = Upload::image($_FILES['image'], 'categories') ?: $image;
        }

        return [
            'parent_id' => (int) ($_POST['parent_id'] ?? 0),
            'name' => trim((string) $_POST['name']),
            'slug' => trim((string) $_POST['slug']),
            'icon' => trim((string) ($_POST['icon'] ?? 'fa-microchip')),
            'image' => $image,
            'display_order' => (int) ($_POST['display_order'] ?? 0),
            'status' => isset($_POST['status']) ? 1 : 0,
        ];
    }
}
