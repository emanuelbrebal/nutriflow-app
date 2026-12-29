<?php

namespace Database\Factories;

use App\Models\Protocols;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Meals>
 */
class MealsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'protocol_id' => Protocols::factory(),
            'order' => fake()->numberBetween(0, 6),
            'title' => fake()->randomElement(['Café da manhã', 'Almoço', 'Lanche', 'Jantar']),
            'description' => null,
            'time' => fake()->time('H:i'),
            'is_substitute' => false,
            'skipped' => false,
            'justification' => null,
        ];
    }
}
