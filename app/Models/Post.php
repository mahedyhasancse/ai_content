<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'platform_id',
        'type',
        'content',
        'title',
        'long_header',
        'description',
        'keywords',
        'tags',
        'suggestions',
        'conversion_suggestions',
        'topic_suggestions',
        'language',
        'user_request',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'tags' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
