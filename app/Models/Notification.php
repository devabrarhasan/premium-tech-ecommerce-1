<?php

declare(strict_types=1);

namespace App\Models;

class Notification extends Model
{
    protected string $table = 'notifications';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'is_read',
        'read_at',
        'created_at',
    ];

    public function isRead(): bool
    {
        return !empty($this->attributes['is_read']);
    }

    public function getTypeIcon(): string
    {
        return match ($this->attributes['type'] ?? 'system') {
            'order' => 'package',
            'payment' => 'credit-card',
            'delivery' => 'truck',
            'promotion' => 'tag',
            'stock' => 'box',
            default => 'bell',
        };
    }

    public function getFormattedTime(): string
    {
        $created = $this->attributes['created_at'] ?? null;
        if (!$created) {
            return 'Just now';
        }

        $timestamp = strtotime($created);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $mins = (int) floor($diff / 60);
            return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = (int) floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 604800) {
            $days = (int) floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        }

        return date('M d, Y', $timestamp);
    }
}
