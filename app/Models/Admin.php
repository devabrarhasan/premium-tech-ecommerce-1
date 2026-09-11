<?php

declare(strict_types=1);

namespace App\Models;

class Admin extends Model
{
    protected string $table = 'admins';

    protected array $fillable = [
        'id',
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'status',
        'last_login_at',
        'last_login_ip',
        'created_at',
        'updated_at',
    ];

    public function isSuperAdmin(): bool
    {
        return ($this->attributes['role'] ?? '') === 'superadmin';
    }

    public function isActive(): bool
    {
        return ($this->attributes['status'] ?? 'active') === 'active';
    }
}
