<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Ho_Chi_Minh');

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
    $file = __DIR__ . '/app/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/app/Helpers/helpers.php';
verify_csrf();

$router = require __DIR__ . '/routes/web.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_GET['url'] ?? '/');
