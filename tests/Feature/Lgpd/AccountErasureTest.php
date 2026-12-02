<?php

namespace Tests\Feature\Lgpd;

use App\Enums\ConsentTypeEnum;
use App\Enums\StatusEnum;
use App\Models\Circumferences;
use App\Models\Consent;
use App\Models\Foods;
use App\Models\LinkRequest;
use App\Models\MealLogItems;
use App\Models\MealLogs;
use App\Models\Meals;
use App\Models\PhysicalEvaluations;
use App\Models\Protocols;
use App\Models\Results;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountErasureTest extends TestCase
{
    use RefreshDatabase;

    private function fullPatient(): array
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/foto.png', 'x');
        Storage::disk('public')->put('meals/prato.png', 'x');

        $nutri = User::factory()->nutritionist()->create();
        $user = User::factory()->patient()->create([
            'name' => 'Paciente Ficticio',
            'email' => 'paciente.ficticio@example.test',
            'mobile_number' => '82900000009',
            'profile_picture_path' => 'avatars/foto.png',
        ]);
        $patient = $user->patient;
        $patient->update(['linked_nutritionist' => $nutri->nutritionist->id]);

        $ev = PhysicalEvaluations::factory()->create(['patient_id' => $patient->id, 'nutritionist_id' => $nutri->nutritionist->id]);
        Results::factory()->create(['physical_evaluation_id' => $ev->id]);
        Circumferences::factory()->create(['physical_evaluation_id' => $ev->id]);
        $protocol = Protocols::factory()->create(['patient_id' => $patient->id, 'nutritionist_id' => $nutri->nutritionist->id]);
        $meal = Meals::factory()->create(['protocol_id' => $protocol->id]);
        $log = MealLogs::create(['user_id' => $user->id, 'meal_id' => $meal->id, 'eaten_at' => now(), 'photo_path' => 'meals/prato.png']);
        MealLogItems::create(['meal_log_id' => $log->id, 'food_id' => Foods::factory()->create()->id, 'food_name' => 'Arroz', 'quantity' => 100, 'unit' => 'g']);
        Consent::create(['user_id' => $user->id, 'type' => ConsentTypeEnum::NutritionistAccess, 'version' => 't', 'accepted_at' => now()]);
        LinkRequest::create(['nutritionist_id' => $nutri->nutritionist->id, 'patient_id' => $patient->id, 'status' => 'pending', 'expires_at' => now()->addDay()]);

        return [$user, $patient, $nutri];
    }

    public function test_excluir_paciente_remove_dados_e_anonimiza_o_usuario(): void
    {
        [$user, $patient, $nutri] = $this->fullPatient();
        DB::table('sessions')->insert(['id' => 'abc', 'user_id' => $user->id, 'payload' => 'x', 'last_activity' => time()]);

        $this->actingAs($user)->post(route('user.delete'), ['current_password' => 'password'])
            ->assertRedirect(route('login.redirect'));

        foreach (['patients', 'physical_evaluations', 'results', 'circumferences', 'protocols', 'meals', 'meal_logs', 'meal_log_items', 'consents', 'link_requests'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }

        $row = User::find($user->id);
        $this->assertSame('Conta removida', $row->name);
        $this->assertSame("removido+{$user->id}@invalid", $row->email);
        $this->assertNull($row->mobile_number);
        $this->assertNull($row->profile_picture_path);
        $this->assertNotNull($row->anonymized_at);
        $this->assertSame(StatusEnum::Inactive, $row->account_status);
        $this->assertStringNotContainsString('Ficticio', json_encode($row->toArray()));
        $this->assertStringNotContainsString('paciente.ficticio', json_encode($row->toArray()));

        Storage::disk('public')->assertMissing('avatars/foto.png');
        Storage::disk('public')->assertMissing('meals/prato.png');
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertGuest();
    }

    public function test_excluir_nutricionista_desvincula_pacientes_e_preserva_os_dados_deles(): void
    {
        [$patientUser, $patient, $nutri] = $this->fullPatient();
        $nutri->update(['name' => 'Nutri Ficticia', 'profile_picture_path' => null]);

        $this->actingAs($nutri)->post(route('user.delete'), ['current_password' => 'password'])->assertRedirect(route('login.redirect'));

        $this->assertNull($patient->fresh()->linked_nutritionist);
        $this->assertDatabaseCount('physical_evaluations', 1);
        $this->assertDatabaseCount('protocols', 1);
        $this->assertDatabaseCount('meal_logs', 1);
        $this->assertNull(User::find($nutri->id)->nutritionist->crn);
        $this->assertSame('Conta removida', User::find($nutri->id)->name);
        $this->assertNotNull(Consent::where('user_id', $patientUser->id)->first()->revoked_at);
    }

    public function test_senha_errada_nao_exclui(): void
    {
        [$user] = $this->fullPatient();

        $this->actingAs($user)->postJson(route('user.delete'), ['current_password' => 'errada'])
            ->assertStatus(422)->assertJsonValidationErrors('current_password');

        $this->assertSame('Paciente Ficticio', $user->fresh()->name);
        $this->assertDatabaseCount('physical_evaluations', 1);
    }

    public function test_login_com_conta_anonimizada_falha(): void
    {
        [$user] = $this->fullPatient();
        $this->actingAs($user)->post(route('user.delete'), ['current_password' => 'password']);

        foreach (['paciente.ficticio@example.test', "removido+{$user->id}@invalid"] as $email) {
            $this->post(route('login.post'), ['email' => $email, 'password' => 'password'])->assertSessionHas('error');
            $this->assertGuest();
        }
    }

    public function test_pagina_de_privacidade_e_publica_e_linkada(): void
    {
        $this->get('/privacidade')->assertOk();

        $this->assertStringContainsString('/privacidade', file_get_contents(resource_path('js/pages/Login/Register.vue')));
        $this->assertStringContainsString('/privacidade', file_get_contents(resource_path('js/pages/Index.vue')));
    }
}
