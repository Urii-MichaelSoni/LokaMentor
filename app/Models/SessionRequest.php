<?php

namespace App\Models;

use App\Enums\SessionRequestStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Pengajuan sesi dari murid ke mentor. Perubahan status hanya lewat
 * App\Services\SessionRequestService supaya jadwal tidak pernah ganda.
 *
 * @property int $id
 * @property int $availability_slot_id
 * @property int|null $original_slot_id
 * @property int $mentor_profile_id
 * @property int $murid_id
 * @property int|null $subject_id
 * @property SessionRequestStatus $status
 * @property string|null $murid_note
 * @property string|null $mentor_note
 * @property Carbon|null $expires_at
 * @property Carbon|null $responded_at
 * @property Carbon|null $confirmed_at
 * @property Carbon|null $closed_at
 */
#[Fillable([
    'availability_slot_id', 'original_slot_id', 'mentor_profile_id', 'murid_id', 'subject_id',
    'status', 'murid_note', 'mentor_note', 'expires_at', 'responded_at', 'confirmed_at', 'closed_at',
])]
class SessionRequest extends Model
{
    protected function casts(): array
    {
        return [
            'status' => SessionRequestStatus::class,
            'expires_at' => 'datetime',
            'responded_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(AvailabilitySlot::class, 'availability_slot_id');
    }

    public function originalSlot(): BelongsTo
    {
        return $this->belongsTo(AvailabilitySlot::class, 'original_slot_id');
    }

    public function mentorProfile(): BelongsTo
    {
        return $this->belongsTo(MentorProfile::class);
    }

    public function murid(): BelongsTo
    {
        return $this->belongsTo(User::class, 'murid_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
