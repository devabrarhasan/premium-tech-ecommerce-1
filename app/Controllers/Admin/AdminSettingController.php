<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Services\Admin\SettingService;
use App\Services\Mail\MailService;
use App\Services\Mail\SmtpMailer;

/**
 * Admin Settings Controller
 * Phase 15 — Step 44 (PRD Section 101, 151 & Worklog Step 44)
 */
class AdminSettingController extends Controller
{
    private SettingService $settingService;

    public const EMAIL_TEMPLATES = [
        'customer/order_placed' => [
            'name' => 'Order Confirmation & Invoice',
            'audience' => 'Customer',
            'event' => 'Triggered automatically when customer places an order on storefront checkout.',
            'subject' => 'Order Confirmed: #TN-998877 — ubuyee',
        ],
        'customer/order_cancelled' => [
            'name' => 'Order Cancellation Notice',
            'audience' => 'Customer',
            'event' => 'Triggered when an order is cancelled by the customer or admin.',
            'subject' => 'Order Cancelled: #TN-998877 — ubuyee',
        ],
        'customer/payment_received' => [
            'name' => 'Payment Receipt & Escrow Confirmation',
            'audience' => 'Customer',
            'event' => 'Dispatched upon successful verification of escrow payment (ZiniPay/Online).',
            'subject' => 'Payment Receipt for Order #TN-998877 — ubuyee',
        ],
        'customer/order_processing' => [
            'name' => 'Order Processing / Fulfillment Update',
            'audience' => 'Customer',
            'event' => 'Dispatched when operational fulfillment stage changes to Processing or Packed.',
            'subject' => 'Your Order #TN-998877 is Being Prepared — ubuyee',
        ],
        'customer/order_shipped' => [
            'name' => 'Order Shipped / Courier Consignment',
            'audience' => 'Customer',
            'event' => 'Dispatched when order is handed over to courier with tracking consignment code.',
            'subject' => 'Your Order #TN-998877 Has Shipped! 🚀',
        ],
        'customer/order_delivered' => [
            'name' => 'Order Delivered & Warranty Activation',
            'audience' => 'Customer',
            'event' => 'Dispatched upon package arrival at customer location with warranty guidelines.',
            'subject' => 'Delivered: Order #TN-998877 — Enjoy Your Flagship Hardware!',
        ],
        'customer/welcome' => [
            'name' => 'New Customer Welcome',
            'audience' => 'Customer',
            'event' => 'Sent immediately when a new customer registers on the store.',
            'subject' => 'Welcome to ubuyee — Official Tech Flagships',
        ],
        'customer/verify_email' => [
            'name' => 'Email Verification Challenge',
            'audience' => 'Customer',
            'event' => 'Sent with security verification link upon customer registration.',
            'subject' => 'Verify Your ubuyee Account',
        ],
        'customer/password_reset' => [
            'name' => 'Password Reset Security Link',
            'audience' => 'Customer',
            'event' => 'Sent when user requests a secure password reset link from the login portal.',
            'subject' => 'Password Reset Request — ubuyee',
        ],
        'admin/new_order' => [
            'name' => 'Admin New Order Instant Alert',
            'audience' => 'Admin',
            'event' => 'Sent to administrator email as soon as an order is created.',
            'subject' => '⚡ New Order Received: #TN-998877 (৳150,060.00)',
        ],
        'admin/payment_received' => [
            'name' => 'Admin Escrow Payment Alert',
            'audience' => 'Admin',
            'event' => 'Sent to administrator when payment gateway verifies escrow deposit.',
            'subject' => '💰 Payment Verified: #TN-998877 via ZiniPay',
        ],
        'admin/low_stock' => [
            'name' => 'Admin Inventory Low-Stock Alert',
            'audience' => 'Admin',
            'event' => 'Triggered automatically when inventory falls below minimum safety stock threshold.',
            'subject' => '⚠️ Low Stock Warning: 2 Products Need Restocking',
        ],
    ];

    public function __construct(?SettingService $settingService = null)
    {
        $this->settingService = $settingService ?? SettingService::getInstance();
    }

