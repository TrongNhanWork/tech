<?php
declare(strict_types=1);

use App\Models\Product;
use App\Models\User;

function app_config(?string $key = null): mixed
{
    static $config = null;
    $config ??= require dirname(__DIR__, 2) . '/config/database.php';
    return $key ? ($config[$key] ?? null) : $config;
}

function url(string $path = ''): string
{
    $base = rtrim((string) app_config('base_url'), '/');
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base . '/';
    }
    [$route, $query] = array_pad(explode('?', $path, 2), 2, '');
    return $base . '/index.php?url=' . $route . ($query !== '' ? '&' . $query : '');
}

function asset(string $path): string
{
    return rtrim((string) app_config('base_url'), '/') . '/public/assets/' . ltrim($path, '/');
}

function upload_url(string $path): string
{
    return rtrim((string) app_config('base_url'), '/') . '/public/uploads/' . ltrim($path, '/');
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(mixed $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . 'đ';
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('CSRF token không hợp lệ.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}

function current_user(bool $reset = false): ?array
{
    if (empty($_SESSION['user_id']) && !empty($_COOKIE['remember_token'])) {
        $remembered = (new User())->findByRememberToken((string) $_COOKIE['remember_token']);
        if ($remembered) {
            $_SESSION['user_id'] = (int) $remembered['id'];
        }
    }

    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user = null;
    if ($reset) {
        $user = null;
    }
    if ($user === null) {
        $user = (new User())->find((int) $_SESSION['user_id']);
    }
    return $user;
}

function is_admin(): bool
{
    $user = current_user();
    return $user && !in_array($user['role_slug'], ['customer'], true);
}

function has_permission(string $permission): bool
{
    $user = current_user();
    if (!$user) {
        return false;
    }
    if ($user['role_slug'] === 'super-admin') {
        return true;
    }

    static $permissionsByUser = [];
    $userId = (int) $user['id'];
    if (!isset($permissionsByUser[$userId])) {
        $permissionsByUser[$userId] = (new User())->permissions($userId);
    }

    return in_array($permission, $permissionsByUser[$userId], true);
}

function require_auth(): void
{
    if (!current_user()) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        header('Location: ' . url('login'));
        exit;
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        flash('error', 'Bạn không có quyền truy cập khu vực quản trị.');
        header('Location: ' . url('login'));
        exit;
    }
}

function require_permission(string $permission): void
{
    require_auth();
    if (!has_permission($permission)) {
        http_response_code(403);
        flash('error', 'Bạn không có quyền thực hiện chức năng này.');
        header('Location: ' . url('admin'));
        exit;
    }
}

function client_ip(): string
{
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}

function cart_count(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}

function cart_total(): float
{
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) {
        return 0;
    }

    $total = 0.0;
    $products = new Product();
    foreach ($cart as $id => $qty) {
        $product = $products->find((int) $id);
        if (!$product) {
            continue;
        }
        $total += (float) ($product['sale_price'] ?: $product['price']) * (int) $qty;
    }

    return $total;
}

function excerpt(string $text, int $length = 120): string
{
    return mb_strimwidth(strip_tags($text), 0, $length, '...');
}
