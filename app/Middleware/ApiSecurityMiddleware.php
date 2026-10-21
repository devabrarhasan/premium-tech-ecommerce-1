<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Security\ApiSecurity;

class ApiSecurityMiddleware implements MiddlewareInterface
{
    private int $maxAttempts;
    private int $decaySeconds;

    public function __construct(int $maxAttempts = 60, int $decaySeconds = 60)
    {
        $this->maxAttempts = $maxAttempts;
        $this->decaySeconds = $decaySeconds;
    }

    public function handle(Request $request, callable $next): Response
    {
        $method = $request->getMethod();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        // 1. Request Size Limiting (413 Payload Too Large)
        $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        if ($contentLength > ApiSecurity::MAX_JSON_PAYLOAD_BYTES) {
            return Response::json([
                'status' => 'error',
                'message' => 'Payload Too Large. Maximum allowed size is 2MB.',
            ], 413);
        }

        // 2. Request Validation (Content-Type header for mutating methods)
        $contentType = $request->header('Content-Type');
        $headerCheck = ApiSecurity::validateRequestHeaders($method, $contentType);
        if (!$headerCheck['valid'] && !empty($request->body())) {
            return Response::json([
                'status' => 'error',
                'message' => $headerCheck['error'],
            ], 415);
        }

        // 3. API Rate Limiting (429 Too Many Requests)
        $rateLimit = ApiSecurity::enforceRateLimit($ip, $this->maxAttempts, $this->decaySeconds);
        if (!$rateLimit['allowed']) {
            $response = Response::json([
                'status' => 'error',
                'message' => 'Too Many Requests. Please slow down.',
                'retry_after' => $rateLimit['retry_after'],
            ], 429);

            foreach ($rateLimit['headers'] as $hName => $hVal) {
                $response->setHeader($hName, $hVal);
            }

            return $response;
        }

        // 4. Abuse Protection
        $abuse = ApiSecurity::checkAbuse($ip);
        if ($abuse['is_abusive']) {
            return Response::json([
                'status' => 'error',
                'message' => 'Automated scanning activity detected. Access restricted.',
            ], 403);
        }

        // Proceed to next handler
        /** @var Response $response */
        $response = $next($request);

        // Attach rate limit headers to response
        foreach ($rateLimit['headers'] as $hName => $hVal) {
            $response->setHeader($hName, $hVal);
        }

        return $response;
    }
}
