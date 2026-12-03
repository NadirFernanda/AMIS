<?php

namespace App\Support;

use App\Models\Mensagem;
use App\Models\MensagemEmail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ResendInboundMessageImporter
{
    public function import(array $event): void
    {
        $id = data_get($event, 'data.email_id');
        if (! is_string($id) || ! preg_match('/^[a-zA-Z0-9-]{10,80}$/', $id)) {
            throw new RuntimeException('Identificador de e-mail inválido.');
        }

        $inboxId = data_get($event, 'data.inbox_id');
        $threadId = data_get($event, 'data.thread_id');
        $isInbox = ($event['type'] ?? null) === 'inbox.email.received';
        if ($isInbox && (! $this->validId($inboxId) || ! $this->validId($threadId))) {
            throw new RuntimeException('Identificador de Inbox inválido.');
        }
        $threadId = $this->validId($threadId) ? $threadId : null;

        if (DB::table('resend_imports')->where('provider_email_id', $id)->exists()) {
            $this->enrichThread($id, $threadId);

            return;
        }

        $key = (string) config('services.resend.inbound_key');
        if ($key === '') {
            throw new RuntimeException('RESEND_INBOUND_API_KEY não configurada.');
        }

        $path = $isInbox
            ? "inboxes/{$inboxId}/threads/{$threadId}/emails/{$id}"
            : "emails/receiving/{$id}";
        $email = Http::withToken($key)->acceptJson()->timeout(15)
            ->get('https://api.resend.com/'.$path)->throw()->json();
        if (! is_array($email)) {
            throw new RuntimeException('O Resend não devolveu o conteúdo do e-mail.');
        }

        if ($isInbox && empty($email['headers'])) {
            // Inbox thread emails omit the original headers. The Receiving API
            // may provide In-Reply-To, which links a changed subject to the request.
            try {
                $received = Http::withToken($key)->acceptJson()->timeout(10)
                    ->get("https://api.resend.com/emails/receiving/{$id}");
                if ($received->successful() && is_array($received->json('headers'))) {
                    $email['headers'] = $received->json('headers');
                }
            } catch (Throwable) {
                // The Inbox response still contains the full body and can be imported.
            }
        }

        $this->store($id, $threadId, $email, $event);
    }

    private function store(string $id, ?string $threadId, array $email, array $event): void
    {
        $fromRaw = (string) ($email['from'] ?? data_get($event, 'data.email.from') ?? data_get($event, 'data.from') ?? '');
        $from = $this->address($fromRaw);
        if (! $from) {
            throw new RuntimeException('Remetente inválido no e-mail recebido.');
        }

        $recipients = $email['to'] ?? data_get($event, 'data.email.to') ?? data_get($event, 'data.to') ?? [];
        if (! is_array($recipients)) {
            $recipients = [$recipients];
        }
        $to = implode(', ', array_map('strval', $recipients));
        $receivedFor = $email['received_for'] ?? data_get($event, 'data.received_for') ?? [];
        $allRecipients = array_merge($recipients, is_array($receivedFor) ? $receivedFor : [$receivedFor]);
        $domain = strtolower((string) config('services.resend.inbound_domain'));
        if ($domain === '' || ! collect($allRecipients)->contains(fn ($address) => str_ends_with((string) $this->address((string) $address), '@'.$domain))) {
            DB::table('resend_imports')->insertOrIgnore(['provider_email_id' => $id, 'created_at' => now(), 'updated_at' => now()]);

            return;
        }
        $commercialAddress = strtolower((string) config('mail.commercial_address'));
        $mailbox = $commercialAddress !== '' && collect($allRecipients)->contains(
            fn ($address) => $this->address((string) $address) === $commercialAddress
        ) ? 'comercial' : 'geral';
        $subject = (string) ($email['subject'] ?? data_get($event, 'data.email.subject') ?? data_get($event, 'data.subject') ?? '(Sem assunto)');
        $html = is_string($email['html'] ?? null) ? $email['html'] : null;
        $body = is_string($email['text'] ?? null) ? $email['text'] : '';
        if (trim($body) === '' && $html !== null) {
            $body = html_entity_decode(strip_tags(preg_replace('/<\s*br\s*\/?\s*>/i', "\n", $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        if (trim($body) === '') {
            $body = '[E-mail sem texto]';
        }

        $messageId = $this->messageId($email['message_id'] ?? data_get($event, 'data.email.message_id') ?? data_get($event, 'data.message_id'));
        $headers = is_array($email['headers'] ?? null) ? array_change_key_case($email['headers'], CASE_LOWER) : [];
        $receivedAt = $email['received_at'] ?? $email['created_at'] ?? data_get($event, 'data.email.received_at') ?? data_get($event, 'data.created_at') ?? now();
        $when = Carbon::parse($receivedAt);
        $attachments = is_array($email['attachments'] ?? null) ? $email['attachments'] : [];

        // The application's own form notification is already visible as a request.
        if (str_ends_with($from, '@'.$domain)
            && str_starts_with($subject, 'Novo pedido no site AMIS:')) {
            DB::table('resend_imports')->insertOrIgnore(['provider_email_id' => $id, 'created_at' => now(), 'updated_at' => now()]);

            return;
        }

        DB::transaction(function () use ($id, $threadId, $fromRaw, $from, $to, $subject, $body, $html, $messageId, $headers, $when, $attachments, $mailbox) {
            $inserted = DB::table('resend_imports')->insertOrIgnore([
                'provider_email_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if (! $inserted) {
                $this->enrichThread($id, $threadId);

                return;
            }

            $mensagem = $this->findConversation($threadId, $headers, $subject, $from, $mailbox);
            if (! $mensagem) {
                $name = trim(preg_replace('/<[^>]*>\s*$/', '', $fromRaw), " \t\n\r\0\x0B\"");
                $mensagem = Mensagem::create([
                    'name' => Str::limit($name ?: $from, 100, ''),
                    'email' => $from,
                    'subject' => 'outro',
                    'message' => Str::limit($body, 60000, ''),
                    'source' => 'email',
                    'email_subject' => Str::limit($subject, 250, ''),
                    'received_to_email' => Str::limit($to, 250, ''),
                    'provider_email_id' => $id,
                    'provider_thread_id' => $threadId,
                    'internet_message_id' => $messageId,
                    'last_activity_at' => $when,
                    'lida' => false,
                    'mailbox' => $mailbox,
                ]);
            } else {
                if (! $mensagem->last_activity_at || $when->greaterThan($mensagem->last_activity_at)) {
                    $mensagem->update(['last_activity_at' => $when]);
                }
            }

            $mensagem->emails()->create([
                'direction' => 'inbound',
                'status' => 'received',
                'from_email' => $from,
                'to_email' => $to,
                'subject' => $subject,
                'body' => $body,
                'html_body' => $html,
                'internet_message_id' => $messageId,
                'provider_email_id' => $id,
                'provider_thread_id' => $threadId,
                'attachments' => $attachments,
                'occurred_at' => $when,
            ]);
        });
    }

    private function findConversation(?string $threadId, array $headers, string $subject, string $from, string $mailbox): ?Mensagem
    {
        if ($threadId) {
            $root = Mensagem::mailbox($mailbox)->where('provider_thread_id', $threadId)->first();
            if ($root) {
                return $root;
            }

            $email = MensagemEmail::where('provider_thread_id', $threadId)->whereHas('mensagem', fn ($query) => $query->mailbox($mailbox))->first();
            if ($email) {
                return $email->mensagem;
            }
        }

        $references = implode(' ', array_map(fn ($value) => is_array($value) ? implode(' ', $value) : (string) $value, [
            $headers['in-reply-to'] ?? '', $headers['references'] ?? '',
        ]));
        preg_match_all('/<[^<>]+>/', $references, $ids);
        foreach ($ids[0] as $reference) {
            $root = Mensagem::mailbox($mailbox)->where('internet_message_id', $reference)->first();
            if ($root) {
                return $root;
            }

            $email = MensagemEmail::where('internet_message_id', $reference)->whereHas('mensagem', fn ($query) => $query->mailbox($mailbox))->first();
            if ($email) {
                return $email->mensagem;
            }
        }

        if (preg_match('/\[AMIS\s*#(\d+)\]/i', $subject, $match)) {
            $root = Mensagem::find((int) $match[1]);
            if ($root && $root->mailbox === $mailbox && strtolower($root->email) === strtolower($from)) {
                return $root;
            }
        }

        return null;
    }

    private function enrichThread(string $id, ?string $threadId): void
    {
        if (! $threadId) {
            return;
        }

        Mensagem::where('provider_email_id', $id)->whereNull('provider_thread_id')->update(['provider_thread_id' => $threadId]);
        MensagemEmail::where('provider_email_id', $id)->whereNull('provider_thread_id')->update(['provider_thread_id' => $threadId]);
    }

    private function validId(mixed $id): bool
    {
        return is_string($id) && (bool) preg_match('/^[a-zA-Z0-9-]{10,80}$/', $id);
    }

    private function address(string $raw): ?string
    {
        $email = preg_match('/<([^<>]+)>\s*$/', $raw, $match) ? $match[1] : trim($raw);

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? strtolower($email) : null;
    }

    private function messageId(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return '<'.trim($value, " \t\n\r\0\x0B<>").'>';
    }
}