    /**
     * Display the Admin Settings Dashboard with tabbed navigation.
     * Route: GET /admin/settings
     */
    public function index(Request $request): Response
    {
        $activeTab = strtolower(trim((string) $request->query('tab', 'general')));
        $validTabs = array_keys(SettingService::GROUPS);

        if (!in_array($activeTab, $validTabs, true)) {
            $activeTab = 'general';
        }

        $allSettings = $this->settingService->getAllGrouped();

        return $this->view('admin/settings/index', [
            'pageTitle' => SettingService::GROUPS[$activeTab] . ' — ' . config('app.name', 'TechStore') . ' Admin',
            'activeTab' => $activeTab,
            'groups' => SettingService::GROUPS,
            'settings' => $allSettings,
            'emailTemplates' => self::EMAIL_TEMPLATES,
            'flashSuccess' => Session::getFlash('success'),
            'flashError' => Session::getFlash('error'),
        ]);
    }

    /**
     * Update settings for a specific group.
     * Route: POST /admin/settings
     */
    public function update(Request $request): Response
    {
        $group = strtolower(trim((string) $request->input('group', 'general')));
        $validTabs = array_keys(SettingService::GROUPS);

        if (!in_array($group, $validTabs, true)) {
            Session::flash('error', "Invalid settings group requested.");
            return $this->redirect('/admin/settings');
        }

        $files = array_merge(!empty($_FILES) ? $_FILES : [], [
            'site_logo_file' => $request->file('site_logo_file') ?? ($_FILES['site_logo_file'] ?? null),
            'site_favicon_file' => $request->file('site_favicon_file') ?? ($_FILES['site_favicon_file'] ?? null),
        ]);

        $result = $this->settingService->saveGroup($group, $request->all(), $files);

        if ($result['success']) {
            $this->logAdminAction("settings_update_{$group}", "Updated configuration for {$group} settings.");
            Session::flash('success', $result['message']);
        } else {
            Session::flash('error', $result['message']);
        }

        if ($request->isAjax()) {
            return $this->json([
                'success' => $result['success'],
                'message' => $result['message'],
            ]);
        }

        return $this->redirect('/admin/settings?tab=' . urlencode($group));
    }

    /**
     * Instant AJAX Toggle for Social Media & Footer Links.
     * Route: POST /admin/settings/toggle-social
     */
    public function toggleSocial(Request $request): Response
    {
        $channel = strtolower(trim((string) $request->input('channel')));
        $rawEnabled = $request->input('enabled');
        $enabled = ($rawEnabled === '1' || $rawEnabled === 1 || $rawEnabled === true || $rawEnabled === 'true') ? '1' : '0';

        $allowedChannels = [
            'facebook' => 'facebook_enabled',
            'instagram' => 'instagram_enabled',
            'x' => 'x_enabled',
            'youtube' => 'youtube_enabled',
            'linkedin' => 'linkedin_enabled',
            'whatsapp' => 'whatsapp_enabled',
            'tiktok' => 'tiktok_enabled',
        ];

        if (!array_key_exists($channel, $allowedChannels)) {
            return $this->json([
                'success' => false,
                'message' => "Invalid social channel '{$channel}'.",
            ], 400);
        }

        $settingKey = $allowedChannels[$channel];
        $this->settingService->updateGroup('social', [$settingKey => $enabled]);
        $this->logAdminAction("social_toggle_{$channel}", "Toggled {$channel} footer visibility to " . ($enabled === '1' ? 'Enabled' : 'Disabled'));

        $channelLabels = [
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'x' => 'X (Twitter)',
            'youtube' => 'YouTube',
            'linkedin' => 'LinkedIn',
            'whatsapp' => 'WhatsApp Concierge',
            'tiktok' => 'TikTok',
        ];
        $channelName = $channelLabels[$channel] ?? ucfirst($channel);
        $stateMsg = $enabled === '1' ? 'visible in storefront footer' : 'hidden from storefront footer';

        return $this->json([
            'success' => true,
            'channel' => $channel,
            'key' => $settingKey,
            'enabled' => $enabled === '1',
            'message' => "✓ {$channelName} is now {$stateMsg}.",
        ]);
    }

