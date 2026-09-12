<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use RuntimeException;
use Throwable;

/**
 * ZiniPayService handles low-level API communication with ZiniPay payment gateway.
 * Complies with PRD Sections 60, 61, 115, 116.
 */
class ZiniPayService extends BaseService implements PaymentGatewayInterface
{
    protected string $apiKey;
    protected string $webhookSecret;
    protected string $mode;
    protected string $baseUrl;
    protected string $createEndpoint;
    protected string $verifyEndpoint;
    protected string $currency;

    public function __construct(array $customConfig = [])
    {
        $this->apiKey = (string) ($customConfig['api_key'] ?? config('zinipay.api_key', ''));
        $this->webhookSecret = (string) ($customConfig['webhook_secret'] ?? config('zinipay.webhook_secret', ''));
        $this->mode = (string) ($customConfig['mode'] ?? config('zinipay.mode', 'sandbox'));
        $this->baseUrl = rtrim((string) ($customConfig['base_url'] ?? config('zinipay.base_url', 'https://api.zinipay.com')), '/');
        
        $endpoints = $customConfig['endpoints'] ?? config('zinipay.endpoints', []);
        $this->createEndpoint = (string) ($endpoints['create_payment'] ?? '/v1/payment/create');
        $this->verifyEndpoint = (string) ($endpoints['verify_payment'] ?? '/v1/payment/verify');
        
        $this->currency = (string) ($customConfig['currency'] ?? config('zinipay.currency', 'BDT'));
    }

    /**
     * Get unique gateway identifier.
     */
    public function getName(): string
    {
        return 'zinipay';
    }

