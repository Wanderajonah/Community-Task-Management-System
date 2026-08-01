<?php
declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, array $middleware = []): self
    {
        return $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): self
    {
        return $this->add('POST', $path, $handler, $middleware);
    }

    private function add(string $method, string $path, array $handler, array $middleware): self
    {
        $this->routes[$method][$this->normalize($path)] = compact('handler', 'middleware');
        return $this;
    }

    public function dispatch(string $method, string $path): void
    {
        $method = $_POST['_method'] ?? $method;
        if (strtoupper($method) === 'HEAD') {
            $method = 'GET';
        }
        $path = $this->normalize($path);
        $route = $this->routes[strtoupper($method)][$path] ?? null;
        if (!$route) {
            http_response_code(404);
            (new Controller())->view('errors/404', ['title' => 'Page not found']);
            return;
        }
        if (!in_array(strtoupper($method), ['GET'], true)) {
            Csrf::verify();
        }
        foreach ($route['middleware'] as $middleware) {
            $middleware::handle();
        }
        [$class, $action] = $route['handler'];
        (new $class())->$action();
    }

    private function normalize(string $path): string
    {
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        if ($scriptDir && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir));
        }
        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }
}
