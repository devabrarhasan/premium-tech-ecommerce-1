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
        'original_email',
        'google_id',
        'facebook_id',
        'auth_provider',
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

    public function isGoogleUser(): bool
    {
        return !empty($this->attributes['google_id']) || ($this->attributes['auth_provider'] ?? '') === 'google';
    }

    public function isFacebookUser(): bool
    {
        return !empty($this->attributes['facebook_id']) || ($this->attributes['auth_provider'] ?? '') === 'facebook';
    }

    public function isSocialUser(): bool
    {
        return $this->isGoogleUser() || $this->isFacebookUser() || (($this->attributes['auth_provider'] ?? 'local') !== 'local');
    }

    public function getAuthProvider(): string
    {
        return (string) ($this->attributes['auth_provider'] ?? 'local');
    }
}
