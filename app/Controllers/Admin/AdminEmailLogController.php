<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\EmailLogRepository;
use App\Services\Mail\MailService;

class AdminEmailLogController extends Controller
{
    private EmailLogRepository $emailLogRepo;
    private MailService $mailService;

    public function __construct(
        ?EmailLogRepository $emailLogRepo = null,
        ?MailService $mailService = null
    ) {
        $this->emailLogRepo = $emailLogRepo ?? new EmailLogRepository();
        $this->mailService = $mailService ?? new MailService();
    }

    /**
     * Display filtered listing of email notification dispatches with KPI statistics.
     */
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $filters = [
            'status' => $request->query('status') ?? 'all',
            'template' => $request->query('template') ?? '',
            'search' => $request->query('search') ?? '',
        ];

        $logs = $this->emailLogRepo->getLogs($filters, $limit, $offset);
        $totalLogs = $this->emailLogRepo->countTotal($filters);
        $stats = $this->emailLogRepo->getStats();
        $totalPages = max(1, (int) ceil($totalLogs / $limit));

        return $this->view('admin/email_logs/index', [
            'pageTitle' => 'Email Notifications & Audit Logs - ' . config('app.name', 'TechStore') . ' Admin',
            'logs' => $logs,
            'stats' => $stats,
            'filters' => $filters,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalLogs' => $totalLogs,
        ], 'layouts/admin');
    }

    /**
     * Send a live test notification.
     */
    public function sendTest(Request $request): Response
    {
        $type = (string) $request->post('test_type', 'welcome');
        $recipient = trim((string) $request->post('recipient_email', ''));

        if (empty($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Please provide a valid recipient email address.');
            return $this->redirect('/admin/email-logs');
        }

        $success = false;
        if ($type === 'welcome') {
            $success = $this->mailService->sendWelcome($recipient, 'Test Customer');
        } elseif ($type === 'low_stock') {
            $success = $this->mailService->sendAdminLowStock([[
                'name' => 'Apple MacBook Pro 16" M3 Max (Test Hardware)',
                'sku' => 'TEST-MBP-16-M3',
                'quantity' => 2,
                'low_stock_threshold' => 5,
            ]]);
        } elseif ($type === 'password_reset') {
            $testResetUrl = config('app.url', 'http://localhost') . '/reset-password?token=test_token_12345';
            $success = $this->mailService->sendPasswordReset($recipient, 'Test Customer', $testResetUrl);
        } else {
            $success = $this->mailService->sendWelcome($recipient, 'Test Customer');
        }

        if ($success) {
            Session::flash('success', "Test email [{$type}] dispatched successfully to {$recipient}.");
        } else {
            Session::flash('error', "Test email failed to send. Check logs below for error diagnostics.");
        }

        return $this->redirect('/admin/email-logs');
    }
}
