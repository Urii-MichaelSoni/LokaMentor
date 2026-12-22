<?php

namespace App\Models;

use App\Enums\CvEntryType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $mentor_profile_id
 * @property CvEntryType $type
 * @property string $title
 * @property string|null $institution
 * @property int|null $start_year
 * @property int|null $end_year
 * @property string|null $description
 * @property bool $is_public
 * @property int $sort_order
 */
#[Fillable(['type', 'title', 'institution', 'start_year', 'end_year', 'description', 'is_public', 'sort_order'])]
class MentorCvEntry extends Model
{
    protected function casts(): array
    {
        return [
            'type' => CvEntryType::class,
            'is_public' => 'boolean',
        ];
    }

    public function scopePublik(Builder $query): void
    {
        $query->where('is_public', true);
    }

    public function mentorProfile(): BelongsTo
    {
        return $this->belongsTo(MentorProfile::class);
    }
}
