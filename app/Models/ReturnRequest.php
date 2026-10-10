<?php

declare(strict_types=1);

namespace App\Models;

class ReturnRequest extends Model
{
    protected string $table = 'return_requests';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'return_number',
        'user_id',
        'order_id',
        'order_item_id',
        'product_id',
        'reason',
        'quantity',
        'description',
        'image_url',
        'status',
        'refund_amount',
        'admin_notes',
    ];

    public function getFormattedStatus(): string
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'requested', 'under_review' => 'badge-pending',
            'approved', 'pickup_scheduled' => 'badge-processing',
            'refunded', 'received' => 'badge-delivered',
            'rejected' => 'badge-cancelled',
            default => 'badge-pending',
        };
    }
}
