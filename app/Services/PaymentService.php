<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Core\Database;
use App\Models\Order;
use App\Models\Payment;
use App\Repositories\OrderRepository;
use App\Repositories\PaymentRepository;
use RuntimeException;
use Throwable;

/**
 * PaymentService coordinates payment workflows between controllers, gateways, and repositories.
 * Complies with PRD Sections 60, 61, 115, 116, 146.
 */
class PaymentService extends BaseService
{
    protected PaymentRepository $paymentRepo;
    protected OrderRepository $orderRepo;
    protected PaymentGatewayInterface $gateway;

    public function __construct(
        ?PaymentRepository $paymentRepo = null,
        ?PaymentGatewayInterface $gateway = null,
        ?OrderRepository $orderRepo = null
    ) {
        $this->paymentRepo = $paymentRepo ?? new PaymentRepository();
        $this->gateway = $gateway ?? new ZiniPayService();
        $this->orderRepo = $orderRepo ?? new OrderRepository();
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

    public function getOrderRepository(): OrderRepository
    {
        return $this->orderRepo;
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
     * Handle incoming gateway webhook notification with signature validation and duplicate protection.
     *
     * @param array<string, mixed> $payload
     * @param string $signature
     * @param string $rawBody
     * @return array{
     *     success: bool,
     *     code: int,
     *     message: string,
     *     duplicate?: bool,
     *     order_number?: string,
     *     transaction_id?: string,
     *     invoice_id?: string
     * }
     */
    public function handleWebhook(array $payload, string $signature, string $rawBody = ''): array
    {
        // 1. Signature Verification (PRD Section 61: x-zinipay-signature)
        $bodyToVerify = $rawBody !== '' ? $rawBody : json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (!$this->gateway->validateWebhookSignature((string) $bodyToVerify, $signature)) {
            return [
                'success' => false,
                'code' => 401,
                'message' => 'Invalid webhook signature.',
            ];
        }

        // 2. Extract Data
        $invoiceId = trim((string) ($payload['invoice_id'] ?? $payload['invoice'] ?? ''));
        $transactionId = trim((string) ($payload['transaction_id'] ?? $payload['txn_id'] ?? ''));
        $gatewayStatus = strtolower(trim((string) ($payload['status'] ?? '')));

        if ($invoiceId === '') {
            return [
                'success' => false,
                'code' => 400,
                'message' => 'Missing invoice_id in webhook payload.',
            ];
        }

        // 3. Duplicate Transaction Protection (Idempotency Barrier)
        $payment = $this->paymentRepo->findByInvoiceId($invoiceId);
        if (!$payment) {
            return [
                'success' => false,
                'code' => 404,
                'message' => "Payment record for invoice {$invoiceId} not found.",
            ];
        }

        if ($payment->isCompleted()) {
            return [
                'success' => true,
                'code' => 200,
                'message' => 'Duplicate webhook ignored; transaction already fulfilled.',
                'duplicate' => true,
                'invoice_id' => $invoiceId,
            ];
        }

        if ($transactionId !== '') {
            $existingTxn = $this->paymentRepo->findByTransactionId($transactionId);
            if ($existingTxn && $existingTxn->isCompleted()) {
                return [
                    'success' => true,
                    'code' => 200,
                    'message' => 'Duplicate transaction ID ignored; already processed.',
                    'duplicate' => true,
                    'transaction_id' => $transactionId,
                ];
            }
        }

        // 4. If gateway reports failure or cancellation
        if (in_array($gatewayStatus, ['failed', 'cancelled', 'canceled'], true)) {
            $this->markPaymentFailed($invoiceId, "Gateway reported {$gatewayStatus}");
            return [
                'success' => true,
                'code' => 200,
                'message' => "Payment marked as {$gatewayStatus}.",
            ];
        }

        // 5. Backend Verification & Fulfillment
        return $this->verifyAndFulfillPayment(
            $invoiceId,
            $transactionId !== '' ? $transactionId : null,
            $signature
        );
    }

    /**
     * Actively verify payment with gateway and atomically fulfill the order.
     * Idempotent: safe to invoke from both Webhook and browser Callback redirect.
     *
     * @param string $invoiceId
     * @param string|null $transactionId
     * @param string|null $signature
     * @return array{
     *     success: bool,
     *     code: int,
     *     message: string,
     *     duplicate?: bool,
     *     order_number?: string,
     *     transaction_id?: string,
     *     invoice_id?: string,
     *     status?: string
     * }
     */
    public function verifyAndFulfillPayment(
        string $invoiceId,
        ?string $transactionId = null,
        ?string $signature = null
    ): array {
        $payment = $this->paymentRepo->findByInvoiceId($invoiceId);
        if (!$payment) {
            return [
                'success' => false,
                'code' => 404,
                'message' => "Invoice #{$invoiceId} not found in database.",
            ];
        }

        $order = $this->orderRepo->findById((int) $payment->order_id);
        if (!$order) {
            return [
                'success' => false,
                'code' => 404,
                'message' => "Order for payment #{$payment->id} not found.",
            ];
        }

        $orderNumber = (string) (is_array($order) ? $order['order_number'] : $order->order_number);
        $orderTotal = (float) (is_array($order) ? $order['total_amount'] : $order->total_amount);

        // Idempotency check: if order is already paid or payment completed
        $isOrderPaid = is_array($order) ? in_array($order['payment_status'] ?? '', ['completed', 'paid'], true) : $order->isPaid();
        if ($payment->isCompleted() || $isOrderPaid) {
            return [
                'success' => true,
                'code' => 200,
                'message' => 'Payment already verified and completed.',
                'duplicate' => true,
                'order_number' => $orderNumber,
                'invoice_id' => $invoiceId,
            ];
        }
        if ($payment->isCancelled()) {
            return [
                'success' => false,
                'code' => 400,
                'message' => 'Payment was already cancelled.',
                'status' => 'cancelled',
            ];
        }
        // Check if duplicate transaction ID exists
        if ($transactionId !== null && $transactionId !== '') {
            $existingTxn = $this->paymentRepo->findByTransactionId($transactionId);
            if ($existingTxn && $existingTxn->isCompleted() && (int) $existingTxn->id !== (int) $payment->id) {
                return [
                    'success' => true,
                    'code' => 200,
                    'message' => 'Duplicate transaction already fulfilled.',
                    'duplicate' => true,
                    'order_number' => $orderNumber,
                ];
            }
        }

        // Call Gateway Verification (POST /v1/payment/verify)
        $verification = $this->gateway->verifyPayment($invoiceId, $orderTotal);

        if (empty($verification['verified']) || strtolower((string) ($verification['status'] ?? '')) !== 'completed') {
            $status = strtolower((string) ($verification['status'] ?? 'pending'));
            if ($status === 'failed') {
                $this->markPaymentFailed($invoiceId, $verification['error'] ?? 'Gateway verification indicated payment failure.');
            }
            return [
                'success' => false,
                'code' => 400,
                'message' => $verification['error'] ?? 'Gateway verification did not confirm a completed transaction.',
                'status' => $status,
            ];
        }

        // Verify Amount (PRD Section 61 & 146: Amount mismatch protection)
        $verifiedAmount = isset($verification['amount']) ? (float) $verification['amount'] : null;
        if ($verifiedAmount !== null && $verifiedAmount > 0) {
            if (abs($verifiedAmount - $orderTotal) > 0.05) {
                $this->markPaymentFailed($invoiceId, "Amount mismatch: order requires ৳{$orderTotal}, gateway received ৳{$verifiedAmount}");
                return [
                    'success' => false,
                    'code' => 400,
                    'message' => "Amount mismatch: order total is ৳{$orderTotal}, but gateway received ৳{$verifiedAmount}.",
                ];
            }
        }

        // Resolve Transaction ID
        $resolvedTxnId = $transactionId
            ?? (!empty($verification['transaction_id']) ? (string) $verification['transaction_id'] : ('TXN-' . strtoupper(substr(md5($invoiceId), 0, 10))));

        // Atomic Fulfillment: Order Paid + Stock Deduction + History Log
        $fulfilled = $this->fulfillPayment(
            $payment,
            $order,
            $resolvedTxnId,
            $signature,
            $verification['raw_response'] ?? null
        );

        if ($fulfilled) {
            return [
                'success' => true,
                'code' => 200,
                'message' => 'Payment verified, order confirmed, and stock deducted successfully.',
                'order_number' => $orderNumber,
                'transaction_id' => $resolvedTxnId,
                'invoice_id' => $invoiceId,
            ];
        }

        return [
            'success' => false,
            'code' => 500,
            'message' => 'Database transaction failed while fulfilling verified order.',
        ];
    }

    /**
     * Atomically fulfill an order upon confirmed payment.
     * Transitions payment status to 'completed', order to 'confirmed',
     * deducts stock for all line items, and generates inventory logs.
     *
     * @param Payment $payment
     * @param array<string, mixed>|Order $order
     * @param string $transactionId
     * @param string|null $signature
     * @param array<string, mixed>|null $rawPayload
     * @return bool
     */
    public function fulfillPayment(
        Payment $payment,
        array|Order $order,
        string $transactionId,
        ?string $signature = null,
        ?array $rawPayload = null
    ): bool {
        $db = Database::getConnection();

        try {
            $db->beginTransaction();

            $orderData = $order instanceof Order ? $order->toArray() : $order;
            $orderId = (int) ($orderData['id'] ?? $payment->order_id);
            $orderNumber = (string) ($orderData['order_number'] ?? '');

            // 1. Update Payment Record to Completed
            $this->paymentRepo->updateStatus(
                (int) $payment->id,
                'completed',
                $transactionId,
                $signature,
                $rawPayload,
                true // markVerified = true
            );

            // 2. Update Order Record to Paid & Confirmed
            $this->orderRepo->markOrderPaid($orderId, $transactionId);

            // 3. Deduct Stock for all items in this order
            $items = $this->orderRepo->getOrderItems($orderId);
            foreach ($items as $item) {
                $qty = (int) ($item['quantity'] ?? 1);
                $prodId = (int) ($item['product_id'] ?? 0);
                $varId = !empty($item['variant_id']) ? (int) $item['variant_id'] : null;

                if ($prodId > 0 && $qty > 0) {
                    $this->orderRepo->deductStock($db, $prodId, $varId, $qty, $orderId, $orderNumber);
                }
            }

            $db->commit();

            // Dispatch Payment Received Notifications to Customer & Admin (PRD Section 103)
            try {
                $amount = (float) ($payment->amount ?? ($orderData['total_amount'] ?? 0.0));
                $mailService = new \App\Services\Mail\MailService();
                $mailService->sendPaymentReceived($orderData, $amount, $transactionId);
                $mailService->sendAdminPaymentReceived($orderData, $amount, $transactionId);

                // Dispatch Activity Notification to Admin Notifications Center (Payment tab)
                $notifRepo = new \App\Repositories\NotificationRepository($db);
                $customerName = (string) ($orderData['customer_name'] ?? 'Customer');
                $notifRepo->createNotification(
                    null,
                    'payment',
                    'Payment Received',
                    "Payment received from {$customerName} for Order #{$orderNumber} (৳" . number_format($amount, 2) . ").",
                    "/admin/orders?status=confirmed&payment_status=completed"
                );
            } catch (Throwable $mailErr) {
                // Non-blocking
            }

            return true;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log("[PaymentService::fulfillPayment] Transaction failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark a payment and order as failed/unsuccessful without deducting stock.
     */
    public function markPaymentFailed(string $invoiceId, string $reason = ''): bool
    {
        $payment = $this->paymentRepo->findByInvoiceId($invoiceId);
        if (!$payment) {
            return false;
        }

        $this->paymentRepo->updateStatus((int) $payment->id, 'failed');

        if ($payment->order_id) {
            $this->orderRepo->markOrderPaymentFailed((int) $payment->order_id, $reason ?: 'Payment gateway reported incomplete or failed');
        }

        return true;
    }

    /**
     * Verify payment status using the gateway and update database record.
     */
    public function verifyPayment(string $invoiceId): array
    {
        return $this->verifyAndFulfillPayment($invoiceId);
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
