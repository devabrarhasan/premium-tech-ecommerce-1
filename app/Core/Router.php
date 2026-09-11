<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\Middleware\Pipeline;
use Closure;
use RuntimeException;

class Router
{
    private static ?self $instance = null;

    /**
     * Registered routes grouped by HTTP method.
     *
     * @var array<string, array<int, array>>
     */
    private array $routes = [];

    /**
     * Active group attributes stack.
     */
    private array $groupStack = [];

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function reset(): void
    {
        self::$instance = null;
    }

    public function get(string $path, array|Closure|string $action, array $middleware = []): self
    {
        return $this->addRoute('GET', $path, $action, $middleware);
    }

    public function post(string $path, array|Closure|string $action, array $middleware = []): self
    {
        return $this->addRoute('POST', $path, $action, $middleware);
    }

    public function put(string $path, array|Closure|string $action, array $middleware = []): self
    {
        return $this->addRoute('PUT', $path, $action, $middleware);
    }

    public function delete(string $path, array|Closure|string $action, array $middleware = []): self
    {
        return $this->addRoute('DELETE', $path, $action, $middleware);
    }

    public function any(string $path, array|Closure|string $action, array $middleware = []): self
    {
        foreach (['GET', 'POST', 'PUT', 'DELETE', 'PATCH'] as $method) {
            $this->addRoute($method, $path, $action, $middleware);
        }
        return $this;
    }

    /**
     * Group routes with common prefix and middleware.
     */
    public function group(array $attributes, Closure $callback): void
    {
        $this->groupStack[] = $attributes;
        $callback($this);
        array_pop($this->groupStack);
    }

    private function addRoute(string $method, string $path, array|Closure|string $action, array $middleware = []): self
    {
        $prefix = '';
        $groupMiddleware = [];

        foreach ($this->groupStack as $group) {
            if (isset($group['prefix'])) {
                $prefix .= '/' . trim($group['prefix'], '/');
            }
            if (isset($group['middleware'])) {
                $groupMiddleware = array_merge(
                    $groupMiddleware,
                    is_array($group['middleware']) ? $group['middleware'] : [$group['middleware']]
                );
            }
        }

        $fullPath = '/' . trim($prefix . '/' . trim($path, '/'), '/');
        if ($fullPath === '') {
            $fullPath = '/';
        }

        $allMiddleware = array_merge($groupMiddleware, $middleware);

        // Convert {param} into regex pattern
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $fullPath);
        $regex = '#^' . $pattern . '$#';

        $this->routes[$method][] = [
            'path' => $fullPath,
            'regex' => $regex,
            'action' => $action,
            'middleware' => $allMiddleware,
        ];

        return $this;
    }

    /**
     * Dispatch the current request and return a Response.
     */
    public function dispatch(Request $request): Response
    {
        $method = $request->method();
        $uri = $request->uri();

        $routesForMethod = $this->routes[$method] ?? [];
        $matchedRoute = null;
        $params = [];

        foreach ($routesForMethod as $route) {
            if (preg_match($route['regex'], $uri, $matches)) {
                $matchedRoute = $route;
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }
                break;
            }
        }

        if (!$matchedRoute) {
            // Check for Method Not Allowed (405)
            $allowedMethods = [];
            foreach ($this->routes as $m => $routes) {
                if ($m !== $method) {
                    foreach ($routes as $r) {
                        if (preg_match($r['regex'], $uri)) {
                            $allowedMethods[] = $m;
                            break;
                        }
                    }
                }
            }

            if (!empty($allowedMethods)) {
                return Response::json([
                    'status' => 'error',
                    'message' => 'Method Not Allowed',
                    'allowed_methods' => array_unique($allowedMethods),
                ], 405);
            }

            return $this->handleNotFound($request);
        }

        // Run through middleware pipeline
        $pipeline = new Pipeline();
        return $pipeline
            ->through($matchedRoute['middleware'])
            ->then($request, function (Request $req) use ($matchedRoute, $params) {
                return $this->executeAction($matchedRoute['action'], $req, $params);
            });
    }

    private function executeAction(array|Closure|string $action, Request $request, array $params): Response
    {
        $result = null;

        if ($action instanceof Closure) {
            $result = $action($request, ...array_values($params));
        } elseif (is_array($action)) {
            [$controllerClass, $method] = $action;
            if (!class_exists($controllerClass)) {
                throw new RuntimeException("Controller class not found: [{$controllerClass}]");
            }
            $controller = new $controllerClass();
            if (!method_exists($controller, $method)) {
                throw new RuntimeException("Method [{$method}] does not exist on controller [{$controllerClass}]");
            }
            $result = $controller->{$method}($request, ...array_values($params));
        } elseif (is_string($action) && str_contains($action, '@')) {
            [$controllerClass, $method] = explode('@', $action);
            if (!str_starts_with($controllerClass, 'App\\')) {
                $controllerClass = 'App\\Controllers\\' . $controllerClass;
            }
            if (!class_exists($controllerClass)) {
                throw new RuntimeException("Controller class not found: [{$controllerClass}]");
            }
            $controller = new $controllerClass();
            $result = $controller->{$method}($request, ...array_values($params));
        } else {
            throw new RuntimeException("Invalid route action specified");
        }

        if ($result instanceof Response) {
            return $result;
        }

        if (is_array($result) || is_object($result)) {
            return Response::json($result);
        }

        return Response::html((string) $result);
    }

    private function handleNotFound(Request $request): Response
    {
        if ($request->isAjax() || $request->isJson()) {
            return Response::json([
                'status' => 'error',
                'code' => 404,
                'message' => 'Route not found: ' . $request->uri(),
            ], 404);
        }

        // Render friendly 404 view if available, or clean fallback
        try {
            $html = View::render('layouts/404', ['uri' => $request->uri()]);
            return Response::html($html, 404);
        } catch (\Throwable $e) {
            return Response::html("<h1>404 Not Found</h1><p>The requested route [{$request->uri()}] does not exist.</p>", 404);
        }
    }
}
