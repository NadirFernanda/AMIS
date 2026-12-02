<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TrainingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_training_page_lists_the_catalogue_and_technology_courses(): void
    {
        $response = $this->get(route('training'));

        $response->assertOk()
            ->assertSee('Formação Profissional e Capacitação Técnica')
            ->assertSee('processamento e beneficiamento mineral')
            ->assertSee('Planeamento Mineiro')
            ->assertSee('Flotação de Minérios')
            ->assertSee('SIG Aplicado à Mineração')
            ->assertSee('Controlo de Qualidade e Metrologia')
            ->assertSee('Introdução à Programação com Python')
            ->assertSee('Engenharia Informática da cofundadora Fernanda')
            ->assertSee('18 cursos')
            ->assertSee('21 cursos')
            ->assertSee('15 cursos')
            ->assertSee('10 cursos')
            ->assertSee('6 cursos');

        $this->assertSame(70, substr_count($response->getContent(), '<details '));
    }

    public function test_training_inquiry_is_prefilled_and_saved_for_the_admin_inbox(): void
    {
        Mail::fake();
        $this->get(route('contact', ['servico' => 'formacao', 'curso' => 'Planeamento Mineiro']))
            ->assertOk()
            ->assertSee('value="formacao" selected', false)
            ->assertSee('Gostaria de receber informações sobre a formação: Planeamento Mineiro.');

        $this->post(route('contact.send'), [
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'formacao',
            'message' => 'Gostaria de receber informações sobre a formação: Planeamento Mineiro.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('mensagens', [
            'email' => 'ana@example.com',
            'subject' => 'formacao',
            'message' => 'Gostaria de receber informações sobre a formação: Planeamento Mineiro.',
        ]);
    }

    public function test_training_page_has_localized_navigation_and_introduction(): void
    {
        $this->withSession(['locale' => 'en'])->get(route('training'))
            ->assertOk()->assertSee('Professional Training and Technical Skills')
            ->assertSee('Course names and summaries are currently available in Portuguese.');

        $this->withSession(['locale' => 'fr'])->get(route('training'))
            ->assertOk()->assertSee('Formation Professionnelle et Compétences Techniques')
            ->assertSee('Les noms et résumés des cours sont actuellement disponibles en portugais.');
    }
}
