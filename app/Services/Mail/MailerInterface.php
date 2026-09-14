<?php

declare(strict_types=1);

namespace App\Services\Mail;

interface MailerInterface
{
    /**
     * Send an email to the specified recipient.
     *
     * @param string $to Recipient email address
     * @param string $subject Email subject line
     * @param string $htmlBody HTML content of the email
     * @param array<string, mixed> $options Additional headers or sender options
     * @return bool True if accepted/dispatched, false on error
     */
    public function send(string $to, string $subject, string $htmlBody, array $options = []): bool;

    /**
     * Get last error message if send failed.
     */
    public function getLastError(): ?string;
}
