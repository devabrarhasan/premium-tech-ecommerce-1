<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use App\Core\Security\Csrf;
use Closure;

class CsrfMiddleware implements MiddlewareInterface
{
    /**
     * URIs that are exempted from CSRF verification (e.g. webhooks with signature verification).
     *
     * @var array<string>
     */
    private array $except = [
        '/webhook/zinipay',
        '/api/*',
    ];

    public function handle(Request $request, Closure $next): mixed
    {
        // Safe read-only HTTP methods do not require CSRF token
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next($request);
        }

        // Check if URI is exempted
        if ($this->isExempt($request)) {
            return $next($request);
        }

        if (!Csrf::validate($request)) {
            if ($request->isAjax() || $request->isJson()) {
                return Response::json([
                    'status' => 'error',
                    'code' => 419,
                    'message' => 'CSRF token mismatch or expired. Please refresh the page.',
                ], 419);
            }

            return Response::html(
                "<h1>419 - Page Expired</h1><p>Your session or security token has expired. Please go back and refresh the page.</p>",
                419
            );
        }

        return $next($request);
    }

    private function isExempt(Request $request): bool
    {
        $uri = $request->uri();

        foreach ($this->except as $pattern) {
            if ($pattern === $uri) {
                return true;
            }

            if (str_ends_with($pattern, '*')) {
                $prefix = rtrim($pattern, '*');
                if (str_starts_with($uri, $prefix)) {
                    return true;
                }
            }
        }

        return false;
    }
}
