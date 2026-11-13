<?php

declare(strict_types=1);

namespace App\Services\Mail;

use App\Models\Order;
use App\Repositories\EmailLogRepository;
use Throwable;

class MailService
{
    private MailerInterface $mailer;
    private EmailLogRepository $emailLogRepo;
    private string $adminEmail;
    private string $storeName;
    private bool $simulateMode = false;

    public function __construct(
        ?MailerInterface $mailer = null,
        ?EmailLogRepository $emailLogRepo = null
    ) {
        $this->mailer = $mailer ?? new SmtpMailer();
        $this->emailLogRepo = $emailLogRepo ?? new EmailLogRepository();
        $this->adminEmail = (string) (function_exists('setting') ? setting('order_notification_email', config('mail.admin_email', env('MAIL_ADMIN_ADDRESS', 'admin@techstore.com'))) : config('mail.admin_email', env('MAIL_ADMIN_ADDRESS', 'admin@techstore.com')));
        $this->storeName = (string) (function_exists('setting') ? setting('store_name', config('app.name', 'ubuyee')) : config('app.name', 'ubuyee'));
    }

    public function setSimulateMode(bool $simulate): self
    {
        $this->simulateMode = $simulate;
        return $this;
    }

    public function isSimulateMode(): bool
    {
        return $this->simulateMode;
    }

