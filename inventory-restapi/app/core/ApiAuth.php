<?php

declare(strict_types=1);

final class ApiAuth
{
    private ?array $user = null;
    private ?array $token = null;

    public function __construct(
        private readonly PDO $db
    ) {}

    public function authenticate(ApiRequest $request): array
    {
        $authorization = $request->header('authorization');

        if (!is_string($authorization) ||
            !preg_match('/^Bearer\s+([a-f0-9]{64})$/i', trim($authorization), $matches)
        ) {
            ApiResponse::error(
                'UNAUTHORIZED',
                'Bearer token is required',
                401
            );
        }

        $tokenModel = new ApiToken($this->db);
        $token = $tokenModel->findValidToken($matches[1]);

        if ($token === null) {
            ApiResponse::error(
                'INVALID_TOKEN',
                'Token is invalid, expired or revoked',
                401
            );
        }

        $userModel = new User($this->db);
        $user = $userModel->findById((int) $token['user_id']);

        if ($user === null) {
            ApiResponse::error(
                'UNAUTHORIZED',
                'Token owner no longer exists',
                401
            );
        }

        $tokenModel->markUsed((int) $token['id']);

        $this->user = $user;
        $this->token = $token;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function user(): ?array
    {
        return $this->user;
    }

    public function token(): ?array
    {
        return $this->token;
    }

    public function hasScope(string $scope): bool
    {
        if ($this->token === null) {
            return false;
        }

        $scopes = $this->token['scopes'] ?? [];

        return in_array('*', $scopes, true)
            || in_array($scope, $scopes, true);
    }

    public function requireScope(string $scope): void
    {
        if (!$this->hasScope($scope)) {
            ApiResponse::error(
                'FORBIDDEN',
                'Required scope is not granted',
                403,
                ['required_scope' => $scope]
            );
        }
    }

    public function requireRole(string $role): void
    {
        if ($this->user === null ||
            $this->user['role'] !== $role
        ) {
            ApiResponse::error(
                'FORBIDDEN',
                'Insufficient role permissions',
                403
            );
        }
    }
}
