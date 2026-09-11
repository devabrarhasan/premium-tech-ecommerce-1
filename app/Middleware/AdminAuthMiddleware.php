<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Middleware\MiddlewareInterface;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use Closure;

class AdminAuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Closure $next): mixed
    {
        $adminId = Session::get('admin_id');

        if (!$adminId) {
            if ($request->isAjax() || $request->isJson()) {
                return Response::json([
                    'status' => 'error',
                    'code' => 401,
                    'message' => 'Admin authentication required.',
                ], 401);
            }

            Session::set('admin_intended_url', $request->uri());
            Session::flash('error', 'Administrator login required.');

            return Response::redirect('/admin/login');
        }

        return $next($request);
    }
}
