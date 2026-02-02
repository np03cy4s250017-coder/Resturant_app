<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, $handler): void
    {
        $this->routes['GET'][$this->clean($path)] = $handler;
    }

    public function post(string $path, $handler): void
    {
        $this->routes['POST'][$this->clean($path)] = $handler;
    }

    private function clean(string $path): string
    {
        $path = trim($path);
        $path = trim($path, '/');
        return $path;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $path = $_GET['url'] ?? '';
        $path = $this->clean((string)$path);

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo "404 - Page not found";
            return;
        }

        if (is_array($handler) && count($handler) === 2) {
            $class = $handler[0];
            $methodName = $handler[1];
            $controller = new $class();
            $controller->$methodName();
            return;
        }

        if (is_callable($handler)) {
            $handler();
            return;
        }

        http_response_code(500);
        echo "Invalid route handler.";
    }
}
