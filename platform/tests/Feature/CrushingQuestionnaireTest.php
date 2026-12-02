<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewMessageNotification;
use Tests\TestCase;

class CrushingQuestionnaireTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_company_can_submit_the_questionnaire_to_the_admin_inbox(): void
    {
        config(['mail.notification_address' => 'info@amis.ao']);
        Mail::fake();

        $this->get('/questionario-britagem-crivagem')
            ->assertOk()
            ->assertSee('name="capacity_t_h"', false);

        $this->post('/questionario-britagem-crivagem', [
            'company' => 'Mina Exemplo',
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'project_type' => 'expansao',
            'support' => ['consultoria', 'equipamento'],
            'objective' => 'Precisamos aumentar a capacidade do circuito existente.',
            'material' => 'Granito',
            'capacity_t_h' => 150,
            'target_fractions' => '0–5 mm e 5–20 mm',
        ])->assertRedirect(route('questionnaire.crushing'));

        $this->assertDatabaseHas('mensagens', [
            'empresa' => 'Mina Exemplo',
            'email' => 'ana@example.com',
            'subject' => 'britagem_crivagem',
            'lida' => 0,
        ]);

        $message = \App\Models\Mensagem::firstOrFail()->message;
        $this->assertStringContainsString('Capacidade requerida (t/h): 150', $message);
        $this->assertStringContainsString('Tipo de projeto: Expansão da produção', $message);
        $this->assertStringContainsString('Frações pretendidas: 0–5 mm e 5–20 mm', $message);
        Mail::assertSent(NewMessageNotification::class, fn ($mail) =>
            $mail->mensagem->subject === 'britagem_crivagem'
            && $mail->hasTo('info@amis.ao')
        );
    }

    public function test_invalid_capacity_does_not_create_a_request(): void
    {
        $this->post('/questionario-britagem-crivagem', [
            'company' => 'Mina Exemplo',
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'objective' => 'Precisamos aumentar a capacidade do circuito existente.',
            'material' => 'Granito',
            'capacity_t_h' => -10,
        ])->assertSessionHasErrors('capacity_t_h');

        $this->assertDatabaseCount('mensagens', 0);
    }
}
