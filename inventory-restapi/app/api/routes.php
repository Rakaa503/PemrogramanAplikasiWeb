<?php

declare(strict_types=1);

$router->get('/', static function (): never {
    ApiResponse::json([
        'success' => true,
        'message' => 'Inventory REST API',
        'version' => '1.0.0',
    ]);
});

$router->get('/api/v1', static function (): never {
    ApiResponse::json([
        'success' => true,
        'message' => 'Inventory API v1',
        'version' => '1.0.0',
    ]);
});

$router->get('/api/v1/health', static function (): never {
    ApiResponse::json([
        'success' => true,
        'data' => [
            'status' => 'healthy',
            'timestamp' => date(DATE_ATOM),
        ],
    ]);
});

$router->add('POST', '/api/v1/request-test', static function (): never {
    $request = ApiRequest::capture();

    ApiResponse::json([
        'success' => true,
        'data' => [
            'method' => $request->method(),
            'path' => $request->path(),
            'query' => $request->query(),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'content_type' => $request->header('content-type'),
        ],
    ]);
});

/*
|--------------------------------------------------------------------------
| Validation Test
|--------------------------------------------------------------------------
*/

$router->add('POST', '/api/v1/validation-test', static function (): never {
    $request = ApiRequest::capture();

    $validator = (new ApiValidator($request->body()))->validate([
        'name' => 'required|string|min:3|max:50',
        'email' => 'required|email',
        'age' => 'nullable|integer|min:17',
        'role' => 'required|in:admin,staff',
    ]);

    if ($validator->fails()) {
        ApiResponse::error(
            'VALIDATION_ERROR',
            'Validation failed',
            422,
            $validator->errors()
        );
    }

    ApiResponse::json([
        'success' => true,
        'data' => $validator->validated(),
    ]);
});

/*
|--------------------------------------------------------------------------
| Authentication Test - Read Scope
|--------------------------------------------------------------------------
*/

$router->add('GET', '/api/v1/auth-test', static function (): never {
    $request = ApiRequest::capture();

    $auth = Middleware::authenticate($request);
    $auth->requireScope('inventory:read');

    ApiResponse::json([
        'success' => true,
        'message' => 'Authentication successful',
        'data' => [
            'user' => $auth->user(),
            'authenticated' => true,
            'scope_check' => 'inventory:read',
        ],
    ]);
});

/*
|--------------------------------------------------------------------------
| Authentication Test - Write Scope
|--------------------------------------------------------------------------
*/

$router->add('GET', '/api/v1/auth-write-test', static function (): never {
    $request = ApiRequest::capture();

    $auth = Middleware::authenticate($request);
    $auth->requireScope('inventory:write');

    ApiResponse::json([
        'success' => true,
        'message' => 'Write scope authorization successful',
        'data' => [
            'user' => $auth->user(),
            'authenticated' => true,
            'scope_check' => 'inventory:write',
        ],
    ]);
});