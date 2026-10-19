<?php

declare(strict_types=1);

namespace App\Models;

class ProductQuestion extends Model
{
    protected string $table = 'product_questions';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'id',
        'product_id',
        'user_id',
        'author_name',
        'author_email',
        'question',
        'answer',
        'answered_by',
        'answered_at',
        'status',
        'is_public',
        'created_at',
        'updated_at',
        // Joined fields
        'product_name',
        'product_slug',
        'product_thumbnail',
        'product_sku',
        'category_name',
        'admin_name',
    ];

    public function isAnswered(): bool
    {
        return $this->status === 'answered' && !empty($this->answer);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
