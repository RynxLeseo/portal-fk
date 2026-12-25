<?php

namespace App\Models;

use App\Models\Concerns\HasStoredImageUrl;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'title', 'slug', 'body', 'image', 'type', 'is_published', 'published_at'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasStoredImageUrl;

    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    /** @var array<string, string> */
    public const TYPES = [
        self::TYPE_BERITA => 'Berita',
        self::TYPE_PENGUMUMAN => 'Pengumuman',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
