<?php

namespace Database\Factories;

use App\Enums\NutritionistSpecialtyEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Nutritionist>
 */
class NutritionistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'crn' => 'CRN-'.fake()->numberBetween(1, 9).' '.fake()->numerify('#####'),
            'specialty' => fake()->randomElement(NutritionistSpecialtyEnum::cases()),
        ];
    }
}
