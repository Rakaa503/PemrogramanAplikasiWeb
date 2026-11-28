<?php

declare(strict_types=1);

final class Middleware
{
    public static function authenticate(ApiRequest $request): ApiAuth
    {
        $auth = new ApiAuth(Database::connect());
        $auth->authenticate($request);

        return $auth;
    }

    public static function requireScope(
        ApiAuth $auth,
        string $scope
    ): void {
        $auth->requireScope($scope);
    }

    public static function requireRole(
        ApiAuth $auth,
        string $role
    ): void {
        $auth->requireRole($role);
    }
}
