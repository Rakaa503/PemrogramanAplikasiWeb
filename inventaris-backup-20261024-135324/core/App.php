<?php

declare(strict_types=1);

class App
{
    protected string $controller = 'HomeController';
    protected string $method = 'index';
    protected array $params = [];

    public function __construct()
    {
        $url = $this->parseURL();

        if (isset($url[0]) && $url[0] !== '') {
            $candidate = ucfirst($url[0]) . 'Controller';
            $controllerPath = ROOT_PATH
                . '/app/controllers/'
                . $candidate
                . '.php';

            if (!is_file($controllerPath)) {
                $this->notFound();
                return;
            }

            require_once $controllerPath;
            $this->controller = $candidate;
            unset($url[0]);
        }

        if (!class_exists($this->controller)) {
            $this->notFound();
            return;
        }

        $controllerClass = $this->controller;
        $controller = new $controllerClass();

        if (isset($url[1]) && $url[1] !== '') {
            $requestedMethod = $url[1];

            if (
                !method_exists($controller, $requestedMethod) ||
                !is_callable([$controller, $requestedMethod]) ||
                str_starts_with($requestedMethod, '_')
            ) {
                $this->notFound();
                return;
            }

            $this->method = $requestedMethod;
            unset($url[1]);
        }

        $this->controller = $controller;
        $this->params = array_values($url ?? []);

        call_user_func_array(
            [$this->controller, $this->method],
            $this->params
        );
    }

    public function parseURL(): array
    {
        $path = parse_url(
            $_SERVER['REQUEST_URI'] ?? '/',
            PHP_URL_PATH
        );

        if (!is_string($path)) {
            return [];
        }

        $path = trim($path, '/');

        if ($path === '') {
            return [];
        }

        return array_values(
            array_filter(
                explode('/', $path),
                static fn(string $segment): bool => $segment !== ''
            )
        );
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo '<h1>404 - Halaman tidak ditemukan</h1>';
    }
}
