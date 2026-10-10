<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\AdminAuthService;

class AdminAuthController extends Controller
{
    private AdminAuthService $adminAuthService;

    public function __construct(?AdminAuthService $adminAuthService = null)
    {
        $this->adminAuthService = $adminAuthService ?? new AdminAuthService();
    }

    public function index(Request $request): Response
    {
        if ($this->adminAuthService->check()) {
            return $this->redirect('/admin/dashboard');
        }
        return $this->redirect('/admin/login');
    }

    public function showLogin(Request $request): Response
    {
        if ($this->adminAuthService->check()) {
            return $this->redirect('/admin/dashboard');
        }

        return $this->view('admin/auth/login', [
            'pageTitle' => 'Admin Sign In - ' . config('app.name'),
        ], 'none');
    }

    public function login(Request $request): Response
    {
        $email = (string) $request->input('email', '');
        $password = (string) $request->input('password', '');
        $ip = $request->ip();

        $result = $this->adminAuthService->login($email, $password, $ip);

        if (!$result['success']) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json($result, $result['code'] ?? 400);
            }

            Session::flash('error', $result['message']);
            Session::flash('old_email', $email);
            return $this->redirect('/admin/login');
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json($result);
        }

        $intended = Session::get('admin_intended_url', '/admin/dashboard');
        Session::remove('admin_intended_url');
        Session::flash('success', 'Logged into Admin Console.');

        return $this->redirect($intended);
    }

    public function logout(Request $request): Response
    {
        $this->adminAuthService->logout();

        if ($request->isAjax() || $request->isJson()) {
            return $this->json(['success' => true, 'message' => 'Admin logged out successfully']);
        }

        Session::flash('info', 'Admin session terminated.');
        return $this->redirect('/admin/login');
    }

    public function dashboard(Request $request): Response
    {
        return (new AdminDashboardController($this->adminAuthService))->index($request);
    }
}
