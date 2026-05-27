<?php

namespace Database\Factories;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conference>
 */
class ConferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = now()->addMonth(6);
        $endsat = $startsAt->clone()->addDays(3);
        $cfpStartsAt = $startsAt->clone()->subMonth(4);
        $cfpEndsAt = $cfpStartsAt->clone()->addMonth(2);
        return [
            'title' => fake()->sentence(),
            'location' => fake()->city(),
            'description' => fake()->paragraph(),
            'url' => fake()->url(),
            'starts_at' => $startsAt,
            'ends_at' => $endsat,
            'cfp_starts_at' => $cfpStartsAt,
            'cfp_ends_at' => $cfpEndsAt,
        ];
    }
}
