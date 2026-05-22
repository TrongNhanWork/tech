<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Review;

final class ReviewController extends Controller
{
    public function index(): void
    {
        require_permission('reviews.manage');
        $this->view('admin/reviews/index', [
            'title' => 'Quản lý đánh giá',
            'reviews' => (new Review())->allForAdmin(),
        ], 'admin');
    }

    public function update(): void
    {
        require_permission('reviews.manage');
        (new Review())->updateStatus(
            (int) $_POST['id'],
            (string) $_POST['status'],
            trim((string) ($_POST['admin_reply'] ?? '')) ?: null
        );
        flash('success', 'Đã cập nhật đánh giá.');
        $this->redirect('admin/reviews');
    }
}
