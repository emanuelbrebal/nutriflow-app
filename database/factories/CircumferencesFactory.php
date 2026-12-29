<?php

namespace Database\Factories;

use App\Models\PhysicalEvaluations;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Circumferences>
 */
class CircumferencesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'physical_evaluation_id' => PhysicalEvaluations::factory(),
            'circ_neck_cm' => fake()->randomFloat(1, 30, 45),
            'circ_chest_cm' => fake()->randomFloat(1, 80, 120),
            'circ_waist_cm' => fake()->randomFloat(1, 60, 110),
            'circ_abdomen_cm' => fake()->randomFloat(1, 65, 120),
            'circ_hip_cm' => fake()->randomFloat(1, 80, 120),
            'circ_arm_cm' => fake()->randomFloat(1, 22, 40),
            'circ_thigh_cm' => fake()->randomFloat(1, 45, 70),
            'circ_calf_cm' => fake()->randomFloat(1, 30, 45),
        ];
    }
}
