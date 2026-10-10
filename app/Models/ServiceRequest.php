<?php

declare(strict_types=1);

namespace App\Models;

class ServiceRequest extends Model
{
    protected string $table = 'service_requests';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'request_number',
        'user_id',
        'order_id',
        'product_id',
        'issue_type',
        'description',
        'attachment_url',
        'contact_phone',
        'status',
        'admin_notes',
    ];

    public function getFormattedStatus(): string
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'submitted', 'reviewing' => 'badge-pending',
            'approved', 'in_service' => 'badge-processing',
            'completed' => 'badge-delivered',
            'rejected' => 'badge-cancelled',
            default => 'badge-pending',
        };
    }
}
