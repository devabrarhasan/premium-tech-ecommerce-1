<?php

declare(strict_types=1);

namespace App\Models;

class SupportMessage extends Model
{
    protected string $table = 'support_messages';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'ticket_id',
        'user_id',
        'is_admin',
        'message',
        'attachment_url',
    ];
}
