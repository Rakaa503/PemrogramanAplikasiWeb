<?php

declare(strict_types=1);

final class ApiKernel
{
    public function handle(): void
    {
        $router = new ApiRouter();

        require __DIR__ . '/routes.php';

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        $uri = parse_url(
            $_SERVER['REQUEST_URI'] ?? '/',
            PHP_URL_PATH
        ) ?: '/';

        $router->dispatch($method, $uri);
    }
}
