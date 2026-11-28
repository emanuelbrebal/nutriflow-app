<?php

namespace Database\Factories;

use App\Enums\ActivityLevelEnum;
use App\Enums\BiologicalSexEnum;
use App\Enums\ObjectivesEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'linked_nutritionist' => null,
            'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'height' => fake()->numberBetween(150, 195),
            'weight' => fake()->numberBetween(50, 110),
            'biological_sex' => fake()->randomElement(BiologicalSexEnum::cases())->value,
            'activity_level' => fake()->randomElement(ActivityLevelEnum::cases())->value,
            'main_objective' => fake()->randomElement(ObjectivesEnum::cases())->value,
        ];
    }
}
