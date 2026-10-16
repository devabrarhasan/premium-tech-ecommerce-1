<?php

declare(strict_types=1);

namespace App\Models;

class Order extends Model
{
    protected string $table = 'orders';

    protected array $fillable = [
        'id',
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_area',
        'shipping_district',
        'shipping_division',
        'subtotal',
        'discount_amount',
        'coupon_code',
        'shipping_cost',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'customer_notes',
        'internal_notes',
        'delivered_at',
        'returned_at',
        'refunded_at',
        'return_requested',
        'return_reason',
        'return_requested_at',
        'refund_requested',
        'refund_requested_at',
        'cancel_reason',
        'placed_at',
        'created_at',
        'updated_at',
    ];

    public function isPaid(): bool
    {
        return ($this->attributes['payment_status'] ?? '') === 'completed';
    }

    public function isCod(): bool
    {
        return ($this->attributes['payment_method'] ?? '') === 'cod';
    }

    public function isZiniPay(): bool
    {
        return ($this->attributes['payment_method'] ?? '') === 'zinipay';
    }

    public function isPending(): bool
    {
        return ($this->attributes['order_status'] ?? '') === 'pending';
    }

    public function isConfirmed(): bool
    {
        return ($this->attributes['order_status'] ?? '') === 'confirmed';
    }

    public function isCancelled(): bool
    {
        return in_array($this->attributes['order_status'] ?? '', ['cancelled', 'failed'], true);
    }

    public function formattedTotal(): string
    {
        return '৳' . number_format((float) ($this->attributes['total_amount'] ?? 0), 0);
    }

    public function formattedSubtotal(): string
    {
        return '৳' . number_format((float) ($this->attributes['subtotal'] ?? 0), 0);
    }

    public function formattedShipping(): string
    {
        $cost = (float) ($this->attributes['shipping_cost'] ?? 0);
        return $cost > 0 ? '৳' . number_format($cost, 0) : 'Free';
    }

    public function formattedDiscount(): string
    {
        $discount = (float) ($this->attributes['discount_amount'] ?? 0);
        return $discount > 0 ? '-৳' . number_format($discount, 0) : '৳0';
    }
}
