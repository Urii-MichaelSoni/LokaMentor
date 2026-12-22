<?php

namespace App\Models;

use App\Enums\SlotStatus;
use App\Enums\TeachingMode;
use Database\Factories\AvailabilitySlotFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $mentor_profile_id
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property TeachingMode $mode
 * @property int|null $regency_id
 * @property int|null $district_id
 * @property SlotStatus $status
 */
#[Fillable(['starts_at', 'ends_at', 'mode', 'regency_id', 'district_id'])]
class AvailabilitySlot extends Model
{
    /** @use HasFactory<AvailabilitySlotFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => 'terbuka',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'mode' => TeachingMode::class,
            'status' => SlotStatus::class,
        ];
    }

    public function scopeTerbuka(Builder $query): void
    {
        $query->where('status', SlotStatus::Terbuka->value);
    }

    public function scopeMendatang(Builder $query): void
    {
        $query->where('starts_at', '>', now());
    }

    /**
     * Jadwal lain milik mentor yang sama dan bertabrakan waktu
     * (yang sudah dibatalkan tidak dihitung).
     */
    public function scopeBertabrakan(Builder $query, int $mentorProfileId, Carbon $start, Carbon $end): void
    {
        $query->where('mentor_profile_id', $mentorProfileId)
            ->where('status', '!=', SlotStatus::Dibatalkan->value)
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start);
    }

    public function mentorProfile(): BelongsTo
    {
        return $this->belongsTo(MentorProfile::class);
    }

    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}
