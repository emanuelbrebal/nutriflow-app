<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_responde_200(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_helpers_criam_nutricionista_e_paciente_autenticados(): void
    {
        $nutritionist = $this->actingAsNutritionist();
        $this->assertNotNull($nutritionist->nutritionist);
        $this->assertAuthenticatedAs($nutritionist);

        $patient = $this->actingAsPatient();
        $this->assertNotNull($patient->patient);
        $this->assertAuthenticatedAs($patient);
    }
}
