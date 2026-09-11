<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\RateLimiter;
use Closure;

class RateLimitMiddleware implements MiddlewareInterface
{
    private int $maxAttempts;
    private int $decayMinutes;

    public function __construct(int $maxAttempts = 60, int $decayMinutes = 1)
    {
        $this->maxAttempts = $maxAttempts;
        $this->decayMinutes = $decayMinutes;
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $ip = $request->ip();
        $uri = $request->uri();
        $key = 'rate_limit:' . md5($ip . '|' . $uri);

        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            $retryAfter = RateLimiter::availableIn($key);

            if ($request->isAjax() || $request->isJson()) {
                return Response::json([
                    'status' => 'error',
                    'code' => 429,
                    'message' => 'Too many requests. Please slow down.',
                    'retry_after' => $retryAfter,
                ], 429, [
                    'Retry-After' => (string) $retryAfter,
                ]);
            }

            return Response::html(
                "<h1>429 Too Many Requests</h1><p>You have performed too many requests. Please wait {$retryAfter} seconds before trying again.</p>",
                429,
                ['Retry-After' => (string) $retryAfter]
            );
        }

        RateLimiter::hit($key, $this->decayMinutes * 60);

        /** @var Response $response */
        $response = $next($request);

        if ($response instanceof Response) {
            $remaining = RateLimiter::remaining($key, $this->maxAttempts);
            $response->setHeader('X-RateLimit-Limit', (string) $this->maxAttempts);
            $response->setHeader('X-RateLimit-Remaining', (string) $remaining);
        }

        return $response;
    }
}
