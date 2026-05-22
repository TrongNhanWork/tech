<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

final class CartController extends Controller
{
    public function index(): void
    {
        $this->view('cart/index', [
            'title' => 'Giỏ hàng',
            'items' => $this->items(),
        ]);
    }

    public function add(): void
    {
        $id = (int) ($_POST['product_id'] ?? $_GET['id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));
        $product = (new Product())->find($id);

        if (!$product || $product['status'] !== 'active') {
            $msg = 'Sản phẩm không tồn tại hoặc đã ngừng bán.';
            if ($this->wantsJson()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => $msg], JSON_UNESCAPED_UNICODE);
                return;
            }
            flash('error', $msg);
            $this->redirect('cart');
            return;
        }

        $stock = (int) $product['stock'];
        if ($stock < 1) {
            $msg = 'Sản phẩm "' . $product['name'] . '" hiện đã hết hàng.';
            if ($this->wantsJson()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => $msg], JSON_UNESCAPED_UNICODE);
                return;
            }
            flash('error', $msg);
            $this->redirect('cart');
            return;
        }

        $currentQty = $_SESSION['cart'][$id] ?? 0;
        $newQty = min($currentQty + $qty, $stock);
        $_SESSION['cart'][$id] = $newQty;

        if ($currentQty + $qty > $stock) {
            $msg = 'Chỉ còn ' . $stock . ' sản phẩm trong kho. Đã thêm tối đa có thể.';
        } else {
            $msg = 'Đã thêm sản phẩm vào giỏ hàng.';
        }

        if ($this->wantsJson()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'count' => cart_count(), 'message' => $msg], JSON_UNESCAPED_UNICODE);
            return;
        }

        flash($currentQty + $qty > $stock ? 'error' : 'success', $msg);
        $this->redirect('cart');
    }

    public function update(): void
    {
        $productModel = new Product();
        foreach ($_POST['qty'] ?? [] as $id => $qty) {
            $qty = max(0, (int) $qty);
            if ($qty === 0) {
                unset($_SESSION['cart'][(int) $id]);
            } else {
                $product = $productModel->find((int) $id);
                if (!$product || $product['status'] !== 'active') {
                    unset($_SESSION['cart'][(int) $id]);
                    continue;
                }
                $_SESSION['cart'][(int) $id] = min($qty, (int) $product['stock']);
            }
        }
        flash('success', 'Đã cập nhật giỏ hàng.');
        if ($this->wantsJson()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'count' => cart_count()], JSON_UNESCAPED_UNICODE);
            return;
        }
        $this->redirect('cart');
    }

    public function remove(): void
    {
        unset($_SESSION['cart'][(int) ($_POST['id'] ?? 0)]);
        flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        $this->redirect('cart');
    }

    private function items(): array
    {
        $items = [];
        foreach ($_SESSION['cart'] ?? [] as $id => $qty) {
            $product = (new Product())->find((int) $id);
            if (!$product) {
                continue;
            }
            $product['qty'] = min((int) $qty, (int) $product['stock']);
            $product['final_price'] = (float) ($product['sale_price'] ?: $product['price']);
            $product['line_total'] = $product['qty'] * $product['final_price'];
            $items[] = $product;
        }
        return $items;
    }

    private function wantsJson(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }
}
