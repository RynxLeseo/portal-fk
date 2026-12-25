<?php

namespace App\Models;

use Database\Factories\RegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['webinar_id', 'name', 'email', 'phone', 'institution', 'participant_type', 'status'])]
class Registration extends Model
{
    /** @use HasFactory<RegistrationFactory> */
    use HasFactory;

    public const TYPE_MAHASISWA = 'mahasiswa';

    public const TYPE_DOKTER = 'dokter';

    public const TYPE_TENAGA_KESEHATAN = 'tenaga_kesehatan';

    public const TYPE_UMUM = 'umum';

    public const STATUS_TERDAFTAR = 'terdaftar';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    /** @var array<string, string> */
    public const PARTICIPANT_TYPES = [
        self::TYPE_MAHASISWA => 'Mahasiswa',
        self::TYPE_DOKTER => 'Dokter',
        self::TYPE_TENAGA_KESEHATAN => 'Tenaga Kesehatan',
        self::TYPE_UMUM => 'Umum',
    ];

    /** @var array<string, string> */
    public const STATUSES = [
        self::STATUS_TERDAFTAR => 'Terdaftar',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    public function webinar(): BelongsTo
    {
        return $this->belongsTo(Webinar::class);
    }

    public function scopeTerdaftar($query)
    {
        return $query->where('status', self::STATUS_TERDAFTAR);
    }
}
