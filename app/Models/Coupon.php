<?php

declare(strict_types=1);

namespace App\Models;

class Coupon extends Model
{
    protected string $table = 'coupons';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'code',
        'discount_type',
        'discount_amount',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'per_customer_limit',
        'used_count',
        'start_date',
        'end_date',
        'status',
        'created_at',
        'updated_at',
    ];

    /**
     * Check if coupon uses percentage discount.
     */
    public function isPercentage(): bool
    {
        return ($this->discount_type ?? 'percentage') === 'percentage';
    }

    /**
     * Check if coupon uses fixed amount discount.
     */
    public function isFixed(): bool
    {
        return ($this->discount_type ?? '') === 'fixed';
    }

    /**
     * Check if coupon is marked active.
     */
    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    /**
     * Check if coupon is expired relative to current timestamp.
     */
    public function hasExpired(): bool
    {
        if (empty($this->end_date)) {
            return false;
        }

        return strtotime((string) $this->end_date) < time();
    }

    /**
     * Check if coupon has not started yet.
     */
    public function hasNotStarted(): bool
    {
        if (empty($this->start_date)) {
            return false;
        }

        return strtotime((string) $this->start_date) > time();
    }

    /**
     * Check if coupon has reached its total usage limit.
     */
    public function isExhausted(): bool
    {
        if ($this->usage_limit === null || (int) $this->usage_limit <= 0) {
            return false;
        }

        return (int) $this->used_count >= (int) $this->usage_limit;
    }

    /**
     * Compute discount amount given a subtotal.
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0.0) {
            return 0.00;
        }

        $val = (float) ($this->discount_amount ?? 0.00);

        if ($this->isPercentage()) {
            $discount = round($subtotal * ($val / 100.0), 2);
            if (!empty($this->max_discount_amount) && (float) $this->max_discount_amount > 0.0) {
                $discount = min($discount, (float) $this->max_discount_amount);
            }
        } else {
            $discount = min($subtotal, $val);
        }

        return max(0.00, min($subtotal, $discount));
    }

    /**
     * Get a human-readable discount display (e.g. "15% OFF" or "৳500 OFF").
     */
    public function formatDiscount(): string
    {
        $val = (float) ($this->discount_amount ?? 0.00);
        if ($this->isPercentage()) {
            return (rtrim(rtrim(number_format($val, 2), '0'), '.')) . '% OFF';
        }

        return '৳' . number_format($val, 0) . ' OFF';
    }
}
