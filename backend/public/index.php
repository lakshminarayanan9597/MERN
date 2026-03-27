<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Core\Router;

$router = new Router();

$router->post('/api/register', [App\Controllers\AuthController::class, 'register']);
$router->post('/api/login', [App\Controllers\AuthController::class, 'login']);
$router->post('/api/teachers', [App\Controllers\TeacherController::class, 'create']);
$router->get('/api/teachers', [App\Controllers\TeacherController::class, 'index']);
$router->get('/api/profile', [App\Controllers\TeacherController::class, 'profile']);

$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
