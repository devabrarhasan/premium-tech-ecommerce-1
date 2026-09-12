<?php

declare(strict_types=1);

namespace App\Models;

class Wishlist extends Model
{
    protected string $table = 'wishlists';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'user_id',
        'session_id',
        'created_at',
        'updated_at',
    ];
}
