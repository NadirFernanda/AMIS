<?php

namespace Tests\Feature;

use App\Mail\ReplyToMessage;
use App\Models\Mensagem;
use App\Models\User;
use App\Support\ResendInboundMessageImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CommercialInboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_commercial_user_only_accesses_commercial_messages_and_replies_from_its_address(): void
    {
        config(['mail.default' => 'smtp', 'mail.from.address' => 'geral@amis.ao', 'mail.commercial_address' => 'comercial@amis.ao']);
        Mail::fake();
        $user = User::factory()->create(['role' => 'comercial']);
        $general = Mensagem::create(['name' => 'Geral', 'email' => 'geral@example.com', 'subject' => 'outro', 'message' => 'Mensagem geral.']);
        $commercial = Mensagem::create(['name' => 'Proposta', 'email' => 'proposta@example.com', 'subject' => 'consultoria', 'message' => 'Quero uma proposta.', 'mailbox' => 'comercial']);

        $this->actingAs($user)->get(route('comercial.mensagens.index'))
            ->assertOk()->assertSee('proposta@example.com')->assertDontSee('geral@example.com');
        $this->actingAs($user)->get(route('admin.mensagens.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.clientes.index'))->assertForbidden();
        $this->actingAs($user)->get(route('comercial.mensagens.show', $general))->assertNotFound();
        $this->actingAs($user)->post(route('comercial.mensagens.responder', $general), ['resposta' => 'Resposta indevida.'])->assertNotFound();
        $this->actingAs($user)->delete(route('comercial.mensagens.destroy', $general))->assertNotFound();
        $this->actingAs($user)->get('/cliente/dashboard')->assertRedirect(route('comercial.mensagens.index'));

        $this->actingAs($user)->post(route('comercial.mensagens.responder', $commercial), ['resposta' => 'Enviaremos a proposta.'])
            ->assertRedirect(route('comercial.mensagens.show', $commercial))->assertSessionHas('success');
        Mail::assertSent(ReplyToMessage::class, fn ($mail) => $mail->hasTo('proposta@example.com') && $mail->fromAddress === 'comercial@amis.ao');
        $this->assertDatabaseHas('mensagem_emails', ['mensagem_id' => $commercial->id, 'from_email' => 'comercial@amis.ao', 'status' => 'sent']);

        $this->actingAs($user)->delete(route('comercial.mensagens.destroy', $commercial))
            ->assertRedirect(route('comercial.mensagens.index'));
        $this->assertDatabaseMissing('mensagens', ['id' => $commercial->id]);
        $this->assertDatabaseHas('mensagens', ['id' => $general->id]);
    }

    public function test_inbound_commercial_email_is_imported_to_separate_box_even_with_general_reference(): void
    {
        config(['services.resend.inbound_key' => 're_test', 'services.resend.inbound_domain' => 'amis.ao', 'mail.commercial_address' => 'comercial@amis.ao']);
        $general = Mensagem::create(['name' => 'Ana', 'email' => 'ana@example.com', 'subject' => 'consultoria', 'message' => 'Pedido geral.']);
        $id = '5ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        Http::fake(["api.resend.com/emails/receiving/{$id}" => Http::response([
            'from' => 'Ana <ana@example.com>',
            'to' => ['comercial@amis.ao'],
            'subject' => "Re: Consultoria [AMIS #{$general->id}]",
            'text' => 'Quero falar com o comercial.',
        ])]);

        app(ResendInboundMessageImporter::class)->import(['type' => 'email.received', 'data' => ['email_id' => $id]]);

        $this->assertDatabaseCount('mensagens', 2);
        $this->assertDatabaseHas('mensagens', ['provider_email_id' => $id, 'mailbox' => 'comercial']);
        $this->assertDatabaseMissing('mensagem_emails', ['mensagem_id' => $general->id]);
    }

    public function test_admin_has_separate_general_and_commercial_boxes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $general = Mensagem::create(['name' => 'Geral', 'email' => 'geral@example.com', 'subject' => 'outro', 'message' => 'Mensagem geral.']);
        $commercial = Mensagem::create(['name' => 'Proposta', 'email' => 'proposta@example.com', 'subject' => 'consultoria', 'message' => 'Quero uma proposta.', 'mailbox' => 'comercial']);

        $this->actingAs($admin)->get(route('admin.mensagens.index'))
            ->assertOk()->assertSee('geral@example.com')->assertDontSee('proposta@example.com');
        $this->actingAs($admin)->get(route('comercial.mensagens.index'))
            ->assertOk()->assertSee('proposta@example.com')->assertDontSee('geral@example.com');
        $this->actingAs($admin)->get(route('admin.mensagens.show', $commercial))->assertNotFound();
        $this->actingAs($admin)->get(route('comercial.mensagens.show', $general))->assertNotFound();
    }
}
