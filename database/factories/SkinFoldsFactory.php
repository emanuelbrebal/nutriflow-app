<?php

namespace Database\Factories;

use App\Models\PhysicalEvaluations;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SkinFolds>
 */
class SkinFoldsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'physical_evaluation_id' => PhysicalEvaluations::factory(),
            'fold_triceps_mm' => fake()->randomFloat(1, 5, 30),
            'fold_biceps_mm' => fake()->randomFloat(1, 3, 20),
            'fold_subscapular_mm' => fake()->randomFloat(1, 8, 35),
            'fold_chest_mm' => fake()->randomFloat(1, 5, 30),
            'fold_midaxillary_mm' => fake()->randomFloat(1, 5, 30),
            'fold_suprailiac_mm' => fake()->randomFloat(1, 5, 35),
            'fold_abdominal_mm' => fake()->randomFloat(1, 8, 40),
            'fold_thigh_mm' => fake()->randomFloat(1, 8, 40),
            'fold_calf_mm' => fake()->randomFloat(1, 5, 25),
        ];
    }
}
