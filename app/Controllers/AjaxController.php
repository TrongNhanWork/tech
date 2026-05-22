<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;

final class AjaxController
{
    public function search(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $q = trim((string) ($_GET['q'] ?? ''));

        if (mb_strlen($q) < 2) {
            echo json_encode([]);
            return;
        }

        $items = (new Product())->filter(['q' => $q, 'sort' => 'newest'], 6, 0);
        echo json_encode(array_map(static fn (array $item): array => [
            'name' => $item['name'],
            'price' => money($item['sale_price'] ?: $item['price']),
            'url' => url('product?slug=' . $item['slug']),
            'image' => upload_url($item['thumbnail'] ?: 'products/default.svg'),
        ], $items), JSON_UNESCAPED_UNICODE);
    }
}
