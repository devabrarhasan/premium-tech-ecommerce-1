<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\Payment;
use App\Repositories\PaymentRepository;
use RuntimeException;
use Throwable;

/**
 * PaymentService coordinates payment workflows between controllers, gateways, and repositories.
 * Complies with PRD Section 115 (Business Logic Layer) & 116 (Payment Service Abstraction).
 */
class PaymentService extends BaseService
{
    protected PaymentRepository $paymentRepo;
    protected PaymentGatewayInterface $gateway;

    public function __construct(
        ?PaymentRepository $paymentRepo = null,
        ?PaymentGatewayInterface $gateway = null
    ) {
        $this->paymentRepo = $paymentRepo ?? new PaymentRepository();
        $this->gateway = $gateway ?? new ZiniPayService();
    }

    public function getGateway(): PaymentGatewayInterface
    {
        return $this->gateway;
    }

    public function setGateway(PaymentGatewayInterface $gateway): self
    {
        $this->gateway = $gateway;
        return $this;
    }

    public function getPaymentRepository(): PaymentRepository
    {
        return $this->paymentRepo;
    }

    /**
     * Initiate payment for an order by generating a gateway invoice and persisting payment record.
     *
     * @param Order|array<string, mixed> $order
     * @return array{
     *     success: bool,
     *     order_id?: int,
     *     order_number?: string,
     *     invoice_id?: string,
     *     payment_url?: string,
     *     payment?: Payment,
     *     gateway?: string,
     *     error?: string
     * }
     */
    public function initiatePayment(Order|array $order): array
    {
        try {
            $orderData = $order instanceof Order ? $order->toArray() : $order;

            $orderId = (int) ($orderData['id'] ?? 0);
            $orderNumber = (string) ($orderData['order_number'] ?? '');
            $totalAmount = (float) ($orderData['total_amount'] ?? 0.00);
            $customerName = (string) ($orderData['customer_name'] ?? '');
            $customerEmail = (string) ($orderData['customer_email'] ?? '');
            $customerPhone = (string) ($orderData['customer_phone'] ?? '');

            if ($orderId <= 0 || $orderNumber === '') {
                return [
                    'success' => false,
                    'error' => 'Invalid order details provided for payment initiation.',
                ];
            }

            if ($totalAmount <= 0) {
                return [
                    'success' => false,
                    'error' => 'Order total amount must be greater than zero.',
                ];
            }

            // 1. Create Invoice on Gateway (ZiniPay)
            $invoiceResult = $this->gateway->createInvoice([
                'amount' => $totalAmount,
                'currency' => 'BDT',
                'order_id' => $orderNumber,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'metadata' => [
                    'order_id' => $orderId,
                    'order_number' => $orderNumber,
                    'platform' => 'Premium Tech E-Commerce',
                ],
            ]);

            if (empty($invoiceResult['success'])) {
                $err = (string) ($invoiceResult['error'] ?? 'Payment gateway was unable to generate an invoice.');
                return [
                    'success' => false,
                    'error' => $err,
                ];
            }

            $invoiceId = (string) ($invoiceResult['invoice_id'] ?? '');
            $paymentUrl = (string) ($invoiceResult['payment_url'] ?? '');

            if ($invoiceId === '' || $paymentUrl === '') {
                return [
                    'success' => false,
                    'error' => 'Incomplete invoice response received from payment gateway.',
                ];
            }

            // 2. Persist Payment Record in Database
            $paymentRecord = $this->paymentRepo->createPaymentRecord(
                $orderId,
                $invoiceId,
                $totalAmount,
                $paymentUrl,
                $invoiceResult['raw_response'] ?? [],
                $this->gateway->getName(),
                $invoiceResult['currency'] ?? 'BDT'
            );

            return [
                'success' => true,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'invoice_id' => $invoiceId,
                'payment_url' => $paymentUrl,
                'payment' => $paymentRecord,
                'gateway' => $this->gateway->getName(),
            ];
        } catch (Throwable $e) {
            error_log("[PaymentService::initiatePayment] Error: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Payment initiation failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Verify payment status using the gateway and update database record.
     */
    public function verifyPayment(string $invoiceId): array
    {
        $invoiceId = trim($invoiceId);
        $payment = $this->paymentRepo->findByInvoiceId($invoiceId);

        if (!$payment) {
            return [
                'success' => false,
                'error' => 'No payment record found matching invoice ' . $invoiceId,
            ];
        }

        $verification = $this->gateway->verifyPayment($invoiceId);

        if (!empty($verification['verified'])) {
            $newStatus = (string) ($verification['status'] ?? 'completed');
            $txnId = !empty($verification['transaction_id']) ? (string) $verification['transaction_id'] : null;

            $this->paymentRepo->updateStatus(
                (int) $payment->id,
                $newStatus,
                $txnId,
                null,
                $verification['raw_response'] ?? null,
                $newStatus === 'completed'
            );

            return [
                'success' => true,
                'verified' => true,
                'status' => $newStatus,
                'transaction_id' => $txnId,
                'payment' => $this->paymentRepo->find((int) $payment->id),
            ];
        }

        return [
            'success' => false,
            'verified' => false,
            'error' => $verification['error'] ?? 'Gateway verification unsuccessful.',
        ];
    }

    /**
     * Get payment by gateway invoice ID.
     */
    public function getPaymentByInvoice(string $invoiceId): ?Payment
    {
        return $this->paymentRepo->findByInvoiceId($invoiceId);
    }

    /**
     * Get the latest payment for a given order ID.
     */
    public function getLatestPaymentForOrder(int $orderId): ?Payment
    {
        return $this->paymentRepo->findByOrderId($orderId);
    }
}
