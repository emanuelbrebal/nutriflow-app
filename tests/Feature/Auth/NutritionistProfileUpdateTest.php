<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NutritionistProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Nutri Ficticia',
            'mobile_number' => '82900000001',
            'crn' => 'CRN-6 12345',
            'specialty' => 1,
        ], $override);
    }

    public function test_foto_html_e_rejeitada(): void
    {
        $this->actingAsNutritionist();

        $this->postJson(route('nutritionist.update.post'), $this->payload([
            'profile_picture' => UploadedFile::fake()->createWithContent('foto.html', '<script>alert(1)</script>'),
        ]))->assertStatus(422)->assertJsonValidationErrors('profile_picture');
    }

    public function test_crn_fora_do_formato_e_rejeitado(): void
    {
        $this->actingAsNutritionist();

        $this->postJson(route('nutritionist.update.post'), $this->payload(['crn' => 'abc']))
            ->assertStatus(422)->assertJsonValidationErrors('crn');
    }

    public function test_celular_de_outro_usuario_e_rejeitado_mas_o_proprio_e_aceito(): void
    {
        User::factory()->create(['mobile_number' => '82900000002']);
        $me = $this->actingAsNutritionist(['mobile_number' => '82900000001']);

        $this->postJson(route('nutritionist.update.post'), $this->payload(['mobile_number' => '82900000002']))
            ->assertStatus(422)->assertJsonValidationErrors('mobile_number');

        $this->post(route('nutritionist.update.post'), $this->payload(['mobile_number' => '82900000001']))
            ->assertSessionHas('success');
        $this->assertSame('Nutri Ficticia', $me->fresh()->name);
    }

    public function test_foto_png_valida_e_aceita(): void
    {
        Storage::fake('public');
        $this->actingAsNutritionist();

        $this->post(route('nutritionist.update.post'), $this->payload([
            'profile_picture' => UploadedFile::fake()->image('foto.png', 100, 100),
        ]))->assertSessionHas('success');
    }
}
