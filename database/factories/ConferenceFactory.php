<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ConferenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->sentence(12),
            'speaker' => fake()->name(),
            'date' => now()->addDays(
                fake()->numberBetween(10, 90)
            )->format('Y-m-d'),
            'time' => '10:00',
            'location' => fake()->randomElement([
                'Vilnius',
                'Kaunas',
                'Klaipėda',
                'Druskininkai'
            ])
        ];
    }
}
