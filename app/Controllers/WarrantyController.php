<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Warranty;

final class WarrantyController extends Controller
{
    public function lookup(): void
    {
        $code = trim((string) ($_GET['code'] ?? ''));
        $isSubmitted = array_key_exists('code', $_GET);
        $errorMessage = $isSubmitted && $code === ''
            ? 'Vui lòng nhập mã bảo hành hoặc serial sản phẩm.'
            : '';
        $warranty = (!$errorMessage && $code !== '') ? (new Warranty())->lookup($code) : null;

        $this->view('warranty/lookup', [
            'title' => 'Tra cứu bảo hành',
            'code' => $code,
            'isSubmitted' => $isSubmitted,
            'errorMessage' => $errorMessage,
            'warranty' => $warranty,
            'warrantyResult' => $warranty ? $this->normalizeWarranty($warranty) : null,
        ]);
    }

    private function normalizeWarranty(array $warranty): array
    {
        $startsAt = $this->formatDate($warranty['starts_at'] ?? null);
        $endsAtRaw = (string) ($warranty['ends_at'] ?? '');
        $endsAt = $this->formatDate($endsAtRaw);
        $purchasedAt = $this->formatDate($warranty['purchased_at'] ?? $warranty['starts_at'] ?? null);
        $status = strtolower((string) ($warranty['status'] ?? 'active'));
        $endsAtTimestamp = $endsAtRaw !== '' ? strtotime($endsAtRaw . ' 23:59:59') : false;
        $isExpired = $endsAtTimestamp !== false && $endsAtTimestamp < time();
        $isActive = !$isExpired && in_array($status, ['active', 'valid', 'approved', 'enabled'], true);

        return [
            'product_name' => (string) ($warranty['product_name'] ?? 'Sản phẩm TechZone'),
            'warranty_code' => (string) ($warranty['warranty_code'] ?? ''),
            'serial_number' => (string) ($warranty['serial_number'] ?? ''),
            'sku' => (string) ($warranty['sku'] ?? ''),
            'order_code' => (string) ($warranty['order_code'] ?? ''),
            'customer_name' => (string) ($warranty['customer_name'] ?? ''),
            'purchased_at' => $purchasedAt,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status_label' => $isActive ? 'Còn bảo hành' : 'Hết bảo hành',
            'status_class' => $isActive ? 'is-active' : 'is-expired',
        ];
    }

    private function formatDate(mixed $value): string
    {
        $timestamp = is_string($value) && trim($value) !== '' ? strtotime($value) : false;
        return $timestamp ? date('d/m/Y', $timestamp) : 'Đang cập nhật';
    }
}
