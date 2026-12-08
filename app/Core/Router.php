<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, array $handler): void
    {
        $this->routes[$method][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $method, string $uri): Response
    {
        $path = $this->normalize((string) parse_url($uri, PHP_URL_PATH));
        $base = \base_url();

        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base)) ?: '/';
            $path = $this->normalize($path);
        }

        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            return Response::notFound();
        }

        [$controllerClass, $action] = $handler;
        $controller = new $controllerClass();

        return $controller->$action();
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '//' ? '/' : $path;
    }
}
