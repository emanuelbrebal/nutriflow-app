<?php

namespace Tests\Feature\Middleware;

use App\Enums\StatusEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoutesAndSharedPropsTest extends TestCase
{
    use RefreshDatabase;

    public function test_todas_as_rotas_apontam_para_controller_e_metodo_existentes(): void
    {
        $verificadas = 0;

        foreach (Route::getRoutes() as $route) {
            $action = $route->getAction('controller');
            if (! is_string($action)) {
                continue;
            }

            [$class, $method] = str_contains($action, '@') ? explode('@', $action) : [$action, '__invoke'];

            $this->assertTrue(class_exists($class), "Rota {$route->uri()}: controller {$class} não existe");
            $this->assertTrue(method_exists($class, $method), "Rota {$route->uri()}: método {$class}::{$method} não existe");
            $verificadas++;
        }

        $this->assertGreaterThan(10, $verificadas);
    }

    public function test_props_compartilhadas_nao_vazam_dados_sensiveis(): void
    {
        $this->actingAsPatient()->refresh(); // carrega todas as colunas, como um usuário vindo do banco

        $props = $this->get(route('user.my-profile'))->assertOk()->original->getData()['page']['props'];

        $this->assertArrayNotHasKey('quote', $props);
        $this->assertEqualsCanonicalizing(
            ['id', 'name', 'email', 'account_type', 'plan_level', 'account_status', 'profile_picture_path', 'user_code', 'plan_label', 'account_type_label'],
            array_keys($props['auth']['user'])
        );
        $this->assertStringNotContainsString('password', json_encode($props['auth']));
        $this->assertStringNotContainsString('remember_token', json_encode($props['auth']));
    }

    public function test_excluir_conta_com_sucesso_termina_no_login_com_mensagem(): void
    {
        $user = $this->actingAsPatient();

        $this->post(route('user.delete'), ['current_password' => 'password'])
            ->assertRedirect(route('login.redirect'))
            ->assertSessionHas('success');

        $this->assertGuest();
        $this->assertSame(StatusEnum::Inactive, $user->fresh()->account_status);
        $this->assertNotNull($user->fresh()->anonymized_at);
    }

    public function test_rotas_fantasma_foram_removidas(): void
    {
        foreach (['user.my-meals', 'user.progresses', 'user.analysis', 'user.delete.post', 'payment.redirect'] as $name) {
            $this->assertFalse(Route::has($name), "Rota {$name} não deveria existir");
        }
    }
}
