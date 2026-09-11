<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use Closure;

class ExampleMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Closure $next): mixed
    {
        // Pipeline passes request to next handler
        $response = $next($request);

        if ($response instanceof Response) {
            $response->setHeader('X-MVC-Middleware-Executed', 'true');
        }

        return $response;
    }
}
