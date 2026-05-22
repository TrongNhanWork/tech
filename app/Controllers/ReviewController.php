<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Upload;
use App\Models\Order;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Review;

final class ReviewController extends Controller
{
    public function store(): void
    {
        require_auth();
        $productId = (int) $_POST['product_id'];
        $userId = (int) current_user()['id'];

        $orderId = (new Order())->getPurchasedOrderId($userId, $productId);
        if (!$orderId) {
            flash('error', 'Bạn chỉ có thể đánh giá sản phẩm sau khi đơn hàng đã giao thành công.');
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('products')));
            return;
        }

        $reviewModel = new Review();
        if ($reviewModel->hasReviewed($userId, $productId)) {
            flash('error', 'Bạn đã đánh giá sản phẩm này rồi. Mỗi sản phẩm chỉ được đánh giá 1 lần.');
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('products')));
            return;
        }
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $image = Upload::image($_FILES['image'], 'reviews');
        }
        $reviewModel->create([
            'user_id' => $userId,
            'product_id' => $productId,
            'order_id' => $orderId,
            'rating' => max(1, min(5, (int) $_POST['rating'])),
            'comment' => trim((string) $_POST['comment']),
            'image' => $image,
        ]);
        (new ActivityLog())->record($userId, 'review_created', 'Khách hàng gửi đánh giá sản phẩm', 'products', $productId);
        (new Notification())->create('review', 'Đánh giá mới', 'Có đánh giá mới đang chờ duyệt.', url('admin/reviews'));
        flash('success', 'Đánh giá đã gửi và đang chờ admin duyệt.');
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('products')));
    }
}
