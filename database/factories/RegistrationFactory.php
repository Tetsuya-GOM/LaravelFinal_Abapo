<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Registration>
 */
class RegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => \App\Models\Event::factory(),
            'attendee_name' => fake()->name() . ' (Technician)',
            'attendee_email' => fake()->unique()->safeEmail(),
            'year_level' => fake()->randomElement(['Junior Tech', 'Senior Tech', 'Engineer I', 'Engineer II']),
            'notes' => fake()->boolean(40) ? fake()->sentence() . ' (Machine notes)' : null,
        ];
    }
}
