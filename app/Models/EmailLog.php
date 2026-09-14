<?php

declare(strict_types=1);

namespace App\Models;

class EmailLog extends Model
{
    protected string $table = 'email_logs';

    protected array $fillable = [
        'id',
        'recipient_email',
        'recipient_name',
        'subject',
        'template',
        'payload',
        'status',
        'error_message',
        'sent_at',
        'created_at',
    ];

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isSimulated(): bool
    {
        return $this->status === 'simulated';
    }

    public function getPayloadArray(): array
    {
        if (empty($this->payload)) {
            return [];
        }

        if (is_array($this->payload)) {
            return $this->payload;
        }

        $decoded = json_decode((string) $this->payload, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function getFormattedSentAt(): string
    {
        if (empty($this->sent_at)) {
            return '—';
        }

        return date('M d, Y h:i A', strtotime((string) $this->sent_at));
    }

    public function getFormattedCreatedAt(): string
    {
        if (empty($this->created_at)) {
            return date('M d, Y h:i A');
        }

        return date('M d, Y h:i A', strtotime((string) $this->created_at));
    }
}
