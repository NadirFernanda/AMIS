<?php

namespace Tests\Feature;

use App\Mail\ReplyToMessage;
use App\Models\Mensagem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminMessageReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_reply_from_the_inbox_with_smtp(): void
    {
        config(['mail.default' => 'smtp']);
        config(['mail.from.address' => 'geral@amis.ao']);
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $mensagem = Mensagem::create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Precisamos de apoio técnico.',
        ]);

        $this->actingAs($admin)->get(route('admin.mensagens.show', $mensagem))
            ->assertOk()->assertSee('Enviar Resposta');

        $this->actingAs($admin)->post(route('admin.mensagens.responder', $mensagem), [
            'resposta' => 'Vamos analisar o seu pedido e entrar em contacto.',
        ])->assertRedirect(route('admin.mensagens.show', $mensagem))
            ->assertSessionHas('success');

        Mail::assertSent(ReplyToMessage::class, fn ($mail) => $mail->hasTo('ana@example.com')
            && $mail->fromAddress === 'geral@amis.ao'
            && str_contains($mail->envelope()->subject, '[AMIS #'.$mensagem->id.']')
            && $mail->resposta === 'Vamos analisar o seu pedido e entrar em contacto.'
        );
        $this->assertDatabaseHas('mensagem_emails', [
            'mensagem_id' => $mensagem->id,
            'direction' => 'outbound',
            'status' => 'sent',
            'from_email' => 'geral@amis.ao',
            'to_email' => 'ana@example.com',
        ]);
        $this->actingAs($admin)->get(route('admin.mensagens.show', $mensagem))
            ->assertOk()->assertSee('De: geral@amis.ao')->assertSee('Vamos analisar o seu pedido e entrar em contacto.');
    }

    public function test_log_mailer_does_not_claim_that_a_reply_was_sent(): void
    {
        config(['mail.default' => 'log']);
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $mensagem = Mensagem::create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Precisamos de apoio técnico.',
        ]);

        $this->actingAs($admin)->get(route('admin.mensagens.show', $mensagem))
            ->assertOk()->assertSee('O envio de e-mail ainda não está configurado')
            ->assertDontSee('Enviar Resposta');

        $this->actingAs($admin)->post(route('admin.mensagens.responder', $mensagem), [
            'resposta' => 'Vamos analisar o seu pedido.',
        ])->assertSessionHas('error');

        Mail::assertNothingSent();
    }

    public function test_a_guest_cannot_send_a_reply(): void
    {
        $mensagem = Mensagem::create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Precisamos de apoio técnico.',
        ]);

        $this->post(route('admin.mensagens.responder', $mensagem), [
            'resposta' => 'Resposta não autorizada.',
        ])->assertRedirect(route('login'));
    }

    public function test_failed_smtp_attempt_is_visible_without_claiming_it_was_sent(): void
    {
        config(['mail.default' => 'smtp', 'mail.from.address' => 'geral@amis.ao']);
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('SMTP indisponível'));
        $admin = User::factory()->create(['role' => 'admin']);
        $mensagem = Mensagem::create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Precisamos de apoio técnico.',
        ]);

        $this->actingAs($admin)->post(route('admin.mensagens.responder', $mensagem), [
            'resposta' => 'Vamos analisar o seu pedido.',
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('mensagem_emails', [
            'mensagem_id' => $mensagem->id,
            'direction' => 'outbound',
            'status' => 'failed',
            'from_email' => 'geral@amis.ao',
        ]);
    }
}
