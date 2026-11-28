<?php

declare(strict_types=1);

$envFile = dirname(__DIR__, 2) . '/.env';

if (!is_file($envFile)) {
    throw new RuntimeException('.env file not found');
}

$env = parse_ini_file($envFile, false, INI_SCANNER_RAW);

if (!is_array($env)) {
    throw new RuntimeException('Failed to parse .env');
}

foreach ($env as $key => $value) {
    $_ENV[$key] = $value;
}

return [
    'app' => [
        'name' => $_ENV['APP_NAME'] ?? 'Inventory REST API',
        'env' => $_ENV['APP_ENV'] ?? 'local',
        'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'timezone' => $_ENV['APP_TIMEZONE'] ?? 'Asia/Jakarta',
        'base_url' => $_ENV['BASE_URL'] ?? 'http://localhost:8001',
    ],
    'database' => [
        'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
        'port' => (int) ($_ENV['DB_PORT'] ?? 3306),
        'name' => $_ENV['DB_NAME'] ?? 'inventaris',
        'user' => $_ENV['DB_USER'] ?? 'root',
        'pass' => $_ENV['DB_PASS'] ?? '',
    ],
    'api' => [
        'allowed_origins' => $_ENV['API_ALLOWED_ORIGINS'] ?? '*',
        'rate_limit' => (int) ($_ENV['API_RATE_LIMIT'] ?? 60),
        'rate_window' => (int) ($_ENV['API_RATE_WINDOW'] ?? 60),
        'default_limit' => (int) ($_ENV['API_DEFAULT_LIMIT'] ?? 10),
        'max_limit' => (int) ($_ENV['API_MAX_LIMIT'] ?? 100),
        'max_body_mb' => (int) ($_ENV['API_MAX_BODY_MB'] ?? 1),
        'idempotency_ttl' => (int) ($_ENV['API_IDEMPOTENCY_TTL'] ?? 86400),
        'log_requests' => filter_var($_ENV['API_LOG_REQUESTS'] ?? true, FILTER_VALIDATE_BOOLEAN),
    ],
];
