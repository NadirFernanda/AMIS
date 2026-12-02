<?php

namespace Tests\Feature;

use Database\Seeders\AboutContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_supplier_and_project_pages_explain_the_current_stage_without_exposing_records(): void
    {
        DB::table('fornecedores')->insert([
            'nome_empresa' => 'Fornecedor Confidencial',
            'pais' => 'Angola',
            'descricao' => 'Contacto interno da AMIS',
        ]);
        DB::table('projectos')->insert([
            'titulo' => 'Projecto Ainda Não Concluído',
            'descricao' => 'Registo interno da AMIS',
        ]);

        $this->get('/fornecedores')->assertOk()
            ->assertSee('Apoio na procura de fornecedores')
            ->assertDontSee('Fornecedor Confidencial');
        $this->get('/projectos')->assertOk()
            ->assertSee('Ainda não publicámos projectos concluídos')
            ->assertDontSee('Projecto Ainda Não Concluído');
        $this->post('/fornecedores/1/pedido')->assertNotFound();
    }

    public function test_luis_experience_appears_on_about_and_profile_pages(): void
    {
        $this->seed(AboutContentSeeder::class);

        $this->get('/sobre')->assertOk()
            ->assertSee('PHOSAGRO, KNAUF, ELEMET e METALINVEST');
        $this->get('/fundadores/puto-luis')->assertOk()
            ->assertSee('PHOSAGRO, KNAUF, ELEMET e METALINVEST');
    }
}
