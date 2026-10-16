<?php

declare(strict_types=1);

namespace App\Models;

class LiveStore extends Model
{
    protected string $table = 'live_stores';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'name',
        'branch_name',
        'badge',
        'address',
        'city',
        'phone',
        'email',
        'operating_hours',
        'map_link',
        'sort_order',
        'status',
        'created_at',
        'updated_at',
    ];

    /**
     * Check if store is active.
     */
    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }
}
