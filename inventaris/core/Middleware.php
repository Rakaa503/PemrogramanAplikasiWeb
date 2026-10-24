<?php

declare(strict_types=1);

final class Middleware
{
    public static function enforceAuthentication(): void
    {
        $url = $_GET['url'] ?? parse_url(
            $_SERVER['REQUEST_URI'] ?? '/',
            PHP_URL_PATH
        );

        $path = trim((string) $url, '/');
        $segments = explode('/', $path);

        $controller = strtolower($segments[0] ?? '');
        $method = strtolower($segments[1] ?? 'index');

        if ($controller === 'auth' && $method === 'login') {
            return;
        }

        if (
            !isset($_SESSION['user']['id'])
            || !is_int($_SESSION['user']['id'])
            || $_SESSION['user']['id'] <= 0
        ) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }
}
