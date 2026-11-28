<?php

declare(strict_types=1);

final class ApiResponse
{
    public static function json(
        array $data,
        int $status = 200
    ): never {
        http_response_code($status);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR
        );

        exit;
    }

    public static function error(
        string $code,
        string $message,
        int $status,
        array $details = []
    ): never {
        $error = [
            'code' => $code,
            'message' => $message,
        ];

        if (!empty($details)) {
            $error['details'] = $details;
        }

        self::json([
            'success' => false,
            'error' => $error,
        ], $status);
    }
}
