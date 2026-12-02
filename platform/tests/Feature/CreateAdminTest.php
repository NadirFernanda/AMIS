<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Mensagem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_be_created_interactively_and_open_the_inbox(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nome do administrador', 'Fernanda')
            ->expectsQuestion('E-mail do administrador', 'fernanda@example.com')
            ->expectsQuestion('Palavra-passe (mínimo 12 caracteres)', 'UmaSenhaForte123!')
            ->expectsQuestion('Confirmar palavra-passe', 'UmaSenhaForte123!')
            ->assertExitCode(0);

        $admin = User::where('email', 'fernanda@example.com')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('UmaSenhaForte123!', $admin->password));

        $this->post('/login', [
            'email' => 'fernanda@example.com',
            'password' => 'UmaSenhaForte123!',
        ])->assertRedirect(route('admin.dashboard'));

        Mensagem::create([
            'name' => 'Cliente Exemplo',
            'email' => 'cliente@example.com',
            'subject' => 'consultoria',
            'message' => 'Pedido de apoio para operação mineira.',
        ]);

        $this->get('/cliente/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->get('/')->assertOk()->assertSee('Painel Admin');
        $this->get('/admin/dashboard')->assertOk()
            ->assertSee('Pedidos recebidos pelo site')
            ->assertSee('Cliente Exemplo')
            ->assertSee('por ler');
        $this->get('/admin/mensagens')->assertOk();
    }
}