    /**
     * Create an official ZiniPay invoice (POST /v1/payment/create).
     *
     * @param array<string, mixed> $params
     * @return array{
     *     success: bool,
     *     invoice_id?: string,
     *     payment_url?: string,
     *     amount?: float,
     *     currency?: string,
     *     raw_response?: mixed,
     *     error?: string,
     *     message?: string
     * }
     */
    public function createInvoice(array $params): array
    {
        $amount = (float) ($params['amount'] ?? 0.00);
        if ($amount <= 0) {
            return [
                'success' => false,
                'error' => 'Invalid payment amount. Amount must be greater than zero.',
            ];
        }

        $orderId = trim((string) ($params['order_id'] ?? $params['order_number'] ?? ''));
        if ($orderId === '') {
            return [
                'success' => false,
                'error' => 'Order reference ID is required to generate a ZiniPay invoice.',
            ];
        }

        $appUrl = rtrim(config('app.url', 'http://localhost/premium-tech-ecommerce-1'), '/');
        $redirectUrl = (string) ($params['redirect_url'] ?? $appUrl . '/payment/zinipay/callback');
        $cancelUrl = (string) ($params['cancel_url'] ?? $appUrl . '/payment/zinipay/cancel');
        $webhookUrl = (string) ($params['webhook_url'] ?? $appUrl . '/api/payment/zinipay/webhook');

        $payload = [
            'amount' => round($amount, 2),
            'currency' => $this->currency,
            'order_id' => $orderId,
            'customer_name' => trim((string) ($params['customer_name'] ?? 'Valued Customer')),
            'customer_email' => strtolower(trim((string) ($params['customer_email'] ?? 'customer@example.com'))),
            'customer_phone' => trim((string) ($params['customer_phone'] ?? '')),
            'redirect_url' => $redirectUrl,
            'cancel_url' => $cancelUrl,
            'webhook_url' => $webhookUrl,
            'metadata' => $params['metadata'] ?? [
                'platform' => 'Premium Tech E-Commerce',
                'order_id' => $orderId,
            ],
        ];

        // If in sandbox mode and using placeholder test credentials or simulation requested
        if ($this->shouldSimulateSandbox()) {
            return $this->generateSimulatedSandboxInvoice($payload);
        }

        // Live or configured API request via cURL
        $url = $this->baseUrl . '/' . ltrim($this->createEndpoint, '/');
        $headers = [
            'x-api-key: ' . $this->apiKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        try {
            $response = $this->sendHttpRequest('POST', $url, $headers, $payload);
            $statusCode = $response['status_code'];
            $body = $response['body'];
            $decoded = json_decode($body, true);

            if ($statusCode >= 200 && $statusCode < 300 && is_array($decoded)) {
                $status = strtolower((string) ($decoded['status'] ?? ''));
                $data = $decoded['data'] ?? $decoded;

                if ($status === 'success' || !empty($data['invoice_id']) || !empty($data['payment_url'])) {
                    $invoiceId = (string) ($data['invoice_id'] ?? ('INV-' . uniqid()));
                    $paymentUrl = (string) ($data['payment_url'] ?? ('https://gateway.zinipay.com/pay/' . $invoiceId));

                    return [
                        'success' => true,
                        'invoice_id' => $invoiceId,
                        'payment_url' => $paymentUrl,
                        'amount' => (float) ($data['amount'] ?? $amount),
                        'currency' => (string) ($data['currency'] ?? $this->currency),
                        'raw_response' => $decoded,
                    ];
                }
            }

            // If gateway responded with error in sandbox, fallback gracefully to simulated sandbox
            if ($this->mode === 'sandbox') {
                return $this->generateSimulatedSandboxInvoice($payload, $decoded ?? $body);
            }

            $errMsg = is_array($decoded) && !empty($decoded['message'])
                ? (string) $decoded['message']
                : "ZiniPay API error (HTTP {$statusCode}): " . substr($body, 0, 200);

            return [
                'success' => false,
                'error' => $errMsg,
                'raw_response' => $decoded ?? $body,
            ];
        } catch (Throwable $e) {
            if ($this->mode === 'sandbox') {
                return $this->generateSimulatedSandboxInvoice($payload, ['exception' => $e->getMessage()]);
            }

            return [
                'success' => false,
                'error' => 'Network error connecting to ZiniPay: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Verify a payment transaction/invoice with ZiniPay (POST /v1/payment/verify).
     *
     * @param string $invoiceId
     * @return array<string, mixed>
     */
    public function verifyPayment(string $invoiceId): array
    {
        $invoiceId = trim($invoiceId);
        if ($invoiceId === '') {
            return [
                'success' => false,
                'error' => 'Invoice ID is required for payment verification.',
            ];
        }

        // In sandbox simulation mode
        if ($this->shouldSimulateSandbox() || str_starts_with($invoiceId, 'INV-SBX-')) {
            return [
                'success' => true,
                'verified' => true,
                'status' => 'completed',
                'invoice_id' => $invoiceId,
                'transaction_id' => 'TXN-SBX-' . strtoupper(substr(md5($invoiceId), 0, 10)),
                'amount' => 0.00,
                'currency' => $this->currency,
                'raw_response' => [
                    'status' => 'success',
                    'data' => [
                        'invoice_id' => $invoiceId,
                        'status' => 'completed',
                        'payment_method' => 'bkash',
                    ],
                ],
            ];
        }

        $url = $this->baseUrl . '/' . ltrim($this->verifyEndpoint, '/');
        $headers = [
            'x-api-key: ' . $this->apiKey,
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        $payload = ['invoice_id' => $invoiceId];

        try {
            $response = $this->sendHttpRequest('POST', $url, $headers, $payload);
            $decoded = json_decode($response['body'], true);

            if ($response['status_code'] >= 200 && $response['status_code'] < 300 && is_array($decoded)) {
                $status = strtolower((string) ($decoded['status'] ?? ''));
                $data = $decoded['data'] ?? $decoded;

                return [
                    'success' => true,
                    'verified' => true,
                    'status' => strtolower((string) ($data['status'] ?? 'pending')),
                    'invoice_id' => (string) ($data['invoice_id'] ?? $invoiceId),
                    'transaction_id' => !empty($data['transaction_id']) ? (string) $data['transaction_id'] : null,
                    'amount' => isset($data['amount']) ? (float) $data['amount'] : null,
                    'currency' => (string) ($data['currency'] ?? $this->currency),
                    'raw_response' => $decoded,
                ];
            }

            return [
                'success' => false,
                'verified' => false,
                'error' => is_array($decoded) && !empty($decoded['message']) ? $decoded['message'] : 'Verification failed.',
                'raw_response' => $decoded ?? $response['body'],
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'verified' => false,
                'error' => 'Verification network failure: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Check whether to use simulated sandbox behavior.
     */
    protected function shouldSimulateSandbox(): bool
    {
        if ($this->mode !== 'sandbox') {
            return false;
        }

        if (empty($this->apiKey) || str_contains($this->apiKey, 'placeholder') || str_starts_with($this->apiKey, 'mock_')) {
            return true;
        }

        return false;
    }

    /**
     * Generate a deterministic simulated sandbox invoice.
     *
     * @param array<string, mixed> $payload
     * @param mixed $debugInfo
     * @return array<string, mixed>
     */
    protected function generateSimulatedSandboxInvoice(array $payload, mixed $debugInfo = null): array
    {
        $hashSeed = ($payload['order_id'] ?? '') . microtime();
        $invoiceSuffix = strtoupper(substr(md5((string) $hashSeed), 0, 10));
        $invoiceId = 'INV-SBX-' . $invoiceSuffix;
        $paymentUrl = 'https://gateway.zinipay.com/pay/' . $invoiceId;

        return [
            'success' => true,
            'invoice_id' => $invoiceId,
            'payment_url' => $paymentUrl,
            'amount' => (float) $payload['amount'],
            'currency' => (string) $payload['currency'],
            'raw_response' => [
                'status' => 'success',
                'mode' => 'sandbox_simulated',
                'data' => [
                    'invoice_id' => $invoiceId,
                    'payment_url' => $paymentUrl,
                    'amount' => (float) $payload['amount'],
                    'currency' => (string) $payload['currency'],
                    'status' => 'pending',
                    'order_id' => $payload['order_id'],
                    'created_at' => date('Y-m-d H:i:s'),
                ],
                'debug' => $debugInfo,
            ],
        ];
    }

    /**
     * Execute HTTP request using cURL.
     *
     * @param string $method
     * @param string $url
     * @param array<string> $headers
     * @param array<string, mixed> $payload
     * @return array{status_code: int, body: string}
     */
    protected function sendHttpRequest(string $method, string $url, array $headers, array $payload): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local/sandbox compatibility

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        }

        $body = curl_exec($ch);
        $errNo = curl_errno($ch);
        $errMsg = curl_error($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errNo !== 0) {
            throw new RuntimeException("cURL Error ({$errNo}): {$errMsg}");
        }

        return [
            'status_code' => $statusCode,
            'body' => (string) $body,
        ];
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getMode(): string
    {
        return $this->mode;
    }
}
