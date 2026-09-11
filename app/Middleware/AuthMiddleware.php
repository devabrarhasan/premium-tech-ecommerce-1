<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use Closure;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Closure $next): mixed
    {
        $userId = Session::get('user_id');

        if (!$userId) {
            if ($request->isAjax() || $request->isJson()) {
                return Response::json([
                    'status' => 'error',
                    'code' => 401,
                    'message' => 'Unauthenticated. Please log in to proceed.',
                ], 401);
            }

            // Save intended URL for post-login redirect
            Session::set('intended_url', $request->uri());
            Session::flash('error', 'Please log in to access this page.');

            return Response::redirect('/login');
        }

        return $next($request);
    }
}
