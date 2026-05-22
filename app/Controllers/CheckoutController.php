<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Upload;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\Product;
use App\Models\Voucher;

final class CheckoutController extends Controller
{
    public function index(): void
    {
        require_auth();
        $items = $this->items();
        if (!$items) {
            flash('error', 'Giỏ hàng đang trống.');
            $this->redirect('cart');
        }

        $this->view('checkout/index', [
            'title' => 'Thanh toán',
            'items' => $items,
            'subtotal' => array_sum(array_column($items, 'line_total')),
            'voucher' => $_SESSION['voucher'] ?? null,
        ]);
    }

    public function store(): void
    {
        require_auth();
        $items = $this->items();
        if (!$items) {
            $this->redirect('cart');
        }

        // Validate required fields
        $customerName = trim((string) ($_POST['customer_name'] ?? ''));
        $customerPhone = trim((string) ($_POST['customer_phone'] ?? ''));
        $shippingAddress = trim((string) ($_POST['shipping_address'] ?? ''));

        if ($customerName === '' || $customerPhone === '' || $shippingAddress === '') {
            flash('error', 'Vui lòng điền đầy đủ họ tên, số điện thoại và địa chỉ giao hàng.');
            $this->redirect('checkout');
            return;
        }

        // Validate stock availability before placing order
        $productModel = new Product();
        foreach ($items as $item) {
            $current = $productModel->find((int) $item['id']);
            if (!$current || $current['status'] !== 'active') {
                flash('error', 'Sản phẩm "' . ($item['name'] ?? '') . '" không còn khả dụng.');
                $this->redirect('checkout');
                return;
            }
            if ((int) $current['stock'] < (int) $item['qty']) {
                flash('error', 'Sản phẩm "' . $item['name'] . '" chỉ còn ' . $current['stock'] . ' trong kho, không đủ số lượng ' . $item['qty'] . '.');
                $this->redirect('checkout');
                return;
            }
        }

        $subtotal = array_sum(array_column($items, 'line_total'));
        $shippingFee = ($_POST['shipping_method'] ?? '') === 'express' ? 60000 : 30000;
        $discount = 0;
        $voucher = null;
        $voucherCode = trim((string) ($_POST['voucher_code'] ?? ''));
        if ($voucherCode !== '') {
            $voucherModel = new Voucher();
            $voucher = $voucherModel->findActive($voucherCode);
            if ($voucher) {
                // Check if this user already used this voucher
                if ($voucherModel->hasUserUsed((int) $voucher['id'], (int) current_user()['id'])) {
                    flash('error', 'Bạn đã sử dụng voucher này rồi.');
                    $this->redirect('checkout');
                    return;
                }
                $discount = $voucherModel->discount($voucher, $subtotal);
            }
        }

        // Prevent negative grand total
        $grandTotal = max(0, $subtotal + $shippingFee - $discount);

        // Generate unique order code with retry
        $orderCode = $this->generateOrderCode();

        $orderId = (new Order())->create([
            'user_id' => current_user()['id'],
            'code' => $orderCode,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'shipping_address' => $shippingAddress,
            'shipping_method' => $_POST['shipping_method'] ?? 'standard',
            'payment_method' => $_POST['payment_method'] ?? 'cod',
            'voucher_id' => $voucher ? (int) $voucher['id'] : null,
            'voucher_code' => $voucher ? $voucher['code'] : null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping_fee' => $shippingFee,
            'grand_total' => $grandTotal,
            'note' => trim((string) ($_POST['note'] ?? '')),
        ], $items);

        if (($_POST['payment_method'] ?? 'cod') === 'bank') {
            $proof = null;
            if (!empty($_FILES['payment_proof']['name'])) {
                $proof = Upload::image($_FILES['payment_proof'], 'payments');
            }
            (new Payment())->create([
                'order_id' => $orderId,
                'method' => 'bank',
                'amount' => $grandTotal,
                'proof_image' => $proof,
                'status' => 'waiting',
            ]);
        }

        if ($voucher && $discount > 0) {
            $voucherModel = $voucherModel ?? new Voucher();
            $voucherModel->markUsed((int) $voucher['id']);
            $voucherModel->recordUsage((int) $voucher['id'], (int) current_user()['id'], $orderId);
        }
        (new Notification())->create('order', 'Đơn hàng mới', 'Khách vừa tạo đơn hàng #' . $orderId, url('admin/orders/show?id=' . $orderId));

        unset($_SESSION['cart'], $_SESSION['voucher']);
        flash('success', 'Đặt hàng thành công. Mã đơn #' . $orderId);
        $this->redirect('account/orders');
    }

    public function voucher(): void
    {
        require_auth();
        $items = $this->items();
        $subtotal = array_sum(array_column($items, 'line_total'));
        $code = trim((string) ($_POST['voucher_code'] ?? ''));
        $shippingMethod = $_POST['shipping_method'] ?? 'standard';
        $shippingFee = $shippingMethod === 'express' ? 60000 : 30000;

        $voucherModel = new Voucher();
        $voucher = $voucherModel->findActive($code);

        $userUsed = false;
        if ($voucher && current_user()) {
            $userUsed = $voucherModel->hasUserUsed((int) $voucher['id'], (int) current_user()['id']);
        }

        $discount = ($voucher && !$userUsed) ? $voucherModel->discount($voucher, $subtotal) : 0;
        $grandTotal = max(0, $subtotal + $shippingFee - $discount);

        $message = 'Voucher không hợp lệ hoặc chưa đạt điều kiện.';
        if ($userUsed) {
            $message = 'Bạn đã sử dụng voucher này rồi.';
        } elseif ($voucher && $discount > 0) {
            $message = 'Voucher đã được áp dụng.';
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => $voucher && $discount > 0 && !$userUsed,
            'code' => $code,
            'discount' => money($discount),
            'grand_total' => money($grandTotal),
            'message' => $message,
        ], JSON_UNESCAPED_UNICODE);
    }

    private function items(): array
    {
        $items = [];
        $productModel = new Product();
        foreach ($_SESSION['cart'] ?? [] as $id => $qty) {
            $product = $productModel->find((int) $id);
            if (!$product || $product['stock'] < 1) {
                continue;
            }
            $product['qty'] = min((int) $qty, (int) $product['stock']);
            $product['final_price'] = (float) ($product['sale_price'] ?: $product['price']);
            $product['line_total'] = $product['qty'] * $product['final_price'];
            $items[] = $product;
        }
        return $items;
    }

    private function generateOrderCode(): string
    {
        return 'TZ' . date('ymdHis') . strtoupper(bin2hex(random_bytes(3)));
    }
}
