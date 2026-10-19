<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

/**
 * Static Page Controller
 * Step 46 — PRD Route Map §150: /about, /contact, /privacy, /terms, /shipping, /returns, /warranty
 *
 * Handles all static informational pages. Contact form POSTs send a flash
 * notification; actual email delivery is wired via the mailer service
 * (PHPMailer/SMTP) configured in admin settings.
 */
class StaticPageController extends Controller
{
    // -------------------------------------------------------------------------
    // About
    // -------------------------------------------------------------------------

    public function about(Request $request): Response
    {
        return $this->view('customer/static/about', [
            'pageTitle'   => 'About Us — ' . config('app.name', 'TechStore'),
            'metaDesc'    => 'Learn about ' . config('app.name', 'TechStore') . ' — Bangladesh\'s premium tech e-commerce platform for flagship devices, laptops, smartphones, and audio gear.',
            'breadcrumbs' => [
                ['name' => 'Home',     'url' => '/'],
                ['name' => 'About Us', 'url' => null],
            ],
        ], 'layouts/main');
    }

    // -------------------------------------------------------------------------
    // Contact
    // -------------------------------------------------------------------------

    public function contact(Request $request): Response
    {
        return $this->view('customer/static/contact', [
            'pageTitle'   => 'Contact Us — ' . config('app.name', 'TechStore'),
            'metaDesc'    => 'Get in touch with ' . config('app.name', 'TechStore') . '. We\'re available via WhatsApp, email, and our contact form.',
            'success'     => Session::getFlash('contact_success'),
            'error'       => Session::getFlash('contact_error'),
            'old'         => Session::getFlash('contact_old', []),
            'breadcrumbs' => [
                ['name' => 'Home',       'url' => '/'],
                ['name' => 'Contact Us', 'url' => null],
            ],
        ], 'layouts/main');
    }

    public function submitContact(Request $request): Response
    {
        $isJson = $request->isAjax() || $request->isJson() || str_contains($request->header('Accept', ''), 'application/json');

        // Honeypot anti-spam check (hidden field to trap bots silently)
        if (!empty($request->input('website_hp_check'))) {
            if ($isJson) {
                return $this->json(['success' => true, 'message' => 'Thank you! Your inquiry has been received.']);
            }
            Session::flash('contact_success', true);
            return $this->redirect('/contact');
        }

        $name    = trim((string) ($request->input('name') ?? ''));
        $email   = trim((string) ($request->input('email') ?? ''));
        $phone   = trim((string) ($request->input('phone') ?? ''));
        $topic   = trim((string) ($request->input('topic') ?? $request->input('subject') ?? ''));
        $subject = trim((string) ($request->input('subject') ?? ''));
        $message = trim((string) ($request->input('message') ?? ''));

        if (empty($subject) && !empty($topic)) {
            $subject = $topic;
        }

        // Production-Grade Validation
        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Please enter your full name (min. 2 characters).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (!empty($phone) && !preg_match('/^[0-9+\s\-()]{7,20}$/', $phone)) {
            $errors['phone'] = 'Please enter a valid phone number (e.g. +88017XXXXXXXX).';
        }
        if (mb_strlen($subject) < 2) {
            $errors['subject'] = 'Please select a topic or enter a subject.';
        }
        if (mb_strlen($message) < 8) {
            $errors['message'] = 'Please provide details in your message (min. 8 characters).';
        }

        if (!empty($errors)) {
            if ($isJson) {
                return $this->json([
                    'success' => false,
                    'errors'  => $errors,
                    'message' => implode(' ', array_values($errors))
                ], 422);
            }
            Session::flash('contact_error', implode(' ', array_values($errors)));
            Session::flash('contact_old', [
                'name'    => $name,
                'email'   => $email,
                'phone'   => $phone,
                'topic'   => $topic,
                'subject' => $subject,
                'message' => $message,
            ]);
            return $this->redirect('/contact');
        }

        // 1. Persistent Storage in database (contact_messages table)
        try {
            $db = \App\Core\Database::getInstance()->getConnection();
            $stmt = $db->prepare("INSERT INTO `contact_messages` (`name`, `email`, `phone`, `topic`, `subject`, `message`, `ip_address`, `user_agent`, `status`) VALUES (:name, :email, :phone, :topic, :subject, :message, :ip, :ua, 'unread')");
            $stmt->execute([
                'name'    => $name,
                'email'   => $email,
                'phone'   => !empty($phone) ? $phone : null,
                'topic'   => !empty($topic) ? $topic : 'General Inquiry',
                'subject' => $subject,
                'message' => $message,
                'ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
                'ua'      => mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
            ]);

            // 2. In-App Notification record for Store Administration
            try {
                $nStmt = $db->prepare("INSERT INTO `notifications` (`user_id`, `type`, `title`, `message`, `link`, `is_read`) VALUES (NULL, 'contact_message', :title, :msg, '/admin/contact-messages', 0)");
                $nStmt->execute([
                    'title' => "Inquiry from {$name}: " . mb_substr($subject, 0, 80),
                    'msg'   => "Email: {$email}" . (!empty($phone) ? " | Phone: {$phone}" : "") . " — " . mb_substr($message, 0, 180),
                ]);
            } catch (\Throwable $ne) {
                // Non-blocking notification fallback
            }
        } catch (\Throwable $e) {
            error_log('[Contact DB Insert Error] ' . $e->getMessage());
        }

        // 3. Email Delivery via Mailer Service
        try {
            $adminEmail = setting('store_email', setting('email.sender_email', config('mail.admin_address', 'contact@abrarhasan.dev')));
            if (!empty($adminEmail) && function_exists('mailer')) {
                $body  = "<div style='font-family: -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif; line-height: 1.6; color: #1e293b; max-width: 600px; margin: 0 auto; padding: 24px; border: 1px solid #e2e8f0; border-radius: 12px;'>";
                $body .= "<div style='background: #fff7ed; border-left: 4px solid #ea580c; padding: 12px 16px; margin-bottom: 20px;'>";
                $body .= "<h2 style='color: #ea580c; margin: 0 0 4px; font-size: 18px;'>New Storefront Inquiry</h2>";
                $body .= "<p style='margin: 0; color: #64748b; font-size: 13px;'>Received via Contact Us Page</p>";
                $body .= "</div>";
                $body .= "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
                $body .= "<p><strong>Email:</strong> <a href='mailto:" . htmlspecialchars($email) . "' style='color: #ea580c;'>" . htmlspecialchars($email) . "</a></p>";
                if (!empty($phone)) {
                    $body .= "<p><strong>Phone:</strong> <a href='tel:" . htmlspecialchars($phone) . "'>" . htmlspecialchars($phone) . "</a></p>";
                }
                $body .= "<p><strong>Topic / Subject:</strong> " . htmlspecialchars($subject) . "</p>";
                $body .= "<p><strong>Message:</strong></p>";
                $body .= "<div style='background: #f8fafc; border: 1px solid #edf2f7; border-radius: 8px; padding: 16px; color: #334155; margin-bottom: 20px; font-size: 14px;'>" . nl2br(htmlspecialchars($message)) . "</div>";
                $body .= "<p style='font-size: 12px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 12px;'>Submitted from IP: " . htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . " at " . date('Y-m-d H:i:s') . "</p>";
                $body .= "</div>";

                mailer()->send($adminEmail, "Store Inquiry: [{$subject}] from {$name}", $body);
            }
        } catch (\Throwable $e) {
            error_log('[Contact Form] Mail send failed: ' . $e->getMessage());
        }

        if ($isJson) {
            return $this->json([
                'success' => true,
                'message' => 'Thank you! Your message has been received. Our hardware specialists will get back to you within 30 minutes.'
            ]);
        }

        Session::flash('contact_success', true);
        return $this->redirect('/contact');
    }

