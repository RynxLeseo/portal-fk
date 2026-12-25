<?php

namespace App\Models;

use App\Models\Concerns\HasStoredImageUrl;
use Database\Factories\WebinarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title', 'slug', 'description', 'speaker', 'starts_at', 'ends_at',
    'location', 'quota', 'registration_deadline', 'poster', 'is_published',
])]
class Webinar extends Model
{
    /** @use HasFactory<WebinarFactory> */
    use HasFactory, HasStoredImageUrl;

    protected function posterUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->storedImageUrl($this->poster ?? null),
        );
    }

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        'dibuka' => 'Dibuka',
        'penuh' => 'Penuh',
        'ditutup' => 'Ditutup',
        'selesai' => 'Selesai',
        'draf' => 'Draf',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'quota' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class)->latest();
    }

    public function registeredCount(?int $count = null): int
    {
        if ($count !== null) {
            return $count;
        }

        if (isset($this->attributes['registrations_count'])) {
            return (int) $this->attributes['registrations_count'];
        }

        return $this->registrations()->where('status', Registration::STATUS_TERDAFTAR)->count();
    }

    public function hasQuotaLeft(?int $count = null): bool
    {
        return $this->quota === null || $this->registeredCount($count) < $this->quota;
    }

    public function remainingQuota(?int $count = null): ?int
    {
        return $this->quota === null ? null : max($this->quota - $this->registeredCount($count), 0);
    }

    public function isFinished(): bool
    {
        return $this->starts_at !== null && $this->starts_at->lessThanOrEqualTo(now());
    }

    public function statusKey(?int $count = null): string
    {
        if (! $this->is_published) {
            return 'draf';
        }

        if ($this->isFinished()) {
            return 'selesai';
        }

        if ($this->registration_deadline !== null && $this->registration_deadline->lessThan(now())) {
            return 'ditutup';
        }

        if (! $this->hasQuotaLeft($count)) {
            return 'penuh';
        }

        return 'dibuka';
    }

    public function statusLabel(?int $count = null): string
    {
        return self::STATUS_LABELS[$this->statusKey($count)] ?? $this->statusKey($count);
    }
}
