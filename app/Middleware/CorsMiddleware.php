<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use Closure;

class CorsMiddleware implements MiddlewareInterface
{
    private array $allowedOrigins;
    private array $allowedMethods;
    private array $allowedHeaders;
    private bool $allowCredentials;
    private int $maxAge;

    public function __construct(
        array $allowedOrigins = [],
        array $allowedMethods = ['GET', 'POST', 'PUT', 'DELETE', 'PATCH', 'OPTIONS'],
        array $allowedHeaders = ['Content-Type', 'Authorization', 'X-Requested-With', 'X-CSRF-TOKEN', 'Accept', 'Origin'],
        bool $allowCredentials = true,
        int $maxAge = 86400
    ) {
        $appUrl = (string) config('app.url', 'https://ubuyee.abrarhasan.dev');
        $parsedAppUrl = parse_url($appUrl, PHP_URL_HOST);

        $defaultOrigins = array_filter([
            $appUrl,
            $parsedAppUrl ? 'https://' . $parsedAppUrl : null,
            $parsedAppUrl ? 'http://' . $parsedAppUrl : null,
            'http://localhost',
            'http://127.0.0.1',
        ]);

        $this->allowedOrigins = !empty($allowedOrigins) ? $allowedOrigins : array_values(array_unique($defaultOrigins));
        $this->allowedMethods = $allowedMethods;
        $this->allowedHeaders = $allowedHeaders;
        $this->allowCredentials = $allowCredentials;
        $this->maxAge = $maxAge;
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $origin = $request->header('Origin');
        $isOptions = $request->method() === 'OPTIONS';

        // Check if origin is allowed
        $allowedOrigin = null;
        if ($origin) {
            foreach ($this->allowedOrigins as $allowed) {
                if ($allowed === '*' || $allowed === $origin || rtrim($allowed, '/') === rtrim($origin, '/')) {
                    $allowedOrigin = $origin;
                    break;
                }
            }
        }

        // Handle Preflight OPTIONS
        if ($isOptions) {
            $response = new Response('', 204);
            $this->applyCorsHeaders($response, $allowedOrigin);
            return $response;
        }

        /** @var Response $response */
        $response = $next($request);

        if ($response instanceof Response) {
            $this->applyCorsHeaders($response, $allowedOrigin);
        }

        return $response;
    }

    private function applyCorsHeaders(Response $response, ?string $origin): void
    {
        if ($origin !== null) {
            $response->setHeader('Access-Control-Allow-Origin', $origin);
            $response->setHeader('Vary', 'Origin');

            if ($this->allowCredentials) {
                $response->setHeader('Access-Control-Allow-Credentials', 'true');
            }
        }

        $response->setHeader('Access-Control-Allow-Methods', implode(', ', $this->allowedMethods));
        $response->setHeader('Access-Control-Allow-Headers', implode(', ', $this->allowedHeaders));
        $response->setHeader('Access-Control-Max-Age', (string) $this->maxAge);
    }
}
