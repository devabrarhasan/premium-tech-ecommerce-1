<?php

declare(strict_types=1);

namespace App\Models;

class OrderStatusHistory extends Model
{
    protected string $table = 'order_status_history';

    protected array $fillable = [
        'id',
        'order_id',
        'status',
        'notes',
        'notified_customer',
        'created_at',
    ];
}
