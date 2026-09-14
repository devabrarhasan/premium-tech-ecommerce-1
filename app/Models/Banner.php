<?php

declare(strict_types=1);

namespace App\Models;

class Banner extends Model
{
    protected string $table = 'banners';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'title',
        'subtitle',
        'desktop_image',
        'mobile_image',
        'cta_text',
        'cta_link',
        'start_date',
        'end_date',
        'status',
        'sort_order',
        'position',
        'created_at',
        'updated_at',
    ];

    /**
     * Determine if banner has active status.
     */
    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    /**
     * Determine if banner schedule starts in the future.
     */
    public function isScheduled(): bool
    {
        if (empty($this->start_date)) {
            return false;
        }

        $now = time();
        $start = strtotime((string) $this->start_date);
        return $start !== false && $start > $now;
    }

    /**
     * Determine if banner schedule has already ended.
     */
    public function isExpired(): bool
    {
        if (empty($this->end_date)) {
            return false;
        }

        $now = time();
        $end = strtotime((string) $this->end_date);
        return $end !== false && $end < $now;
    }

    /**
     * Determine if banner is currently active and within scheduled date boundaries.
     */
    public function isCurrentlyActive(): bool
    {
        if (!$this->isActive()) {
            return false;
        }

        if ($this->isScheduled()) {
            return false;
        }

        if ($this->isExpired()) {
            return false;
        }

        return true;
    }

    /**
     * Determine human-readable lifecycle state.
     */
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

    /**
     * Check if a dedicated mobile banner asset exists.
     */
    public function hasMobileImage(): bool
    {
        return !empty($this->mobile_image);
    }
}
