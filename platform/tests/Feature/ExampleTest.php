<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertDontSee('Fornecedores em Destaque')
            ->assertDontSee('Projectos em Destaque');
    }

    public function test_supplier_and_project_pages_redirect_to_current_services(): void
    {
        $this->get('/fornecedores')->assertRedirect('/contacto');
        $this->get('/projectos')->assertRedirect('/servicos');
        $this->post('/fornecedores/1/pedido')->assertNotFound();
    }
}
