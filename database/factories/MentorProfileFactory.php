<?php

namespace Database\Factories;

use App\Enums\ProfileStatus;
use App\Models\MentorProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentorProfile>
 */
class MentorProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->mentor(),
            'slug' => fake()->unique()->slug(3),
            'headline' => fake()->sentence(6),
            'bio' => fake()->paragraph(),
            'accent_color' => 'teal',
            'teaches_online' => true,
            'teaches_offline' => false,
            'session_rate' => 100000,
            'session_duration_minutes' => 60,
            'status' => ProfileStatus::Terbit,
            'published_at' => now(),
        ];
    }

    public function draf(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProfileStatus::Draf,
            'published_at' => null,
        ]);
    }
}
