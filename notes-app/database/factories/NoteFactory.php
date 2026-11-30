<?php

namespace Database\Factories;

use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Note>
 */
class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->words(3, true),
            'content' => fake()->sentences(3, true),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'deadline' => fake()->optional(0.6)->dateTimeBetween('-3 days', '+3 weeks'),
            'is_pinned' => fake()->boolean(20),
        ];
    }

    public function pinned(): static
    {
        return $this->state(['is_pinned' => true]);
    }
}
