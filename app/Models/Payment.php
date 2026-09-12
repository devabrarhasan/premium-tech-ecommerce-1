<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Payment Model representing records in the payments table.
 */
class Payment extends Model
{
    protected string $table = 'payments';

    protected array $fillable = [
        'id',
        'order_id',
        'gateway',
        'invoice_id',
        'transaction_id',
        'amount',
        'currency',
        'status',
        'payment_url',
        'signature',
        'raw_payload',
        'verified_at',
        'created_at',
        'updated_at',
    ];

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    public function getFormattedAmount(): string
    {
        $amount = (float) ($this->amount ?? 0.00);
        return '৳' . number_format($amount, 2);
    }

    /**
     * Decode stored JSON payload.
     *
     * @return array<string, mixed>
     */
    public function getRawPayloadArray(): array
    {
        if (empty($this->raw_payload)) {
            return [];
        }
        $decoded = json_decode((string) $this->raw_payload, true);
        return is_array($decoded) ? $decoded : [];
    }
}
