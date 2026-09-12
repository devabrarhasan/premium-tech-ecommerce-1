<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * PaymentGatewayInterface defines the standard contract for payment gateways (PRD Section 116).
 */
interface PaymentGatewayInterface
{
    /**
     * Create an invoice/payment session on the gateway.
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
    public function createInvoice(array $params): array;

    /**
     * Verify a payment transaction/invoice with the gateway.
     *
     * @param string $invoiceId
     * @return array<string, mixed>
     */
    public function verifyPayment(string $invoiceId): array;

    /**
     * Validate an incoming webhook signature.
     *
     * @param string $rawPayload
     * @param string $signature
     * @return bool
     */
    public function validateWebhookSignature(string $rawPayload, string $signature): bool;

    /**
     * Get the unique gateway name identifier (e.g. 'zinipay').
     */
    public function getName(): string;
}
