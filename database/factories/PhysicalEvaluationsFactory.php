<?php

namespace Database\Factories;

use App\Models\Nutritionist;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PhysicalEvaluations>
 */
class PhysicalEvaluationsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'nutritionist_id' => Nutritionist::factory(),
            'is_previous' => false,
            'evaluation_date' => now()->toDateString(),
            'weight_kg' => fake()->numberBetween(50, 110),
            'height_cm' => fake()->numberBetween(150, 195),
            'observations' => null,
        ];
    }
}
