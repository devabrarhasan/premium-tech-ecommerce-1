<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Payment;
use PDO;
use RuntimeException;

/**
 * PaymentRepository manages database persistence for payments.
 */
class PaymentRepository extends BaseRepository
{
    protected string $table = 'payments';
    protected string $primaryKey = 'id';
    protected ?string $modelClass = Payment::class;

    /**
     * Create a new payment record for an order.
     *
     * @param int $orderId
     * @param string $invoiceId
     * @param float $amount
     * @param string $paymentUrl
     * @param array<string, mixed> $rawPayload
     * @param string $gateway
     * @param string $currency
     * @return Payment
     */
    public function createPaymentRecord(
        int $orderId,
        string $invoiceId,
        float $amount,
        string $paymentUrl,
        array $rawPayload = [],
        string $gateway = 'zinipay',
        string $currency = 'BDT'
    ): Payment {
        $db = $this->getConnection();

        $stmt = $db->prepare("
            INSERT INTO `payments` (
                `order_id`, `gateway`, `invoice_id`, `amount`, `currency`,
                `status`, `payment_url`, `raw_payload`, `created_at`, `updated_at`
            ) VALUES (
                :order_id, :gateway, :invoice_id, :amount, :currency,
                'pending', :payment_url, :raw_payload, NOW(), NOW()
            )
        ");

        $stmt->execute([
            'order_id' => $orderId,
            'gateway' => $gateway,
            'invoice_id' => $invoiceId,
            'amount' => round($amount, 2),
            'currency' => $currency,
            'payment_url' => $paymentUrl,
            'raw_payload' => !empty($rawPayload) ? json_encode($rawPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null,
        ]);

        $paymentId = (int) $db->lastInsertId();
        $payment = $this->find($paymentId);

        if (!$payment instanceof Payment) {
            throw new RuntimeException("Failed to retrieve created payment record #{$paymentId}.");
        }

        return $payment;
    }

    /**
     * Find payment by gateway invoice ID.
     */
    public function findByInvoiceId(string $invoiceId): ?Payment
    {
        $res = $this->findBy('invoice_id', trim($invoiceId));
        return $res instanceof Payment ? $res : null;
    }

    /**
     * Find latest payment by local order ID.
     */
    public function findByOrderId(int $orderId): ?Payment
    {
        $stmt = $this->getConnection()->prepare("
            SELECT * FROM `payments` 
            WHERE `order_id` = :order_id 
            ORDER BY `id` DESC 
            LIMIT 1
        ");
        $stmt->execute(['order_id' => $orderId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new Payment($row) : null;
    }

    /**
     * Find payment by gateway transaction ID.
     */
    public function findByTransactionId(string $transactionId): ?Payment
    {
        $res = $this->findBy('transaction_id', trim($transactionId));
        return $res instanceof Payment ? $res : null;
    }

    /**
     * Update payment status and optional transaction metadata.
     */
    public function updateStatus(
        int $paymentId,
        string $status,
        ?string $transactionId = null,
        ?string $signature = null,
        ?array $rawPayload = null,
        bool $markVerified = false
    ): bool {
        $db = $this->getConnection();

        $sets = ['`status` = :status', '`updated_at` = NOW()'];
        $params = [
            'id' => $paymentId,
            'status' => $status,
        ];

        if ($transactionId !== null) {
            $sets[] = '`transaction_id` = :transaction_id';
            $params['transaction_id'] = $transactionId;
        }

        if ($signature !== null) {
            $sets[] = '`signature` = :signature';
            $params['signature'] = $signature;
        }

        if ($rawPayload !== null) {
            $sets[] = '`raw_payload` = :raw_payload';
            $params['raw_payload'] = json_encode($rawPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        if ($markVerified) {
            $sets[] = '`verified_at` = NOW()';
        }

        $sql = "UPDATE `payments` SET " . implode(', ', $sets) . " WHERE `id` = :id";
        $stmt = $db->prepare($sql);

        return $stmt->execute($params);
    }

    /**
     * Update payment status by gateway invoice ID.
     */
    public function updateStatusByInvoiceId(
        string $invoiceId,
        string $status,
        ?string $transactionId = null,
        ?string $signature = null,
        ?array $rawPayload = null,
        bool $markVerified = false
    ): bool {
        $payment = $this->findByInvoiceId($invoiceId);
        if (!$payment) {
            return false;
        }

        return $this->updateStatus(
            (int) $payment->id,
            $status,
            $transactionId,
            $signature,
            $rawPayload,
            $markVerified
        );
    }

    /**
     * Get all payments recorded for a specific order.
     *
     * @param int $orderId
     * @return array<Payment>
     */
    public function getPaymentsByOrderId(int $orderId): array
    {
        $stmt = $this->getConnection()->prepare("
            SELECT * FROM `payments` 
            WHERE `order_id` = :order_id 
            ORDER BY `id` ASC
        ");
        $stmt->execute(['order_id' => $orderId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn(array $row) => new Payment($row), $rows);
    }
}
