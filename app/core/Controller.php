<?php
declare(strict_types=1);

class Controller
{
    public function view(string $view, array $data = [], string $layout = 'app'): void
    {
        extract($data);
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View not found: {$view}");
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/' . $layout . '.php';
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
    }
}
