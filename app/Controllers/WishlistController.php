<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Wishlist;

final class WishlistController extends Controller
{
    public function index(): void
    {
        require_auth();
        $this->view('account/wishlist', [
            'title' => 'Sản phẩm yêu thích',
            'products' => (new Wishlist())->byUser((int) current_user()['id']),
        ]);
    }

    public function toggle(): void
    {
        require_auth();
        $active = (new Wishlist())->toggle((int) current_user()['id'], (int) $_POST['product_id']);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => true, 'active' => $active, 'message' => $active ? 'Đã thêm vào danh sách yêu thích.' : 'Đã xóa khỏi danh sách yêu thích.'], JSON_UNESCAPED_UNICODE);
    }
}
