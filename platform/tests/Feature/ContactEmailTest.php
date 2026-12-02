<?php

namespace Tests\Feature;

use App\Mail\NewMessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_request_is_saved_and_notifies_the_team(): void
    {
        config(['mail.notification_address' => 'info@amis.ao']);
        Mail::fake();

        $this->post('/contacto', [
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'company' => 'Mina Exemplo',
            'subject' => 'equipamentos',
            'message' => 'Precisamos de apoio na escolha de equipamentos.',
        ])->assertRedirect('/contacto');

        $this->assertDatabaseHas('mensagens', [
            'email' => 'ana@example.com',
            'subject' => 'equipamentos',
        ]);

        Mail::assertSent(NewMessageNotification::class, fn ($mail) =>
            $mail->mensagem->email === 'ana@example.com'
            && $mail->hasTo('info@amis.ao')
        );
    }

    public function test_contact_request_remains_available_when_email_fails(): void
    {
        config(['mail.notification_address' => 'info@amis.ao']);
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('SMTP indisponível'));

        $this->post('/contacto', [
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Precisamos de apoio técnico para a operação.',
        ])->assertRedirect('/contacto');

        $this->assertDatabaseHas('mensagens', ['email' => 'ana@example.com']);
    }
}
