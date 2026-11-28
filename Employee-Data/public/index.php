<?php

session_start();

require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/EmployeeController.php';

$router = new Router();

$router->get('/', function () {
    header('Location: /employees');
    exit;
});

$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/employees', [EmployeeController::class, 'index']);
$router->get('/employees/create', [EmployeeController::class, 'create']);
$router->post('/employees/store', [EmployeeController::class, 'store']);
$router->get('/employees/edit', [EmployeeController::class, 'edit']);
$router->post('/employees/update', [EmployeeController::class, 'update']);
$router->post('/employees/delete', [EmployeeController::class, 'destroy']);

$router->dispatch();
