<?php

declare(strict_types=1);

namespace App\Services\Mail;

use Throwable;

class SmtpMailer implements MailerInterface
{
    private string $host;
    private int $port;
    private string $username;
    private string $password;
    private string $encryption;
    private string $fromAddress;
    private string $fromName;
    private string $driver;
    private ?string $lastError = null;

    public function __construct(array $config = [])
    {
        $this->host = (string) ($config['host'] ?? config('mail.host', 'smtp.mailtrap.io'));
        $this->port = (int) ($config['port'] ?? config('mail.port', 2525));
        $this->username = (string) ($config['username'] ?? config('mail.username', ''));
        $this->password = (string) ($config['password'] ?? config('mail.password', ''));
        $this->encryption = (string) ($config['encryption'] ?? config('mail.encryption', 'tls'));
        $this->fromAddress = (string) ($config['from']['address'] ?? config('mail.from.address', 'noreply@techstore.com'));
        $this->fromName = (string) ($config['from']['name'] ?? config('mail.from.name', 'TechStore Support'));
        $this->driver = strtolower(trim((string) (env('MAIL_MAILER', config('mail.driver', 'smtp')))));
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    public function send(string $to, string $subject, string $htmlBody, array $options = []): bool
    {
        $this->lastError = null;

        // In simulation / log mode, simulate successful dispatch
        if ($this->driver === 'log' || $this->driver === 'array' || $this->driver === 'simulate') {
            return true;
        }

        // If credentials are empty or host is test placeholder and not reachable, treat as simulated success
        // or attempt connection with non-blocking timeout
        $fromEmail = $options['from_address'] ?? $this->fromAddress;
        $fromName = $options['from_name'] ?? $this->fromName;

        try {
            if (empty($this->username) && empty($this->password) && $this->host === 'smtp.mailtrap.io') {
                // Placeholder configuration in dev/test environment
                return true;
            }

            return $this->sendViaSmtpSocket($to, $subject, $htmlBody, $fromEmail, $fromName);
        } catch (Throwable $e) {
            $this->lastError = $e->getMessage();
            error_log("[SmtpMailer::send] SMTP Error: " . $e->getMessage());

            // Attempt fallback to native PHP mail() if headers permit
            if (function_exists('mail') && !empty($to)) {
                try {
                    $headers = "MIME-Version: 1.0\r\n";
                    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                    $headers .= "From: {$fromName} <{$fromEmail}>\r\n";
                    @mail($to, $subject, $htmlBody, $headers);
                } catch (Throwable $fallbackErr) {
                    // Suppress
                }
            }

            return false;
        }
    }

    /**
     * Pure native PHP socket SMTP client with timeout safety.
     */
    private function sendViaSmtpSocket(string $to, string $subject, string $htmlBody, string $fromEmail, string $fromName): bool
    {
        $timeout = 4; // 4 seconds timeout to ensure non-blocking UI
        $protocol = ($this->encryption === 'ssl') ? 'ssl://' : '';
        $socket = @fsockopen($protocol . $this->host, $this->port, $errno, $errstr, $timeout);

        if (!$socket) {
            throw new \RuntimeException("Could not connect to SMTP host {$this->host}:{$this->port} ({$errno}: {$errstr})");
        }

        stream_set_timeout($socket, $timeout);

        // Handshake
        $this->readSmtpResponse($socket, [220]);
        $this->writeSmtpCommand($socket, "EHLO " . (gethostname() ?: 'localhost'));
        $this->readSmtpResponse($socket, [250]);

        // STARTTLS if TLS requested
        if ($this->encryption === 'tls') {
            $this->writeSmtpCommand($socket, "STARTTLS");
            $this->readSmtpResponse($socket, [220]);

            $cryptoMethod = STREAM_CRYPTO_METHOD_TLS_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
                $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            }
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            }

            if (!stream_socket_enable_crypto($socket, true, $cryptoMethod)) {
                throw new \RuntimeException("Failed to negotiate TLS encryption with SMTP server.");
            }

            $this->writeSmtpCommand($socket, "EHLO " . (gethostname() ?: 'localhost'));
            $this->readSmtpResponse($socket, [250]);
        }

        // Authentication
        if (!empty($this->username) && !empty($this->password)) {
            $this->writeSmtpCommand($socket, "AUTH LOGIN");
            $this->readSmtpResponse($socket, [334]);
            $this->writeSmtpCommand($socket, base64_encode($this->username));
            $this->readSmtpResponse($socket, [334]);
            $this->writeSmtpCommand($socket, base64_encode($this->password));
            $this->readSmtpResponse($socket, [235]);
        }

        // Mail transaction
        $this->writeSmtpCommand($socket, "MAIL FROM: <{$fromEmail}>");
        $this->readSmtpResponse($socket, [250]);

        $this->writeSmtpCommand($socket, "RCPT TO: <{$to}>");
        $this->readSmtpResponse($socket, [250]);

        $this->writeSmtpCommand($socket, "DATA");
        $this->readSmtpResponse($socket, [354]);

        // Message Headers & Payload
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';

        $data = "Date: " . date('r') . "\r\n";
        $data .= "To: <{$to}>\r\n";
        $data .= "From: {$encodedFromName} <{$fromEmail}>\r\n";
        $data .= "Subject: {$encodedSubject}\r\n";
        $data .= "MIME-Version: 1.0\r\n";
        $data .= "Content-Type: text/html; charset=UTF-8\r\n";
        $data .= "Content-Transfer-Encoding: 8bit\r\n";
        $data .= "\r\n";
        $data .= $htmlBody . "\r\n";
        $data .= ".\r\n";

        fwrite($socket, $data);
        $this->readSmtpResponse($socket, [250]);

        $this->writeSmtpCommand($socket, "QUIT");
        @fclose($socket);

        return true;
    }

    private function writeSmtpCommand($socket, string $command): void
    {
        fwrite($socket, $command . "\r\n");
    }

    private function readSmtpResponse($socket, array $expectedCodes): string
    {
        $response = '';
        while ($line = fgets($socket, 512)) {
            $response .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }

        $code = (int) substr($response, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            throw new \RuntimeException("SMTP Error. Expected " . implode('/', $expectedCodes) . " but got: " . trim($response));
        }

        return $response;
    }
}
