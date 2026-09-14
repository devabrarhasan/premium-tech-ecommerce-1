<?php

declare(strict_types=1);

namespace App\Models;

class Promotion extends Model
{
    protected string $table = 'promotions';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'name',
        'slug',
        'description',
        'banner_image',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'is_flash_sale',
        'status',
        'created_at',
        'updated_at',
    ];

    public function isPercentage(): bool
    {
        return ($this->discount_type ?? 'percentage') === 'percentage';
    }

    public function isFixed(): bool
    {
        return ($this->discount_type ?? '') === 'fixed';
    }

    public function isFlashSale(): bool
    {
        return (bool) ($this->is_flash_sale ?? 0);
    }

    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    public function isScheduled(): bool
    {
        if (!$this->isActive()) {
            return false;
        }
        if (empty($this->start_date)) {
            return false;
        }
        return strtotime($this->start_date) > time();
    }

    public function isExpired(): bool
    {
        if (empty($this->end_date)) {
            return false;
        }
        return strtotime($this->end_date) < time();
    }

    public function isCurrentlyActive(): bool
    {
        if (!$this->isActive()) {
            return false;
        }
        $now = time();
        $start = !empty($this->start_date) ? strtotime($this->start_date) : 0;
        $end = !empty($this->end_date) ? strtotime($this->end_date) : PHP_INT_MAX;

        return $now >= $start && $now <= $end;
    }

    public function getLifecycleStatus(): string
    {
        if (!$this->isActive()) {
            return 'inactive';
        }
        if ($this->isExpired()) {
            return 'expired';
        }
        if ($this->isScheduled()) {
            return 'scheduled';
        }
        return 'active';
    }

    public function getFormattedDiscount(): string
    {
        $val = (float) ($this->discount_value ?? 0);
        if ($this->isPercentage()) {
            return rtrim(rtrim(number_format($val, 2), '0'), '.') . '% OFF';
        }
        return '-$' . number_format($val, 2);
    }

    public function calculateDiscount(float $price): float
    {
        $val = (float) ($this->discount_value ?? 0);
        if ($this->isPercentage()) {
            return round($price * ($val / 100), 2);
        }
        return min($price, $val);
    }
}