    /**
     * Send email with automated template rendering and audit logging.
     *
     * @param string $to Recipient email address
     * @param string|null $recipientName Recipient display name
     * @param string $subject Email subject line
     * @param string $template Template view path relative to resources/views/emails/
     * @param array<string, mixed> $data View payload variables
     * @param array<string, mixed> $options Additional mail options
     * @return bool True if successfully dispatched or simulated; false on failure
     */
    public function sendMail(
        string $to,
        ?string $recipientName,
        string $subject,
        string $template,
        array $data = [],
        array $options = []
    ): bool {
        $to = trim($to);
        if (empty($to) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->emailLogRepo->logEmail(
                $to ?: 'invalid@recipient.com',
                $recipientName,
                $subject,
                $template,
                $data,
                'failed',
                'Invalid recipient email format'
            );
            return false;
        }

        try {
            $storeUrl = (string) (function_exists('config') ? (config('app.url') ?: 'https://ubuyee.abrarhasan.dev') : 'https://ubuyee.abrarhasan.dev');
            if (empty($storeUrl) || str_contains($storeUrl, 'localhost')) {
                $storeUrl = 'https://ubuyee.abrarhasan.dev';
            }
            $supportEmail = (string) (function_exists('setting') ? (setting('email_sender_address') ?: config('mail.from.address', 'contact@abrarhasan.dev')) : config('mail.from.address', 'contact@abrarhasan.dev'));

            // Check for custom store logo for inline CID attachment (100% reliable in Gmail)
            $customLogoSetting = (string) (function_exists('setting') ? setting('site_logo', '') : '');
            $inlineAttachments = $options['inline_attachments'] ?? [];
            $logoCid = null;

            if (!empty($customLogoSetting)) {
                $cleanLogoRel = ltrim($customLogoSetting, '/');
                $localLogoPath = (defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 3)) . '/public/' . $cleanLogoRel;
                if (file_exists($localLogoPath) && is_readable($localLogoPath)) {
                    $ext = strtolower(pathinfo($localLogoPath, PATHINFO_EXTENSION));
                    $mime = match ($ext) {
                        'jpg', 'jpeg' => 'image/jpeg',
                        'png' => 'image/png',
                        'webp' => 'image/webp',
                        'gif' => 'image/gif',
                        'svg' => 'image/svg+xml',
                        default => 'application/octet-stream',
                    };
                    $logoCid = 'store_logo@ubuyee.abrarhasan.dev';
                    $inlineAttachments[] = [
                        'cid'  => $logoCid,
                        'path' => $localLogoPath,
                        'name' => basename($localLogoPath),
                        'mime' => $mime,
                    ];
                    $options['inline_attachments'] = $inlineAttachments;
                }
            }

            // Render template inside master email layout
            $htmlBody = $this->renderTemplate($template, array_merge($data, [
                'recipientName' => $recipientName,
                'recipientEmail' => $to,
                'subject' => $subject,
                'storeName' => $this->storeName,
                'storeUrl' => $storeUrl,
                'supportEmail' => $supportEmail,
                'logoCid' => $logoCid,
            ]));

            if ($this->simulateMode) {
                $this->emailLogRepo->logEmail(
                    $to,
                    $recipientName,
                    $subject,
                    $template,
                    $data,
                    'simulated'
                );
                return true;
            }

            $success = $this->mailer->send($to, $subject, $htmlBody, $options);
            $lastErr = $this->mailer->getLastError();

            $status = $success ? 'sent' : 'failed';
            $this->emailLogRepo->logEmail(
                $to,
                $recipientName,
                $subject,
                $template,
                $data,
                $status,
                $lastErr
            );

            return $success;
        } catch (Throwable $e) {
            error_log("[MailService::sendMail] Fatal error dispatching {$template} to {$to}: " . $e->getMessage());
            $this->emailLogRepo->logEmail(
                $to,
                $recipientName,
                $subject,
                $template,
                $data,
                'failed',
                $e->getMessage()
            );

            // Fault tolerance: Never crash caller on email failure
            return false;
        }
    }

    /**
     * Render email template wrapped in standard email master layout.
     */
    public function renderTemplate(string $template, array $data): string
    {
        $templatePath = ROOT_PATH . '/resources/views/emails/' . ltrim($template, '/') . '.php';
        $layoutPath = ROOT_PATH . '/resources/views/emails/layouts/main.php';

        if (!file_exists($templatePath)) {
            throw new \RuntimeException("Email template not found: {$templatePath}");
        }

        // Render inner template content
        extract($data, EXTR_SKIP);
        ob_start();
        include $templatePath;
        $content = ob_get_clean();

        // Wrap with email layout if layout exists
        if (file_exists($layoutPath)) {
            ob_start();
            include $layoutPath;
            return ob_get_clean();
        }

        return (string) $content;
    }

    // =========================================================================
    // 1. CUSTOMER TEMPLATES (PRD Section 103 & Worklog Page 23)
    // =========================================================================

    /**
     * 1.1 Customer Welcome Email
     */
    public function sendWelcome(string $email, string $name): bool
    {
        $subject = "Welcome to {$this->storeName} — Official Tech Flagships";
        return $this->sendMail($email, $name, $subject, 'customer/welcome', [
            'name' => $name,
            'email' => $email,
        ]);
    }

    /**
     * 1.2 Customer Email Verification
     */
    public function sendEmailVerification(string $email, string $name, string $verificationUrl): bool
    {
        $subject = "Verify Your {$this->storeName} Account";
        return $this->sendMail($email, $name, $subject, 'customer/verify_email', [
            'name' => $name,
            'verificationUrl' => $verificationUrl,
        ]);
    }

    /**
     * 1.3 Customer Order Placed
     */
    public function sendOrderPlaced(array|Order $order, array $orderItems = []): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Order Confirmed: #{$orderNumber} — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/order_placed', [
            'order' => $orderData,
            'orderItems' => $orderItems,
            'orderNumber' => $orderNumber,
        ]);
    }

    /**
     * 1.4 Customer Payment Received
     */
    public function sendPaymentReceived(array|Order $order, float $amount, string $transactionId): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Payment Receipt for Order #{$orderNumber} — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/payment_received', [
            'order' => $orderData,
            'orderNumber' => $orderNumber,
            'amount' => $amount,
            'transactionId' => $transactionId,
        ]);
    }

    /**
     * 1.5 Customer Order Processing
     */
    public function sendOrderProcessing(array|Order $order): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Your Order #{$orderNumber} is Being Prepared — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/order_processing', [
            'order' => $orderData,
            'orderNumber' => $orderNumber,
        ]);
    }

    /**
     * 1.6 Customer Order Shipped
     */
    public function sendOrderShipped(array|Order $order, ?string $trackingNumber = null, ?string $carrier = null): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Your Order #{$orderNumber} Has Shipped! 🚀";
        return $this->sendMail($email, $name, $subject, 'customer/order_shipped', [
            'order' => $orderData,
            'orderNumber' => $orderNumber,
            'trackingNumber' => $trackingNumber,
            'carrier' => $carrier ?? 'Steadfast Express / Dhaka Direct',
        ]);
    }

    /**
     * 1.7 Customer Order Delivered
     */
    public function sendOrderDelivered(array|Order $order): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Delivered: Order #{$orderNumber} — Enjoy Your Flagship Hardware!";
        return $this->sendMail($email, $name, $subject, 'customer/order_delivered', [
            'order' => $orderData,
            'orderNumber' => $orderNumber,
        ]);
    }

    /**
     * 1.8 Customer Order Cancelled
     */
    public function sendOrderCancelled(array|Order $order, ?string $reason = null): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Order Cancelled: #{$orderNumber} — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/order_cancelled', [
            'order' => $orderData,
            'orderNumber' => $orderNumber,
            'reason' => $reason,
        ]);
    }

    /**
     * 1.8 Customer Password Reset
     */
    public function sendPasswordReset(string $email, string $name, string $resetUrl): bool
    {
        $subject = "Password Reset Request — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/password_reset', [
            'name' => $name,
            'resetUrl' => $resetUrl,
        ]);
    }

    /**
     * 1.9 Customer Password Changed Security Notice
     */
    public function sendPasswordChanged(string $email, string $name, array $details = []): bool
    {
        $subject = "Security Alert: Password Changed — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/password_changed', [
            'name' => $name,
            'changedAt' => $details['changed_at'] ?? date('Y-m-d H:i:s T'),
            'ipAddress' => $details['ip_address'] ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'),
            'userAgent' => $details['user_agent'] ?? ($_SERVER['HTTP_USER_AGENT'] ?? 'Web Browser'),
        ]);
    }

    /**
     * 1.10 Customer 6-Digit Email Verification Code (OTP)
     */
    public function sendVerificationCode(string $email, string $name, string $code, int $ttlMinutes = 15): bool
    {
        $subject = "Verify Your {$this->storeName} Account 🛡️ (Code: {$code})";
        $verificationUrl = config('app.url', 'http://localhost') . '/account?verify=1';
        return $this->sendMail($email, $name, $subject, 'customer/verify_email', [
            'name' => $name,
            'code' => $code,
            'ttlMinutes' => $ttlMinutes,
            'verificationUrl' => $verificationUrl,
        ]);
    }

    /**
     * 1.11 3-Day Inactivity Warning (1st Notice)
     */
    public function sendInactivityWarning3d(string $email, string $name, ?string $verificationUrl = null): bool
    {
        $subject = "⚠️ Action Required: Verify Your {$this->storeName} Account (1st Notice)";
        $verificationUrl = $verificationUrl ?? (config('app.url', 'http://localhost') . '/account?verify=1');
        return $this->sendMail($email, $name, $subject, 'customer/inactivity_warning_3d', [
            'name' => $name,
            'verificationUrl' => $verificationUrl,
        ]);
    }

    /**
     * 1.12 7-Day Final Deletion Warning (2nd Notice)
     */
    public function sendInactivityWarning7d(string $email, string $name, ?string $verificationUrl = null): bool
    {
        $subject = "🚨 Final Notice: Your {$this->storeName} Account Scheduled for Deletion";
        $verificationUrl = $verificationUrl ?? (config('app.url', 'http://localhost') . '/account?verify=1');
        return $this->sendMail($email, $name, $subject, 'customer/inactivity_warning_7d', [
            'name' => $name,
            'verificationUrl' => $verificationUrl,
        ]);
    }

    /**
     * 1.13 14-Day Account Removed Notice
     */
    public function sendAccountPurged(string $email, string $name): bool
    {
        $subject = "Your Unverified {$this->storeName} Account Has Been Removed";
        return $this->sendMail($email, $name, $subject, 'customer/account_purged', [
            'name' => $name,
        ]);
    }

    /**
     * 1.14 User-Requested Account Deletion Confirmation
     */
    public function sendAccountDeleted(string $email, string $name): bool
    {
        $subject = "Your {$this->storeName} Account Has Been Deleted - Confidential 🛡️";
        return $this->sendMail($email, $name, $subject, 'customer/account_deleted', [
            'name' => $name,
        ]);
    }

    /**
     * 1.15 Order Confirmed & Itemized Invoice
     */
    public function sendOrderConfirmed(array|Order $order, array $orderItems = []): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Order Confirmed: #{$orderNumber} — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/order_placed', [
            'order' => $orderData,
            'orderItems' => $orderItems,
            'orderNumber' => $orderNumber,
        ]);
    }

    /**
     * 1.16 Return Request Status Update
     */
    public function sendReturnStatus(array|Order $order, string $returnStatus, ?string $resolution = null): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Return Status Update: Order #{$orderNumber} — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/return_status', [
            'order' => $orderData,
            'name' => $name,
            'orderNumber' => $orderNumber,
            'returnStatus' => $returnStatus,
            'resolution' => $resolution,
        ]);
    }

    /**
     * 1.17 Refund Request Status Update
     */
    public function sendRefundStatus(array|Order $order, float $amount, ?string $proofNote = null): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $email = (string) ($orderData['customer_email'] ?? '');
        $name = (string) ($orderData['customer_name'] ?? 'Valued Customer');
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "Refund Disbursed: Order #{$orderNumber} — {$this->storeName} 💳";
        return $this->sendMail($email, $name, $subject, 'customer/refund_status', [
            'order' => $orderData,
            'name' => $name,
            'orderNumber' => $orderNumber,
            'amount' => $amount,
            'proofNote' => $proofNote,
        ]);
    }

    /**
     * 1.18 VIP Lounge Newsletter Welcome Confirmation
     */
    public function sendVipWelcome(string $email, ?string $name = null): bool
    {
        $name = $name ?: 'Valued VIP Member';
        $subject = "💌 Welcome to {$this->storeName} VIP Lounge — Your Exclusive Privileges Await!";
        return $this->sendMail($email, $name, $subject, 'customer/vip_welcome', [
            'name' => $name,
        ]);
    }

    /**
     * 1.19 VIP Subscribers New Product Arrival Drop Alert
     */
    public function sendVipDropAlert(string $email, string $name, array $product): bool
    {
        $productTitle = (string) ($product['title'] ?? 'Flagship Hardware');
        $subject = "🔥 New Exclusive Drop: {$productTitle} — {$this->storeName}";
        return $this->sendMail($email, $name, $subject, 'customer/vip_drop_alert', [
            'name' => $name,
            'product' => $product,
        ]);
    }

    // =========================================================================
    // 2. ADMIN TEMPLATES (PRD Section 103 & Worklog Page 23)
    // =========================================================================

    /**
     * 2.1 Admin New Order Alert
     */
    public function sendAdminNewOrder(array|Order $order, array $orderItems = []): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $orderNumber = (string) ($orderData['order_number'] ?? '');
        $total = (float) ($orderData['total_amount'] ?? 0.0);

        $subject = "⚡ New Order Received: #{$orderNumber} (৳" . number_format($total, 2) . ")";
        return $this->sendMail($this->adminEmail, 'Store Administrator', $subject, 'admin/new_order', [
            'order' => $orderData,
            'orderItems' => $orderItems,
            'orderNumber' => $orderNumber,
        ]);
    }

    /**
     * 2.2 Admin Payment Received Alert
     */
    public function sendAdminPaymentReceived(array|Order $order, float $amount, string $transactionId): bool
    {
        $orderData = $order instanceof Order ? $order->toArray() : $order;
        $orderNumber = (string) ($orderData['order_number'] ?? '');

        $subject = "💰 Payment Verified: #{$orderNumber} (৳" . number_format($amount, 2) . ") via ZiniPay";
        return $this->sendMail($this->adminEmail, 'Store Administrator', $subject, 'admin/payment_received', [
            'order' => $orderData,
            'orderNumber' => $orderNumber,
            'amount' => $amount,
            'transactionId' => $transactionId,
        ]);
    }

    /**
     * 2.3 Admin Low Stock Alert
     */
    public function sendAdminLowStock(array $lowStockProducts): bool
    {
        $count = count($lowStockProducts);
        $subject = "⚠️ Low Stock Warning: {$count} Product" . ($count !== 1 ? 's' : '') . " Need Restocking";
        return $this->sendMail($this->adminEmail, 'Store Administrator', $subject, 'admin/low_stock', [
            'products' => $lowStockProducts,
            'count' => $count,
        ]);
    }
}
