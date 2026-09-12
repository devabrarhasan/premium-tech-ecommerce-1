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
        ]);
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
        $admin = $this->adminAuthService->admin();

        // Calculate summary stats for dashboard
        $stats = [
            'active_products' => 0,
            'total_orders' => 0,
            'total_revenue' => 0.00,
            'total_users' => 0,
            'low_stock_count' => 0,
        ];
        $recentLogs = [];

        try {
            $db = \App\Core\Database::getConnection();

            // Products count
            $stmt = $db->query("SELECT COUNT(*) FROM `products` WHERE `status` != 'archived'");
            $stats['active_products'] = (int) $stmt->fetchColumn();

            // Orders count & revenue
            $stmt = $db->query("SELECT COUNT(*), COALESCE(SUM(total_amount), 0) FROM `orders` WHERE `order_status` != 'cancelled'");
            if ($row = $stmt->fetch(\PDO::FETCH_NUM)) {
                $stats['total_orders'] = (int) $row[0];
                $stats['total_revenue'] = (float) $row[1];
            }

            // Active customers count
            $stmt = $db->query("SELECT COUNT(*) FROM `users` WHERE `status` = 'active'");
            $stats['total_users'] = (int) $stmt->fetchColumn();

            // Low stock inventory count
            $stmt = $db->query("SELECT COUNT(*) FROM `inventory` WHERE `quantity` <= `low_stock_threshold`");
            $stats['low_stock_count'] = (int) $stmt->fetchColumn();

            // Recent admin audit logs (PRD Section 141)
            $stmt = $db->query("SELECT `action`, `description`, `created_at` FROM `admin_logs` ORDER BY `id` DESC LIMIT 5");
            $recentLogs = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            // Failsafe in case of partial database or testing environment
        }

        return $this->view('admin/dashboard', [
            'pageTitle' => 'Dashboard - ' . config('app.name') . ' Admin',
            'admin' => $admin,
            'stats' => $stats,
            'recentLogs' => $recentLogs,
        ], 'layouts/admin');
    }
}
