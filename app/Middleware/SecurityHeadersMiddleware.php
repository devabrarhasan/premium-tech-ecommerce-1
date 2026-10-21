<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\SecurityHeaders;
use Closure;

class SecurityHeadersMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Closure $next): mixed
    {
        /** @var Response $response */
        $response = $next($request);

        if ($response instanceof Response) {
            foreach (SecurityHeaders::getHeaders() as $name => $value) {
                if ($response->getHeader($name) === null) {
                    $response->setHeader($name, $value);
                }
            }
        }

        return $response;
    }
}
