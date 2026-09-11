<?php

declare(strict_types=1);

/**
 * Web Routes Definition
 * 
 * @var \App\Core\Router $router
 */

use App\Controllers\TestController;
use App\Middleware\ExampleMiddleware;

// Storefront Home
$router->get('/', [TestController::class, 'home']);

// Core MVC Pipeline Verification Route
$router->get('/test-mvc', [TestController::class, 'testMvc'], [
    ExampleMiddleware::class,
]);