    /**
     * Live Preview of any system default email template.
     * Route: GET /admin/settings/preview-email-template
     */
    public function previewEmailTemplate(Request $request): Response
    {
        $template = trim((string) $request->query('template', 'customer/order_placed'));
        $mailService = new MailService();

        $dummyOrder = [
            'id' => 101,
            'order_number' => 'TN-998877',
            'customer_name' => 'Abrar Hasan',
            'customer_email' => 'contact@abrarhasan.dev',
            'customer_phone' => '+880 1700-112233',
            'shipping_address' => 'House 42, Road 11, Banani, Dhaka-1213',
            'shipping_district' => 'Dhaka',
            'subtotal' => 155000.00,
            'shipping_cost' => 60.00,
            'discount_amount' => 5000.00,
            'total_amount' => 150060.00,
            'payment_method' => 'zinipay',
            'payment_status' => 'completed',
            'order_status' => 'confirmed',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $dummyItems = [
            [
                'product_name' => 'Sony WH-1000XM5 Wireless Noise Canceling Headphones',
                'variant_name' => 'Silver / International Edition',
                'quantity' => 1,
                'price' => 45000.00,
            ],
            [
                'product_name' => 'Apple MacBook Pro 16" M3 Max (36GB / 1TB SSD)',
                'variant_name' => 'Space Black / US Keyboard',
                'quantity' => 1,
                'price' => 110000.00,
            ],
        ];

        $data = match ($template) {
            'customer/order_placed' => [
                'order' => $dummyOrder,
                'orderItems' => $dummyItems,
                'orderNumber' => 'TN-998877',
            ],
            'customer/order_cancelled' => [
                'order' => $dummyOrder,
                'orderNumber' => 'TN-998877',
                'reason' => 'Customer requested cancellation via portal / Out of stock item alternative chosen.',
            ],
            'customer/payment_received' => [
                'order' => $dummyOrder,
                'orderNumber' => 'TN-998877',
                'amount' => 150060.00,
                'transactionId' => 'ZINI-TXN-8849201948',
            ],
            'customer/order_processing' => [
                'order' => $dummyOrder,
                'orderNumber' => 'TN-998877',
            ],
            'customer/order_shipped' => [
                'order' => $dummyOrder,
                'orderNumber' => 'TN-998877',
                'trackingNumber' => 'DHAKA-EXP-2026-9988',
                'carrier' => 'Dhaka Direct Express Logistics',
            ],
            'customer/order_delivered' => [
                'order' => $dummyOrder,
                'orderNumber' => 'TN-998877',
            ],
            'customer/welcome' => [
                'name' => 'Abrar Hasan',
                'email' => 'contact@abrarhasan.dev',
            ],
            'customer/verify_email' => [
                'name' => 'Abrar Hasan',
                'verificationUrl' => config('app.url', 'http://localhost') . '/verify?token=demo_token_verify_123',
            ],
            'customer/password_reset' => [
                'name' => 'Abrar Hasan',
                'resetUrl' => config('app.url', 'http://localhost') . '/reset-password?token=demo_reset_token_456',
            ],
            'admin/new_order' => [
                'order' => $dummyOrder,
                'orderItems' => $dummyItems,
                'orderNumber' => 'TN-998877',
            ],
            'admin/payment_received' => [
                'order' => $dummyOrder,
                'orderNumber' => 'TN-998877',
                'amount' => 150060.00,
                'transactionId' => 'ZINI-TXN-8849201948',
            ],
            'admin/low_stock' => [
                'products' => [
                    [
                        'name' => 'Keychron Q1 Pro Wireless Custom Mechanical Keyboard',
                        'sku' => 'KC-Q1P-RGB',
                        'quantity' => 2,
                        'low_stock_threshold' => 5,
                    ],
                    [
                        'name' => 'Bose QuietComfort Ultra Headphones',
                        'sku' => 'BOSE-QC-ULTRA',
                        'quantity' => 1,
                        'low_stock_threshold' => 3,
                    ],
                ],
                'count' => 2,
            ],
            default => [
                'order' => $dummyOrder,
                'orderItems' => $dummyItems,
                'orderNumber' => 'TN-998877',
            ],
        };

        try {
            $html = $mailService->renderTemplate($template, array_merge($data, [
                'recipientName' => 'Abrar Hasan',
                'recipientEmail' => 'contact@abrarhasan.dev',
                'subject' => self::EMAIL_TEMPLATES[$template]['name'] ?? 'Email Template Preview',
                'storeName' => setting('store_name', config('app.name', 'ubuyee')),
                'storeUrl' => config('app.url', 'http://localhost'),
                'supportEmail' => setting('email_sender_address', config('mail.from.address', 'contact@abrarhasan.dev')),
            ]));
        } catch (\Throwable $e) {
            $html = '<div style="font-family:sans-serif;padding:30px;color:#EF4444;background:#1E293B;border-radius:10px;"><h3>Preview Error</h3><p>' . htmlspecialchars($e->getMessage()) . '</p></div>';
        }

        $response = new Response();
        $response->setHeader('Content-Type', 'text/html; charset=UTF-8');
        $response->setContent($html);
        return $response;
    }

    /**
     * Send a real-time SMTP test email directly from Settings.
     * Route: POST /admin/settings/test-email
     */
    public function testEmail(Request $request): Response
    {
        $recipient = trim((string) $request->input('recipient_email', 'contact@abrarhasan.dev'));
        if (empty($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $recipient = 'contact@abrarhasan.dev';
        }

        $mailer = new SmtpMailer();
        $mailService = new MailService($mailer);

        $subject = 'ubuyee SMTP Diagnostic Verification — ' . date('d M Y H:i:s');
        $htmlBody = '<div style="margin-bottom: 20px;">'
            . '<span style="background: rgba(16, 185, 129, 0.15); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3); font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: uppercase;">'
            . '✓ SMTP Connected & Verified'
            . '</span>'
            . '</div>'
            . '<h1 style="font-size: 20px; font-weight: 700; color: #FFFFFF; margin: 0 0 10px 0;">ubuyee Outgoing Mail Client Active</h1>'
            . '<p style="color: #CBD5E1; font-size: 14px; line-height: 1.6;">'
            . 'This test email verifies that outgoing transactional mail from your store is communicating successfully via <strong>' . htmlspecialchars($mailer->getHost()) . ':' . $mailer->getPort() . '</strong> with active ' . strtoupper($mailer->getEncryption()) . ' security.'
            . '</p>'
            . '<div class="info-box">'
            . '<table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">'
            . '<tr><td style="color:#94A3B8;padding-bottom:6px;">SMTP Host:</td><td align="right" style="color:#FFF;font-weight:600;padding-bottom:6px;">' . htmlspecialchars($mailer->getHost()) . '</td></tr>'
            . '<tr><td style="color:#94A3B8;padding-bottom:6px;">Port & Encryption:</td><td align="right" style="color:#38BDF8;font-weight:600;padding-bottom:6px;">' . $mailer->getPort() . ' (' . strtoupper($mailer->getEncryption()) . ')</td></tr>'
            . '<tr><td style="color:#94A3B8;padding-bottom:6px;">Authenticated User:</td><td align="right" style="color:#FFF;padding-bottom:6px;">' . htmlspecialchars($mailer->getUsername()) . '</td></tr>'
            . '<tr><td style="color:#94A3B8;">Recipient:</td><td align="right" style="color:#34D399;font-weight:600;">' . htmlspecialchars($recipient) . '</td></tr>'
            . '</table></div>';

        $wrappedHtml = $mailService->renderTemplate('customer/welcome', [
            'name' => 'Administrator',
            'email' => $recipient,
            'content' => $htmlBody,
        ]);

        $success = $mailer->send($recipient, $subject, $wrappedHtml);
        $lastErr = $mailer->getLastError();

        // Check if request is AJAX
        if ($request->isAjax() || str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
            $res = new Response();
            $res->setHeader('Content-Type', 'application/json');
            $res->setContent(json_encode([
                'success' => $success,
                'message' => $success
                    ? "✓ Test email successfully dispatched to {$recipient} via {$mailer->getHost()}!"
                    : "✕ SMTP connection failed: " . ($lastErr ?: 'Check connection credentials'),
                'error' => $lastErr,
            ]));
            return $res;
        }

        if ($success) {
            Session::flash('success', "✓ Test email successfully dispatched to {$recipient} via {$mailer->getHost()}!");
        } else {
            Session::flash('error', "✕ SMTP dispatch failed: " . ($lastErr ?: 'Check your host, port, username, or password'));
        }

        return $this->redirect('/admin/email-logs');
    }

    /**
     * Audit log helper for administrative trace.
     */
    private function logAdminAction(string $action, string $description): void
    {
        try {
            $db = Database::getConnection();
            $adminId = Session::get('admin_id') ? (int) Session::get('admin_id') : 1;
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $stmt = $db->prepare(
                "INSERT INTO `admin_logs` (`admin_id`, `action`, `target_type`, `target_id`, `description`, `ip_address`, `created_at`)
                 VALUES (:admin_id, :action, 'settings', 0, :description, :ip, NOW())"
            );
            $stmt->execute([
                'admin_id' => $adminId,
                'action' => $action,
                'description' => $description,
                'ip' => $ip,
            ]);
        } catch (\Throwable $e) {
            // Non-blocking log failure
        }
    }
}
