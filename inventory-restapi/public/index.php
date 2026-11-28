<?php

declare(strict_types=1);

$root = dirname(__DIR__);

$config = require $root . '/app/config/config.php';

date_default_timezone_set($config['app']['timezone']);

require_once $root . '/app/core/ApiResponse.php';
require_once $root . '/app/core/ApiException.php';
require_once $root . '/app/core/ApiRequest.php';
require_once $root . '/app/core/ApiValidator.php';
require_once $root . '/app/core/Database.php';
require_once $root . '/app/models/ApiToken.php';
require_once $root . '/app/models/User.php';
require_once $root . '/app/core/ApiAuth.php';
require_once $root . '/app/core/Middleware.php';
require_once $root . '/app/core/ApiRouter.php';
require_once $root . '/app/api/kernel.php';

try {
    (new ApiKernel())->handle();
} catch (ApiException $e) {
    ApiResponse::error(
        'REQUEST_ERROR',
        $e->getMessage(),
        $e->getStatusCode()
    );
} catch (Throwable $e) {
    ApiResponse::error(
        'INTERNAL_ERROR',
        $config['app']['debug']
            ? $e->getMessage()
            : 'Internal server error',
        500
    );
}
