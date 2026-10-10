<?php

declare(strict_types=1);

namespace App\Models;

class SupportTicket extends Model
{
    protected string $table = 'support_tickets';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'ticket_number',
        'user_id',
        'order_id',
        'subject',
        'category',
        'priority',
        'status',
    ];

    public function getFormattedCategory(): string
    {
        return ucwords(str_replace('_', ' ', (string) $this->category));
    }

    public function getFormattedStatus(): string
    {
        return ucwords(str_replace('_', ' ', (string) $this->status));
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'open' => 'badge-pending',
            'in_progress' => 'badge-processing',
            'waiting_for_customer' => 'badge-warning',
            'resolved' => 'badge-delivered',
            'closed' => 'badge-neutral',
            default => 'badge-pending',
        };
    }
}
