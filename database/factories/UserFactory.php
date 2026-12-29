<?php

namespace Database\Factories;

use App\Enums\AccountTypeEnum;
use App\Enums\PlanLevelEnum;
use App\Enums\StatusEnum;
use App\Models\Nutritionist;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'account_type' => AccountTypeEnum::Patient,
            'plan_level' => PlanLevelEnum::Free,
            'account_status' => StatusEnum::Incomplete,
        ];
    }

    /**
     * Usuário nutricionista (cria também a linha em `nutritionists`).
     */
    public function nutritionist(): static
    {
        return $this->state(fn () => [
            'account_type' => AccountTypeEnum::Nutritionist,
            'account_status' => StatusEnum::Active,
        ])->afterCreating(function ($user) {
            Nutritionist::factory()->create(['user_id' => $user->id]);
        });
    }

    /**
     * Usuário paciente (cria também a linha em `patients`).
     */
    public function patient(): static
    {
        return $this->state(fn () => [
            'account_type' => AccountTypeEnum::Patient,
            'account_status' => StatusEnum::Active,
        ])->afterCreating(function ($user) {
            Patient::factory()->create(['user_id' => $user->id]);
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
