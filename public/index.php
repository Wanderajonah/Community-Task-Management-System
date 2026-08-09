<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

if (PHP_SAPI === 'cli-server') {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = realpath(__DIR__ . $uri);
    if ($file !== false && is_file($file)) {
        return false;
    }
}

require APP_PATH . '/helpers/functions.php';

if (is_file(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
}

spl_autoload_register(function (string $class): void {
    foreach ([APP_PATH . '/core', APP_PATH . '/controllers', APP_PATH . '/models', APP_PATH . '/middleware'] as $dir) {
        $file = $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

set_exception_handler(function (Throwable $e): void {
    Logger::error($e->getMessage(), ['trace' => $e->getTraceAsString()]);
    http_response_code(500);
    $controller = new Controller();
    $controller->view('errors/500', ['title' => 'Server error']);
});

Session::start();
$router = require APP_PATH . '/routes/web.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