    // -------------------------------------------------------------------------
    // Privacy Policy
    // -------------------------------------------------------------------------

    public function privacy(Request $request): Response
    {
        return $this->view('customer/static/privacy', [
            'pageTitle'   => 'Privacy Policy — ' . config('app.name', 'TechStore'),
            'metaDesc'    => 'Read our Privacy Policy to understand how we collect, use, and protect your personal data.',
            'updatedAt'   => '1 September 2025',
            'breadcrumbs' => [
                ['name' => 'Home',           'url' => '/'],
                ['name' => 'Privacy Policy', 'url' => null],
            ],
        ], 'layouts/main');
    }

    // -------------------------------------------------------------------------
    // Terms of Service
    // -------------------------------------------------------------------------

    public function terms(Request $request): Response
    {
        return $this->view('customer/static/terms', [
            'pageTitle'   => 'Terms of Service — ' . config('app.name', 'TechStore'),
            'metaDesc'    => 'Read our Terms of Service before placing orders on ' . config('app.name', 'TechStore') . '.',
            'updatedAt'   => '1 September 2025',
            'breadcrumbs' => [
                ['name' => 'Home',             'url' => '/'],
                ['name' => 'Terms of Service', 'url' => null],
            ],
        ], 'layouts/main');
    }

    // -------------------------------------------------------------------------
    // Shipping Policy
    // -------------------------------------------------------------------------

    public function shipping(Request $request): Response
    {
        return $this->view('customer/static/shipping', [
            'pageTitle'   => 'Shipping & Delivery — ' . config('app.name', 'TechStore'),
            'metaDesc'    => 'Learn about our shipping zones, delivery rates, and estimated delivery times across Bangladesh.',
            'breadcrumbs' => [
                ['name' => 'Home',                'url' => '/'],
                ['name' => 'Shipping & Delivery', 'url' => null],
            ],
        ], 'layouts/main');
    }

    // -------------------------------------------------------------------------
    // Returns Policy
    // -------------------------------------------------------------------------

    public function returns(Request $request): Response
    {
        return $this->view('customer/static/returns', [
            'pageTitle'   => 'Returns & Replacement — ' . config('app.name', 'TechStore'),
            'metaDesc'    => 'Understand our 7-day replacement policy, eligible products, and how to initiate a return.',
            'breadcrumbs' => [
                ['name' => 'Home',                   'url' => '/'],
                ['name' => 'Returns & Replacement',  'url' => null],
            ],
        ], 'layouts/main');
    }

    // -------------------------------------------------------------------------
    // Warranty Policy
    // -------------------------------------------------------------------------

    public function warranty(Request $request): Response
    {
        return $this->view('customer/static/warranty', [
            'pageTitle'   => 'Warranty Policy — ' . config('app.name', 'TechStore'),
            'metaDesc'    => 'All products sold by ' . config('app.name', 'TechStore') . ' carry official manufacturer warranty. Learn how to claim yours.',
            'breadcrumbs' => [
                ['name' => 'Home',             'url' => '/'],
                ['name' => 'Warranty Policy',  'url' => null],
            ],
        ], 'layouts/main');
    }
}
