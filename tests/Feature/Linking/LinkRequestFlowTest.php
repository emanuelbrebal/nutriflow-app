<?php

namespace Tests\Feature\Linking;

use App\Enums\ConsentTypeEnum;
use App\Enums\LinkRequestStatusEnum;
use App\Models\Consent;
use App\Models\LinkRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    private function patient(): User
    {
        return User::factory()->patient()->create();
    }

    public function test_paciente_nao_aparece_antes_de_aceitar(): void
    {
        $patient = $this->patient();
        $nutri = $this->actingAsNutritionist();

        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code])->assertSessionHas('success');

        $this->assertDatabaseHas('link_requests', ['status' => 'pending', 'patient_id' => $patient->patient->id]);
        $this->assertNull($patient->patient->fresh()->linked_nutritionist);
        $this->get(route('nutritionist.my-patients'))
            ->assertInertia(fn ($page) => $page->has('patients', 0));
        $this->assertSame(0, $nutri->nutritionist->fresh()->patients()->count());
    }

    public function test_paciente_aceita_aparece_na_lista_e_consentimento_e_gravado(): void
    {
        $patient = $this->patient();
        $nutri = $this->actingAsNutritionist();
        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code]);
        $request = LinkRequest::firstOrFail();

        $this->actingAs($patient)->post(route('user.link-request.accept', $request))->assertSessionHas('success');

        $this->assertSame($nutri->nutritionist->id, $patient->patient->fresh()->linked_nutritionist);
        $consent = Consent::where('user_id', $patient->id)->firstOrFail();
        $this->assertSame(ConsentTypeEnum::NutritionistAccess, $consent->type);
        $this->assertSame(config('consent.version'), $consent->version);
        $this->assertNotNull($consent->accepted_at);
        $this->assertNull($consent->revoked_at);
        $this->assertSame(LinkRequestStatusEnum::Accepted, $request->fresh()->status);

        $this->actingAs($nutri)->get(route('nutritionist.my-patients'))
            ->assertInertia(fn ($page) => $page->has('patients', 1));
    }

    public function test_paciente_recusa_e_nunca_aparece(): void
    {
        $patient = $this->patient();
        $nutri = $this->actingAsNutritionist();
        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code]);
        $request = LinkRequest::firstOrFail();

        $this->actingAs($patient)->post(route('user.link-request.decline', $request));

        $this->assertNull($patient->patient->fresh()->linked_nutritionist);
        $this->assertSame(LinkRequestStatusEnum::Declined, $request->fresh()->status);
        $this->assertDatabaseCount('consents', 0);
        $this->actingAs($nutri)->get(route('nutritionist.my-patients'))->assertInertia(fn ($page) => $page->has('patients', 0));
    }

    public function test_pedido_expirado_nao_pode_ser_aceito(): void
    {
        $patient = $this->patient();
        $this->actingAsNutritionist();
        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code]);
        $request = LinkRequest::firstOrFail();
        $request->update(['expires_at' => now()->subMinute()]);

        $this->actingAs($patient)->post(route('user.link-request.accept', $request))->assertSessionHas('error');

        $this->assertNull($patient->patient->fresh()->linked_nutritionist);
    }

    public function test_outro_paciente_nao_pode_responder_pedido_alheio(): void
    {
        $patient = $this->patient();
        $intruder = $this->patient();
        $this->actingAsNutritionist();
        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code]);
        $request = LinkRequest::firstOrFail();

        $this->actingAs($intruder)->post(route('user.link-request.accept', $request))->assertSessionHas('error');

        $this->assertNull($patient->patient->fresh()->linked_nutritionist);
        $this->assertNull($intruder->patient->fresh()->linked_nutritionist);
        $this->assertSame(LinkRequestStatusEnum::Pending, $request->fresh()->status);
    }

    public function test_perfil_do_paciente_mostra_o_pedido_pendente(): void
    {
        $patient = $this->patient();
        $nutri = $this->actingAsNutritionist();
        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code]);

        $this->actingAs($patient)->get(route('user.my-profile'))
            ->assertInertia(fn ($page) => $page
                ->has('linkRequests', 1)
                ->where('linkRequests.0.nutritionist_crn', $nutri->nutritionist->crn)
                ->has('consentTexts.nutritionist_access'));
    }

    public function test_paciente_desvincula_some_da_lista_e_revoga_consentimento(): void
    {
        $patient = $this->patient();
        $nutri = $this->actingAsNutritionist();
        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code]);
        $this->actingAs($patient)->post(route('user.link-request.accept', LinkRequest::firstOrFail()));

        $this->post(route('user.unlink-nutritionist.post'));

        $this->assertNull($patient->patient->fresh()->linked_nutritionist);
        $this->assertNotNull(Consent::where('user_id', $patient->id)->firstOrFail()->revoked_at);
        $this->actingAs($nutri)->get(route('nutritionist.my-patients'))->assertInertia(fn ($page) => $page->has('patients', 0));
    }

    public function test_nutricionista_desvincula_e_revoga_consentimento(): void
    {
        $patient = $this->patient();
        $nutri = $this->actingAsNutritionist();
        $this->post(route('nutritionist.link-patient'), ['code' => $patient->user_code]);
        $this->actingAs($patient)->post(route('user.link-request.accept', LinkRequest::firstOrFail()));

        $this->actingAs($nutri)->post(route('nutritionist.unlink-patient', $patient->patient->id));

        $this->assertNull($patient->patient->fresh()->linked_nutritionist);
        $this->assertNotNull(Consent::where('user_id', $patient->id)->firstOrFail()->revoked_at);
    }
}
