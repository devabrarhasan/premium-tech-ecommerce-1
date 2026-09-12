<?php

declare(strict_types=1);

namespace App\Models;

class Address extends Model
{
    protected string $table = 'customer_addresses';

    protected array $fillable = [
        'id',
        'user_id',
        'name',
        'phone',
        'division',
        'district',
        'area',
        'address',
        'type',
        'is_default',
        'created_at',
        'updated_at',
    ];

    public function isDefault(): bool
    {
        return !empty($this->attributes['is_default']);
    }
}
