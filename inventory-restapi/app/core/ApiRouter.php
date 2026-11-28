<?php

declare(strict_types=1);

final class ApiRouter
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function add(
        string $method,
        string $path,
        callable $handler
    ): void {
        $method = strtoupper($method);
        $path = $this->normalizePath($path);

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
        ];
    }

    public function dispatch(
        string $method,
        string $path
    ): void {
        $method = strtoupper($method);
        $path = $this->normalizePath($path);

        $pathMatched = false;

        foreach ($this->routes as $route) {
            $pattern = $this->buildPattern($route['path']);

            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }

            $pathMatched = true;

            if ($route['method'] !== $method) {
                continue;
            }

            $params = [];

            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }

            ($route['handler'])($params);
            return;
        }

        if ($pathMatched) {
            ApiResponse::error(
                'METHOD_NOT_ALLOWED',
                'HTTP method not allowed',
                405
            );
        }

        ApiResponse::error(
            'NOT_FOUND',
            'Endpoint not found',
            404
        );
    }

    private function buildPattern(string $route): string
    {
        $pattern = preg_replace_callback(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
            static function (array $matches): string {
                return '(?P<' . $matches[1] . '>[^/]+)';
            },
            preg_quote($route, '#')
        );

        $pattern = preg_replace(
            '/\\\\\{([a-zA-Z_][a-zA-Z0-9_]*)\\\\\}/',
            '(?P<$1>[^/]+)',
            $pattern
        );

        return '#^' . $pattern . '$#';
    }

    private function normalizePath(string $path): string
    {
        return rtrim($path, '/') ?: '/';
    }
}