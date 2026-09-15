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
        $name    = trim((string) ($request->input('name') ?? ''));
        $email   = trim((string) ($request->input('email') ?? ''));
        $subject = trim((string) ($request->input('subject') ?? ''));
        $message = trim((string) ($request->input('message') ?? ''));

        // Validation
        $errors = [];
        if (strlen($name) < 2) {
            $errors[] = 'Your name must be at least 2 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($subject) < 3) {
            $errors[] = 'Please enter a subject (min. 3 characters).';
        }
        if (strlen($message) < 10) {
            $errors[] = 'Please enter a message (min. 10 characters).';
        }

        if (!empty($errors)) {
            Session::flash('contact_error', implode(' ', $errors));
            Session::flash('contact_old', [
                'name'    => $name,
                'email'   => $email,
                'subject' => $subject,
                'message' => $message,
            ]);
            return $this->redirect('/contact');
        }

        // Attempt to send email if mailer is configured
        $sent = false;
        try {
            $adminEmail = setting('email.sender_email', config('mail.from_address', ''));
            if (!empty($adminEmail) && function_exists('mailer')) {
                $body  = "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
                $body .= "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
                $body .= "<p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>";
                $body .= "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>";

                mailer()->send($adminEmail, 'Contact Form: ' . $subject, $body);
                $sent = true;
            }
        } catch (\Throwable $e) {
            // Non-blocking — form still "succeeds" even if email fails
            error_log('[Contact Form] Mail send failed: ' . $e->getMessage());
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
