<?php

namespace Database\Factories;

use App\Enums\ObjectivesEnum;
use App\Models\Nutritionist;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Protocols>
 */
class ProtocolsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'nutritionist_id' => Nutritionist::factory(),
            'title' => 'Protocolo '.fake()->word(),
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(30)->toDateString(),
            'objective' => fake()->randomElement(ObjectivesEnum::cases()),
            'message' => null,
            'is_active' => true,
        ];
    }
}
