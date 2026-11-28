<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Foods>
 */
class FoodsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'photo_path' => null,
            'calories' => fake()->numberBetween(20, 400),
            'carbos' => fake()->randomFloat(1, 0, 60),
            'fats' => fake()->randomFloat(1, 0, 30),
            'proteins' => fake()->randomFloat(1, 0, 30),
        ];
    }
}
