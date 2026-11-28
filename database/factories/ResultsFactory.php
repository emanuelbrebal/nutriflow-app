<?php

namespace Database\Factories;

use App\Enums\CalculusProtocolEnum;
use App\Models\PhysicalEvaluations;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Results>
 */
class ResultsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'physical_evaluation_id' => PhysicalEvaluations::factory(),
            'calculus_protocol' => CalculusProtocolEnum::Pollock3,
            'imc' => fake()->randomFloat(1, 18, 35),
            'body_fat_percentage' => fake()->randomFloat(1, 8, 35),
            'fat_mass' => fake()->randomFloat(1, 5, 35),
            'lean_mass' => fake()->randomFloat(1, 40, 80),
            'basal_metabolic_rate' => fake()->numberBetween(1200, 2200),
        ];
    }
}
