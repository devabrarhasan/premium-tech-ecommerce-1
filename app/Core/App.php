<?php

declare(strict_types=1);

namespace App\Core;

class App
{
    private Router $router;

    public function __construct()
    {
        $this->router = Router::getInstance();
    }

    /**
     * Bootstrap and run the application lifecycle.
     */
    public function run(): void
    {
        // Register centralized error handling
        ErrorHandler::register();

        // Load route definitions
        $this->loadRoutes();

        // Capture incoming request
        $request = Request::capture();

        // Dispatch request through router and middleware pipeline
        $response = $this->router->dispatch($request);

        // Send response to client
        $response->send();
    }

    private function loadRoutes(): void
    {
        $webRoutes = ROOT_PATH . '/routes/web.php';
        if (file_exists($webRoutes)) {
            $router = $this->router;
            require $webRoutes;
        }

        $apiRoutes = ROOT_PATH . '/routes/api.php';
        if (file_exists($apiRoutes)) {
            $router = $this->router;
            require $apiRoutes;
        }
    }
}
