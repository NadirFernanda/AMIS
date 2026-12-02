<?php

namespace Tests\Feature;

use App\Models\Mensagem;
use App\Models\MensagemEmail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ResendConversationWebhookTest extends TestCase
{
    use RefreshDatabase;

    private string $secret = 'whsec_c2VjcmV0';

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config([
            'services.resend.webhook_secret' => $this->secret,
            'services.resend.inbound_key' => 're_private_test',
            'services.resend.inbound_domain' => 'amis.ao',
            'mail.default' => 'smtp',
            'mail.from.address' => 'geral@amis.ao',
        ]);
    }

    public function test_inbox_replies_are_linked_to_the_request_shown_and_not_duplicated(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $mensagem = Mensagem::create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Preciso de uma proposta.',
        ]);

        $this->actingAs($admin)->post(route('admin.mensagens.responder', $mensagem), [
            'resposta' => 'Boa tarde, envio a proposta amanhã.',
        ])->assertSessionHas('success');

        $inboxId = 'b3e2b2b6-3f0e-4c8e-9ad3-2f43a1e2c7f1';
        $threadId = '7c1f0a2e-5d3b-4e8a-9f61-2b8d4c6e1a90';
        $emailId = '4ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        Http::fake([
            "api.resend.com/inboxes/{$inboxId}/threads/{$threadId}/emails/{$emailId}" => Http::response([
                'id' => $emailId,
                'from' => 'Ana Silva <ana@example.com>',
                'to' => ['geral@amis.ao'],
                'subject' => "Re: Consultoria [AMIS #{$mensagem->id}]",
                'text' => 'Obrigado. Aguardo a proposta.',
                'message_id' => '<ana-reply@example.com>',
                'received_at' => now()->toIso8601String(),
            ]),
            "api.resend.com/emails/receiving/{$emailId}" => Http::response([], 404),
        ]);

        $event = [
            'type' => 'inbox.email.received',
            'data' => ['email_id' => $emailId, 'inbox_id' => $inboxId, 'thread_id' => $threadId],
        ];
        $this->postSigned($event)->assertNoContent();
        $this->postSigned($event)->assertNoContent();

        $this->assertDatabaseCount('mensagens', 1);
        $this->assertDatabaseCount('mensagem_emails', 2);
        $this->assertDatabaseHas('mensagem_emails', [
            'mensagem_id' => $mensagem->id,
            'direction' => 'inbound',
            'from_email' => 'ana@example.com',
            'body' => 'Obrigado. Aguardo a proposta.',
        ]);
        $this->actingAs($admin)->get(route('admin.mensagens.index'))
            ->assertOk()->assertSee('Nova resposta do cliente');
        $this->actingAs($admin)->get(route('admin.mensagens.show', $mensagem))
            ->assertOk()->assertSee('De: geral@amis.ao')->assertSee('Obrigado. Aguardo a proposta.');
        $this->assertNotNull(MensagemEmail::where('provider_email_id', $emailId)->first()?->read_at);
    }

    public function test_unmatched_inbound_email_becomes_a_new_conversation(): void
    {
        $id = '5ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        Http::fake(["api.resend.com/emails/receiving/{$id}" => Http::response([
            'id' => $id,
            'from' => 'Novo Cliente <novo@example.com>',
            'to' => ['geral@amis.ao'],
            'subject' => 'Consulta espontânea',
            'text' => 'Gostaria de falar com a equipa.',
            'message_id' => '<new@example.com>',
            'created_at' => now()->toIso8601String(),
        ])]);

        $this->postSigned(['type' => 'email.received', 'data' => ['email_id' => $id]])->assertNoContent();

        $this->assertDatabaseHas('mensagens', ['email' => 'novo@example.com', 'source' => 'email', 'provider_email_id' => $id]);
        $this->assertDatabaseHas('mensagem_emails', ['direction' => 'inbound', 'body' => 'Gostaria de falar com a equipa.']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.mensagens.show', Mensagem::first()))
            ->assertOk()->assertSee('Consulta espontânea')->assertSee('Gostaria de falar com a equipa.');
    }

    public function test_invalid_signature_is_rejected_before_fetching_email(): void
    {
        Http::fake();
        $this->withHeaders([
            'svix-id' => 'msg_bad',
            'svix-timestamp' => (string) time(),
            'svix-signature' => 'v1,invalid',
        ])->postJson('/webhooks/resend', ['type' => 'email.received', 'data' => ['email_id' => '4ef9a417-02e9-4d39-ad75-9611e0fcc33c']])
            ->assertUnauthorized();
        Http::assertNothingSent();
        $this->assertDatabaseCount('mensagens', 0);
    }

    public function test_reconciliation_imports_a_missed_webhook(): void
    {
        $id = '6ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        Http::fake([
            "api.resend.com/emails/receiving/{$id}" => Http::response([
                'id' => $id,
                'from' => 'ana@example.com',
                'to' => ['geral@amis.ao'],
                'subject' => 'Pedido sem webhook',
                'text' => 'Quero consultar os serviços.',
            ]),
            'api.resend.com/emails/receiving?*' => Http::response([
                'object' => 'list',
                'has_more' => false,
                'data' => [['id' => $id]],
            ]),
        ]);

        $this->artisan('resend:sync-inbox', ['--all' => true])->assertSuccessful();
        $this->artisan('resend:sync-inbox', ['--all' => true])->assertSuccessful();

        $this->assertDatabaseCount('mensagens', 1);
        $this->assertDatabaseCount('mensagem_emails', 1);
        $this->assertDatabaseHas('mensagens', ['provider_email_id' => $id, 'email' => 'ana@example.com']);
    }

    public function test_reconciliation_continues_after_an_email_fetch_fails(): void
    {
        $failedId = '6ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        $goodId = '7ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        Http::fake([
            "api.resend.com/emails/receiving/{$failedId}" => Http::response([], 503),
            "api.resend.com/emails/receiving/{$goodId}" => Http::response([
                'id' => $goodId,
                'from' => 'cliente@example.com',
                'to' => ['geral@amis.ao'],
                'subject' => 'Pedido',
                'text' => 'Boa tarde, preciso de ajuda.',
            ]),
            'api.resend.com/emails/receiving?*' => Http::response([
                'has_more' => false,
                'data' => [['id' => $goodId], ['id' => $failedId]],
            ]),
        ]);

        $this->artisan('resend:sync-inbox', ['--all' => true])->assertFailed();

        $this->assertDatabaseHas('mensagens', ['provider_email_id' => $goodId]);
        $this->assertDatabaseMissing('resend_imports', ['provider_email_id' => $failedId]);
    }

    public function test_changed_subject_still_matches_the_sent_message_id(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $mensagem = Mensagem::create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Preciso de uma proposta.',
        ]);
        $this->actingAs($admin)->post(route('admin.mensagens.responder', $mensagem), [
            'resposta' => 'Enviaremos a proposta.',
        ])->assertSessionHas('success');
        $sentId = $mensagem->emails()->first()->internet_message_id;
        $id = '7ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        Http::fake(["api.resend.com/emails/receiving/{$id}" => Http::response([
            'id' => $id,
            'from' => 'ana@example.com',
            'to' => ['geral@amis.ao'],
            'subject' => 'Mudança de assunto',
            'text' => 'Tenho outra pergunta sobre a mesma proposta.',
            'headers' => ['in-reply-to' => $sentId],
        ])]);

        $this->postSigned(['type' => 'email.received', 'data' => ['email_id' => $id]])->assertNoContent();

        $this->assertDatabaseCount('mensagens', 1);
        $this->assertDatabaseHas('mensagem_emails', [
            'mensagem_id' => $mensagem->id,
            'provider_email_id' => $id,
            'body' => 'Tenho outra pergunta sobre a mesma proposta.',
        ]);
    }

    public function test_failed_content_fetch_is_retried_without_marking_the_email_imported(): void
    {
        $id = '8ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        Http::fake(["api.resend.com/emails/receiving/{$id}" => Http::response([], 503)]);

        $this->postSigned(['type' => 'email.received', 'data' => ['email_id' => $id]])->assertStatus(500);

        $this->assertDatabaseCount('resend_imports', 0);
        $this->assertDatabaseCount('mensagens', 0);
    }

    public function test_admin_can_open_an_attachment_from_the_conversation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $mensagem = Mensagem::create([
            'name' => 'Ana Silva',
            'email' => 'ana@example.com',
            'subject' => 'consultoria',
            'message' => 'Segue o documento.',
        ]);
        $emailId = '9ef9a417-02e9-4d39-ad75-9611e0fcc33c';
        $attachmentId = '2a0c9ce0-3112-4728-976e-47ddcd16a318';
        $email = $mensagem->emails()->create([
            'direction' => 'inbound',
            'status' => 'received',
            'from_email' => 'ana@example.com',
            'to_email' => 'geral@amis.ao',
            'subject' => 'Documento',
            'body' => 'Segue o documento.',
            'provider_email_id' => $emailId,
            'attachments' => [['id' => $attachmentId, 'filename' => 'documento.pdf']],
        ]);
        Http::fake(["api.resend.com/emails/receiving/{$emailId}/attachments/{$attachmentId}" => Http::response([
            'download_url' => 'https://cdn.resend.app/signed-documento.pdf',
        ])]);

        $url = route('admin.mensagens.anexos', [$mensagem, $email, $attachmentId]);
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($admin)->get($url)->assertRedirect('https://cdn.resend.app/signed-documento.pdf');
    }

    private function postSigned(array $event)
    {
        $body = json_encode($event, JSON_THROW_ON_ERROR);
        $timestamp = (string) time();
        $id = 'msg_amis_test';
        $signature = base64_encode(hash_hmac('sha256', $id.'.'.$timestamp.'.'.$body, base64_decode(substr($this->secret, 6)), true));

        return $this->call('POST', '/webhooks/resend', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_SVIX_ID' => $id,
            'HTTP_SVIX_TIMESTAMP' => $timestamp,
            'HTTP_SVIX_SIGNATURE' => 'v1,'.$signature,
        ], $body);
    }
}
