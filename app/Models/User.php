<?php

declare(strict_types=1);

namespace App\Models;

class User extends Model
{
    protected string $table = 'users';

    protected array $fillable = [
        'id',
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'status',
        'email_verified_at',
        'remember_token',
        'reset_token',
        'reset_token_expires_at',
        'created_at',
        'updated_at',
    ];

    public function isEmailVerified(): bool
    {
        return !empty($this->attributes['email_verified_at']);
    }

    public function isActive(): bool
    {
        return ($this->attributes['status'] ?? 'active') === 'active';
    }

    public function isBanned(): bool
    {
        return ($this->attributes['status'] ?? '') === 'banned';
    }
}
