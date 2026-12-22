<?php

namespace Database\Factories;

use App\Enums\SlotStatus;
use App\Enums\TeachingMode;
use App\Models\AvailabilitySlot;
use App\Models\MentorProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<AvailabilitySlot>
 */
class AvailabilitySlotFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDays(2)->startOfHour();

        return [
            'mentor_profile_id' => MentorProfile::factory(),
            'starts_at' => $start,
            'ends_at' => fn (array $attributes) => Carbon::parse($attributes['starts_at'])->addHour(),
            'mode' => TeachingMode::Daring,
            'status' => SlotStatus::Terbuka,
        ];
    }
}
