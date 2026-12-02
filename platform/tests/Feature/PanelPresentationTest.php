<?php

namespace Tests\Feature;

use App\Models\Mensagem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PanelPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_explains_the_shared_access_without_advertising_unavailable_features(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Um acesso para a equipa e os clientes.')
            ->assertSee('data-lucide="at-sign"', false)
            ->assertDontSee('Suporte técnico dedicado 24h via chat')
            ->assertDontSee('fornecedores de equipamento verificados');
    }

    public function test_client_dashboard_shows_account_data_without_sample_activity(): void
    {
        $client = User::factory()->create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'empresa' => 'Mina Exemplo',
            'role' => 'cliente',
            'status' => 'ativo',
        ]);

        $this->actingAs($client)->get(route('cliente.dashboard'))
            ->assertOk()
            ->assertSee('Dados da conta')
            ->assertSee('Mina Exemplo')
            ->assertSee('Formação técnica')
            ->assertDontSee('Certificados')
            ->assertDontSee('Perfil em revisão');
    }

    public function test_admin_dashboard_lists_actual_messages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Mensagem::create([
            'name' => 'Cliente de Teste',
            'email' => 'cliente@example.com',
            'subject' => 'consultoria',
            'message' => 'Preciso de uma proposta.',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pedidos recebidos pelo site')
            ->assertSee('Cliente de Teste')
            ->assertSee('data-lucide="inbox"', false);
    }
}
