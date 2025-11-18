<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'club_id' => \App\Models\Club::factory(),
            'title' => fake()->randomElement([
                'CNC Calibration Session',
                'Robotic Arm Safety Check',
                '3D Printer Maintenance Workshop',
                'Hydraulic Press Inspection',
                'Automation Line Diagnostics',
            ]),
            'description' => fake()->paragraph(4) . ' This session focuses on real machines used in the lab.',
            'location' => fake()->randomElement([
                'Machine Lab A',
                'Robotics Cell B',
                'CNC Bay 3',
                'Maintenance Pit 1',
            ]),
            'event_date' => fake()->dateTimeBetween('+1 days', '+2 months'),
            'capacity' => fake()->numberBetween(20, 200),
        ];
    }
}
