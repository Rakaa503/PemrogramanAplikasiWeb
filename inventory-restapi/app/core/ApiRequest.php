<?php

declare(strict_types=1);

final class ApiRequest
{
    private array $headers;
    private array $query;
    private array $body;

    private function __construct(
        private readonly string $method,
        private readonly string $path,
        array $headers,
        array $query,
        array $body
    ) {
        $this->headers = $headers;
        $this->query = $query;
        $this->body = $body;
    }

    public static function capture(): self
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        $path = parse_url(
            $_SERVER['REQUEST_URI'] ?? '/',
            PHP_URL_PATH
        ) ?: '/';

        $headers = function_exists('getallheaders')
            ? getallheaders()
            : [];

        if (!is_array($headers)) {
            $headers = [];
        }

        if (!isset($headers['Content-Type']) && isset($_SERVER['CONTENT_TYPE'])) {
            $headers['Content-Type'] = $_SERVER['CONTENT_TYPE'];
        }

        $normalizedHeaders = [];

        foreach ($headers as $key => $value) {
            $normalizedHeaders[strtolower((string) $key)] = $value;
        }

        $rawBody = file_get_contents('php://input') ?: '';
        $body = [];

        $contentType = strtolower(
            trim(explode(';', $normalizedHeaders['content-type'] ?? '')[0])
        );

        if ($rawBody !== '' && $contentType === 'application/json') {
            $decoded = json_decode($rawBody, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new ApiException('Invalid JSON request body', 400);
            }

            if (!is_array($decoded)) {
                throw new ApiException('JSON body must be an object or array', 400);
            }

            $body = $decoded;
        }

        return new self(
            $method,
            $path,
            $normalizedHeaders,
            $_GET,
            $body
        );
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function query(): array
    {
        return $this->query;
    }

    public function queryParam(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function headers(): array
    {
        return $this->headers;
    }

    public function header(string $key, mixed $default = null): mixed
    {
        return $this->headers[strtolower($key)] ?? $default;
    }

    public function body(): array
    {
        return $this->body;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $default;
    }
}
