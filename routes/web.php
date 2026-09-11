<?php

declare(strict_types=1);

/**
 * Web Routes Definition
 * 
 * @var \App\Core\Router $router
 */

use App\Controllers\AuthController;
use App\Controllers\TestController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\ExampleMiddleware;
use App\Middleware\RateLimitMiddleware;

// Storefront Home
$router->get('/', [TestController::class, 'home']);

// Core MVC Pipeline Verification Route
$router->get('/test-mvc', [TestController::class, 'testMvc'], [
    ExampleMiddleware::class,
]);

// ----------------------------------------------------
// Customer Authentication Routes (PRD Section 112 & 150)
// ----------------------------------------------------
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

$router->any('/logout', [AuthController::class, 'logout']);

$router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
$router->post('/forgot-password', [AuthController::class, 'forgotPassword'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

$router->get('/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [AuthController::class, 'resetPassword'], [
    RateLimitMiddleware::class,
    CsrfMiddleware::class,
]);

// Protected Customer Account Routes
$router->get('/account', [AuthController::class, 'account'], [
    AuthMiddleware::class,
]);
