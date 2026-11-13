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
     * Display filtered listing of email notification dispatches with KPI statistics and SMTP settings.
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

        // Load Active SMTP & Mailer Settings from database
        $settingService = \App\Services\Admin\SettingService::getInstance();
        $smtpSettings = [
            'smtp_host'             => (string) ($settingService->get('smtp_host') ?: env('MAIL_HOST', 'mail.abrarhasan.dev')),
            'smtp_port'             => (string) ($settingService->get('smtp_port') ?: env('MAIL_PORT', 587)),
            'smtp_encryption'       => (string) ($settingService->get('smtp_encryption') ?: env('MAIL_ENCRYPTION', 'tls')),
            'smtp_username'         => (string) ($settingService->get('smtp_username') ?: env('MAIL_USER', 'contact@abrarhasan.dev')),
            'smtp_password'         => (string) ($settingService->get('smtp_password') ?: env('MAIL_PASSWORD', 'Ethen5264')),
            'email_sender_name'     => (string) ($settingService->get('email_sender_name') ?: config('app.name', 'ubuyee')),
            'email_sender_address'  => (string) ($settingService->get('email_sender_address') ?: env('MAIL_FROM_ADDRESS', 'contact@abrarhasan.dev')),
            'smtp_delivery_enabled' => (string) ($settingService->get('smtp_delivery_enabled') ?? '1'),
        ];

        // 16 Official Email Templates Metadata (matching specification exactly)
        $templates = $this->getTemplatesMetadata();

        return $this->view('admin/email_logs/index', [
            'pageTitle'    => 'SMTP & Email Engine Configuration - ' . config('app.name', 'ubuyee') . ' Admin',
            'logs'         => $logs,
            'stats'        => $stats,
            'filters'      => $filters,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'totalLogs'    => $totalLogs,
            'smtpSettings' => $smtpSettings,
            'templates'    => $templates,
        ], 'layouts/admin');
    }

    /**
     * Save Active SMTP Configuration.
     */
    public function saveSmtp(Request $request): Response
    {
        $settingService = \App\Services\Admin\SettingService::getInstance();

        $data = [
            'smtp_host'             => trim((string) $request->post('smtp_host', 'mail.abrarhasan.dev')),
            'smtp_port'             => trim((string) $request->post('smtp_port', '587')),
            'smtp_encryption'       => trim((string) $request->post('smtp_encryption', 'tls')),
            'smtp_username'         => trim((string) $request->post('smtp_username', 'contact@abrarhasan.dev')),
            'email_sender_name'     => trim((string) $request->post('email_sender_name', config('app.name', 'ubuyee'))),
            'email_sender_address'  => trim((string) $request->post('email_sender_address', 'contact@abrarhasan.dev')),
            'smtp_delivery_enabled' => $request->post('smtp_delivery_enabled') ? '1' : '0',
        ];

        // Only update password if a new one is provided
        $newPassword = (string) $request->post('smtp_password', '');
        if ($newPassword !== '') {
            $data['smtp_password'] = $newPassword;
        }

        $settingService->updateGroup('email', $data);
        $settingService->clearCache();

        Session::flash('success', 'SMTP Server credentials and delivery state saved successfully.');

        $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '/admin/email-logs');
        return $this->redirect($referer);
    }

    /**
     * Send a live test notification.
     */
    public function sendTest(Request $request): Response
    {
        $type = (string) $request->post('test_type', 'welcome');
        $recipient = trim((string) $request->post('recipient_email', ''));

        if (empty($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            if ($request->isAjax() || $request->isJson()) {
                return $this->json(['success' => false, 'message' => 'Please provide a valid recipient email address.'], 422);
            }
            Session::flash('error', 'Please provide a valid recipient email address.');
            $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '/admin/email-logs');
            return $this->redirect($referer);
        }

        $mockOrder = [
            'order_number'    => 'NX-2026-9810',
            'customer_name'   => 'Test Customer',
            'customer_email'  => $recipient,
            'customer_phone'  => '+880 1711-223344',
            'total_amount'    => 245000.00,
            'subtotal'        => 245000.00,
            'shipping_fee'    => 0.00,
            'payment_method'  => 'zinipay',
            'shipping_address'=> 'House 42, Road 11, Banani, Dhaka',
            'shipping_district'=> 'Dhaka',
            'placed_at'       => date('Y-m-d H:i:s'),
        ];

        $mockItems = [
            [
                'product_name' => 'Apple MacBook Pro 16" M3 Max (36GB / 1TB)',
                'variant_name' => 'Space Black / 36GB Unified Memory / 1TB SSD',
                'quantity'     => 1,
                'price'        => 245000.00,
                'total'        => 245000.00,
            ]
        ];

        $testResetUrl = config('app.url', 'http://localhost/premium-tech-ecommerce-1') . '/reset-password?token=sec_live_test_token_123';
        $testVerifyUrl = config('app.url', 'http://localhost/premium-tech-ecommerce-1') . '/account?verify=1';
        $success = false;

        switch ($type) {
            case 'welcome':
                $success = $this->mailService->sendWelcome($recipient, 'Test Customer');
                break;
            case 'verify_email':
                $success = $this->mailService->sendVerificationCode($recipient, 'Test Customer', '416915', 15);
                break;
            case 'inactivity_warning_3d':
                $success = $this->mailService->sendInactivityWarning3d($recipient, 'Test Customer', $testVerifyUrl);
                break;
            case 'inactivity_warning_7d':
                $success = $this->mailService->sendInactivityWarning7d($recipient, 'Test Customer', $testVerifyUrl);
                break;
            case 'account_purged':
                $success = $this->mailService->sendAccountPurged($recipient, 'Test Customer');
                break;
            case 'password_reset':
                $success = $this->mailService->sendPasswordReset($recipient, 'Test Customer', $testResetUrl);
                break;
            case 'order_placed':
                $success = $this->mailService->sendOrderPlaced($mockOrder, $mockItems);
                break;
            case 'order_processing':
                $success = $this->mailService->sendOrderProcessing($mockOrder);
                break;
            case 'order_shipped':
                $success = $this->mailService->sendOrderShipped($mockOrder, 'STEADFAST-BD-890214', 'Steadfast Logistics (Dhaka Direct)');
                break;
            case 'order_delivered':
                $success = $this->mailService->sendOrderDelivered($mockOrder);
                break;
            case 'order_cancelled':
                $success = $this->mailService->sendOrderCancelled($mockOrder, 'Customer requested cancellation prior to courier handover');
                break;
            case 'return_status':
                $success = $this->mailService->sendReturnStatus($mockOrder, 'Returned / Inspection Complete', 'Official 30-Day Hardware Replacement / Direct Settlement');
                break;
            case 'refund_status':
                $success = $this->mailService->sendRefundStatus($mockOrder, 245000.00, 'ZINI_TXN_9812470123', 'Bank Gateway Trace: BDT-REF-9021-X');
                break;
            case 'account_deleted':
                $success = $this->mailService->sendAccountDeleted($recipient, 'Test Customer');
                break;
            case 'vip_welcome':
                $success = $this->mailService->sendVipWelcome($recipient, 'Test Customer');
                break;
            case 'vip_drop_alert':
                $success = $this->mailService->sendVipDropAlert($recipient, 'Test Customer', [
                    'title' => 'Sony WH-1000XM5 ANC Flagship Headphones (Midnight Black)',
                    'price' => 34999.00,
                    'url'   => config('app.url', 'http://localhost/premium-tech-ecommerce-1') . '/shop',
                ]);
                break;
            case 'low_stock':
                $success = $this->mailService->sendAdminLowStock([[
                    'name' => 'Apple MacBook Pro 16" M3 Max (Test Hardware)',
                    'sku' => 'TEST-MBP-16-M3',
                    'quantity' => 2,
                    'low_stock_threshold' => 5,
                ]]);
                break;
            default:
                $success = $this->mailService->sendWelcome($recipient, 'Test Customer');
                break;
        }

        if ($request->isAjax() || $request->isJson()) {
            return $this->json([
                'success' => $success,
                'message' => $success
                    ? "Live SMTP handshake verified! Test email [{$type}] dispatched to {$recipient}."
                    : "SMTP connection failed. Check diagnostics logs below.",
            ]);
        }

        if ($success) {
            Session::flash('success', "Live SMTP handshake verified! Test email [{$type}] dispatched successfully to {$recipient}.");
        } else {
            Session::flash('error', "Test email failed to send. Check recent logs below for error diagnostics.");
        }

        $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '/admin/email-logs');
        return $this->redirect($referer);
    }

    /**
     * Live Preview of Email Template.
     */
    public function previewTemplate(Request $request): Response
    {
        $id = (int) $request->query('id', 1);
        $templates = $this->getTemplatesMetadata();
        $target = null;
        foreach ($templates as $t) {
            if ($t['id'] === $id) {
                $target = $t;
                break;
            }
        }

        if (!$target) {
            $target = $templates[0];
        }

        $storeUrl = (string) (function_exists('config') ? (config('app.url') ?: 'https://ubuyee.abrarhasan.dev') : 'https://ubuyee.abrarhasan.dev');
        if (empty($storeUrl) || str_contains($storeUrl, 'localhost') || str_contains($storeUrl, '127.0.0.1')) {
            $storeUrl = 'https://ubuyee.abrarhasan.dev';
        }
        $storeUrl = rtrim($storeUrl, '/');
        $storeName = (string) (function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee'));
        $mockData = array_merge([
            'storeName'       => $storeName,
            'storeUrl'        => $storeUrl,
            'supportEmail'    => (string) (function_exists('setting') ? setting('email_sender_address', 'contact@abrarhasan.dev') : 'contact@abrarhasan.dev'),
            'name'            => 'Abrar Hossain',
            'recipientName'   => 'Abrar Hossain',
            'recipientEmail'  => 'customer@example.com',
            'email'           => 'customer@example.com',
            'code'            => '416915',
            'otp'             => '416915',
            'verification_code' => '416915',
            'ttlMinutes'      => 15,
            'verificationUrl' => $storeUrl . '/account?verify=1',
            'resetUrl'        => $storeUrl . '/reset-password?token=sec_live_token_98312',
            'reason'          => 'Customer requested cancellation prior to courier handover',
            'orderNumber'     => 'NX-2026-9810',
            'order'           => [
                'order_number'    => 'NX-2026-9810',
                'customer_name'   => 'Abrar Hossain',
                'customer_email'  => 'customer@example.com',
                'customer_phone'  => '+880 1711-223344',
                'total_amount'    => 245000.00,
                'subtotal'        => 245000.00,
                'shipping_fee'    => 0.00,
                'payment_method'  => 'zinipay',
                'shipping_address'=> 'House 42, Road 11, Banani, Dhaka',
                'shipping_district'=> 'Dhaka',
                'placed_at'       => date('d M Y, h:i A'),
            ],
            'orderItems'      => [
                [
                    'product_name' => 'Apple MacBook Pro 16" M3 Max (36GB / 1TB)',
                    'variant_name' => 'Space Black / 36GB Unified Memory / 1TB SSD',
                    'quantity'     => 1,
                    'price'        => 245000.00,
                    'total'        => 245000.00,
                ]
            ],
            'trackingNumber'  => 'STEADFAST-BD-890214',
            'carrier'         => 'Steadfast Logistics (Dhaka Direct)',
            'returnStatus'    => 'Returned / Inspection Complete',
            'resolution'      => 'Official 30-Day Hardware Replacement / Direct Settlement',
            'productTitle'    => 'Sony WH-1000XM5 ANC Flagship Headphones (Midnight Black)',
            'price'           => 34999.00,
            'productUrl'      => config('app.url', 'http://localhost/premium-tech-ecommerce-1') . '/shop',
            'amount'          => 245000.00,
            'transactionId'   => 'ZINI_TXN_9812470123',
            'proofNote'       => 'Bank Gateway Trace: BDT-REF-9021-X',
        ], $target['sample_data'] ?? []);

        try {
            $html = $this->mailService->renderTemplate($target['view'], $mockData);
        } catch (\Throwable $e) {
            $html = '<div style="font-family:sans-serif;padding:30px;color:#EF4444;"><h3>Template Render Notice</h3><p>' . htmlspecialchars($e->getMessage()) . '</p></div>';
        }

        return Response::html($html);
    }

    /**
     * 16 Official Email Templates Metadata Suite
     * Matches exact user specification and numbering.
     */
    private function getTemplatesMetadata(): array
    {
        $storeName = (string) (function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee'));

        return [
            [
                'id'          => 1,
                'tag'         => 'WELCOME (0-MIN)',
                'tag_color'   => '#EA580C',
                'title'       => '1. Welcome Email (welcome.php)',
                'trigger'     => 'Dispatched automatically upon successful customer account registration.',
                'subject'     => "Welcome to {$storeName} — Where Comfort Meets Elegance ✨",
                'view'        => 'customer/welcome',
                'badge_class' => 'tag-orange',
            ],
            [
                'id'          => 2,
                'tag'         => 'VERIFICATION OTP (15-MIN)',
                'tag_color'   => '#059669',
                'title'       => '2. 6-Digit Verification Code (OTP) (verify_email.php)',
                'trigger'     => 'Triggered when customer requests verification from dashboard (15-min expiry with bold OTP code).',
                'subject'     => "Verify Your {$storeName} Account 🛡️",
                'view'        => 'customer/verify_email',
                'badge_class' => 'tag-emerald',
            ],
            [
                'id'          => 3,
                'tag'         => 'DAY 3 WARNING',
                'tag_color'   => '#D97706',
                'title'       => '3. 3-Day Inactivity Warning (1st Notice) (inactivity_warning_3d.php)',
                'trigger'     => 'Dispatched on Day 3 if account remains unverified, includes direct dashboard verification link.',
                'subject'     => "⚠️ Action Required: Verify Your {$storeName} Account (1st Notice)",
                'view'        => 'customer/inactivity_warning_3d',
                'badge_class' => 'tag-amber',
            ],
            [
                'id'          => 4,
                'tag'         => 'DAY 7 NOTICE',
                'tag_color'   => '#DC2626',
                'title'       => '4. 7-Day Final Deletion Warning (2nd Notice) (inactivity_warning_7d.php)',
                'trigger'     => 'Final warning dispatched on Day 7 of inactivity, activates 7-day final grace period before purge.',
                'subject'     => "🚨 Final Notice: Your {$storeName} Account Scheduled for Deletion",
                'view'        => 'customer/inactivity_warning_7d',
                'badge_class' => 'tag-red',
            ],
            [
                'id'          => 5,
                'tag'         => 'DAY 14 PURGE',
                'tag_color'   => '#475569',
                'title'       => '5. 14-Day Account Removed / Banned Notice (account_purged.php)',
                'trigger'     => 'Dispatched on Day 14 when unverified account is automatically purged and sanitized.',
                'subject'     => "Your Unverified {$storeName} Account Has Been Removed",
                'view'        => 'customer/account_purged',
                'badge_class' => 'tag-slate',
            ],
            [
                'id'          => 6,
                'tag'         => 'RESET (3-MIN TTL)',
                'tag_color'   => '#EA580C',
                'title'       => '6. Password Recovery & Reset Link (Strict 3-Min TTL) (password_reset.php)',
                'trigger'     => 'Dispatched when customer clicks "Forgot Password" on login (strict 180-second / 3-minute TTL).',
                'subject'     => "Reset Your {$storeName} Account Password 🔐",
                'view'        => 'customer/password_reset',
                'badge_class' => 'tag-orange',
            ],
            [
                'id'          => 7,
                'tag'         => 'ORDER CONFIRMED',
                'tag_color'   => '#EA580C',
                'title'       => '7. Order Confirmation & Itemized Invoice (order_placed.php)',
                'trigger'     => 'Dispatched when order is confirmed, includes itemized allocation table and dashboard tracking link.',
                'subject'     => "Order Confirmed: #NX-2026-9810 — {$storeName}",
                'view'        => 'customer/order_placed',
                'badge_class' => 'tag-orange',
            ],
            [
                'id'          => 8,
                'tag'         => 'PACKAGING',
                'tag_color'   => '#EA580C',
                'title'       => '8. Quality Check & Packaging Update (order_processing.php)',
                'trigger'     => 'Dispatched when order enters quality check and precision ESD packaging facility.',
                'subject'     => 'Order Update: Item Being Packaged 📦',
                'view'        => 'customer/order_processing',
                'badge_class' => 'tag-orange',
            ],
            [
                'id'          => 9,
                'tag'         => 'DISPATCHED',
                'tag_color'   => '#EA580C',
                'title'       => '9. Courier Dispatch & Live Tracking Link (order_shipped.php)',
                'trigger'     => 'Dispatched when order is handed over to courier with consignment tracking code and GPS link.',
                'subject'     => 'Order Dispatched: Track Delivery Live 🚚',
                'view'        => 'customer/order_shipped',
                'badge_class' => 'tag-orange',
            ],
            [
                'id'          => 10,
                'tag'         => 'DELIVERED',
                'tag_color'   => '#059669',
                'title'       => '10. Delivery Confirmation (order_delivered.php)',
                'trigger'     => 'Dispatched upon successful courier handover, activates 30-day warranty certificate and digital receipt.',
                'subject'     => 'Delivered: Order Delivered Successfully! 🎉',
                'view'        => 'customer/order_delivered',
                'badge_class' => 'tag-emerald',
            ],
            [
                'id'          => 11,
                'tag'         => 'CANCELLED',
                'tag_color'   => '#DC2626',
                'title'       => '11. Order Cancellation (order_cancelled.php)',
                'trigger'     => 'Dispatched when order is cancelled, includes cancellation reason and ZiniPay/COD settlement policy.',
                'subject'     => 'Order Cancelled & Refund Notice',
                'view'        => 'customer/order_cancelled',
                'badge_class' => 'tag-red',
            ],
            [
                'id'          => 12,
                'tag'         => 'RETURN STATUS',
                'tag_color'   => '#EA580C',
                'title'       => '12. Return Request Status Update (return_status.php)',
                'trigger'     => 'Dispatched when return claim is updated, links directly to customer Returns & Refunds portal.',
                'subject'     => 'Return Status Update: Order #NX-2026-9810',
                'view'        => 'customer/return_status',
                'badge_class' => 'tag-orange',
            ],
            [
                'id'          => 13,
                'tag'         => 'REFUND STATUS',
                'tag_color'   => '#059669',
                'title'       => '13. Refund Request Status Update (refund_status.php)',
                'trigger'     => 'Dispatched when refund is disbursed with transaction ID and banking clearance timeline.',
                'subject'     => "Refund Disbursed: Order #NX-2026-9810 💳",
                'view'        => 'customer/refund_status',
                'badge_class' => 'tag-emerald',
            ],
            [
                'id'          => 14,
                'tag'         => 'ACCOUNT ACTION',
                'tag_color'   => '#DC2626',
                'title'       => '14. User-Requested Account Deletion (account_deleted.php)',
                'trigger'     => 'Dispatched upon user-requested account deletion from customer settings profile.',
                'subject'     => "Your {$storeName} Account Has Been Deleted - Confidential 🛡️",
                'view'        => 'customer/account_deleted',
                'badge_class' => 'tag-red',
            ],
            [
                'id'          => 15,
                'tag'         => 'VIP WELCOME',
                'tag_color'   => '#EA580C',
                'title'       => '15. VIP Lounge Newsletter Welcome (vip_welcome.php)',
                'trigger'     => 'Dispatched immediately when visitor subscribes to VIP newsletter on storefront homepage.',
                'subject'     => "💌 Welcome to {$storeName} VIP Lounge - Your Exclusive Privileges Await!",
                'view'        => 'customer/vip_welcome',
                'badge_class' => 'tag-orange',
            ],
            [
                'id'          => 16,
                'tag'         => 'VIP DROP ALERT',
                'tag_color'   => '#EA580C',
                'title'       => '16. VIP Drop Alert (vip_drop_alert.php)',
                'trigger'     => 'Automated priority alert sent to VIP members whenever new flagship hardware is added to store.',
                'subject'     => "🔥 New Exclusive Drop: Sony WH-1000XM5 ANC Flagship Headphones - {$storeName}",
                'view'        => 'customer/vip_drop_alert',
                'badge_class' => 'tag-orange',
            ],
        ];
    }
}
