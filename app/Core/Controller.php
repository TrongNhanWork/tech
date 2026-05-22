<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/Views/' . $view . '.php';

        if (!is_file($viewPath)) {
            http_response_code(500);
            exit('View not found: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8'));
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        $layoutPath = dirname(__DIR__) . '/Views/layouts/' . $layout . '.php';
        if (!is_file($layoutPath)) {
            http_response_code(500);
            exit('Layout not found: ' . htmlspecialchars($layout, ENT_QUOTES, 'UTF-8'));
        }

        require $layoutPath;
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }
}
