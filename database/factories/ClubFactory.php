<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Club>
 */
class ClubFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true) . ' Machine Lab',
            'category' => fake()->randomElement(['CNC Machines', 'Robotics', '3D Printing', 'Heavy Equipment', 'Automation Line']),
            'advisor_name' => fake()->name() . ' (Engineer)',
            'description' => fake()->paragraph(3) . ' This lab focuses on operating, calibrating, and maintaining industrial machines.',
            'founded_year' => fake()->numberBetween(2000, now()->year),
        ];
    }
}
