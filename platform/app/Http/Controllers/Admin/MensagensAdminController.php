<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReplyToMessage;
use App\Models\Mensagem;
use App\Models\MensagemEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class MensagensAdminController extends Controller
{
    public function index()
    {
        $mensagens = Mensagem::query()
            ->mailbox($this->mailbox())
            ->with('fornecedor')
            ->withExists(['emails as has_unread_reply' => fn ($query) => $query->where('direction', 'inbound')->whereNull('read_at')])
            ->orderByRaw('COALESCE(last_activity_at, created_at) DESC')
            ->paginate(20);
        $naoLidas = Mensagem::mailbox($this->mailbox())->naoLidas()->count();

        return view('admin.mensagens.index', compact('mensagens', 'naoLidas'));
    }

    public function show(Mensagem $mensagem)
    {
        $this->authorizeMailbox($mensagem);
        if (! $mensagem->lida) {
            $mensagem->update(['lida' => true]);
        }
        $mensagem->emails()->where('direction', 'inbound')->whereNull('read_at')->update(['read_at' => now()]);
        $mensagem->load(['emails' => fn ($query) => $query->orderByRaw('COALESCE(occurred_at, created_at) ASC')]);

        return view('admin.mensagens.show', compact('mensagem'));
    }

    public function responder(Request $request, Mensagem $mensagem): RedirectResponse
    {
        $this->authorizeMailbox($mensagem);
        $validated = $request->validate([
            'resposta' => ['required', 'string', 'min:5', 'max:10000'],
        ]);

        if (! in_array(config('mail.default'), ['smtp', 'resend'], true)) {
            return back()->withInput()->with('error', 'O envio de e-mail ainda não está configurado no servidor.');
        }

        $from = (string) ($this->mailbox() === 'comercial' ? config('mail.commercial_address') : config('mail.from.address'));
        if (! filter_var($from, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput()->with('error', 'O endereço de envio não está configurado corretamente.');
        }

        $lastEmail = $mensagem->emails()->whereNotNull('internet_message_id')->latest('id')->first();
        $replyToId = $lastEmail?->internet_message_id ?? $mensagem->internet_message_id;
        $messageId = '<amis-'.Str::uuid().'@'.substr(strrchr($from, '@'), 1).'>';
        $sentEmail = $mensagem->emails()->create([
            'direction' => 'outbound',
            'status' => 'sending',
            'from_email' => $from,
            'to_email' => $mensagem->email,
            'subject' => 'Re: '.$mensagem->subject_label.' [AMIS #'.$mensagem->id.']',
            'body' => $validated['resposta'],
            'internet_message_id' => $messageId,
        ]);

        try {
            Mail::to($mensagem->email)->send(new ReplyToMessage($mensagem, $validated['resposta'], $from, $messageId, $replyToId));
        } catch (Throwable $exception) {
            $sentEmail->update(['status' => 'failed']);
            Log::error('Não foi possível enviar a resposta a uma mensagem.', [
                'mensagem_id' => $mensagem->id,
                'exception' => $exception,
            ]);

            return back()->withInput()->with('error', 'Não foi possível enviar a resposta. Verifique a configuração de e-mail e tente novamente.');
        }

        try {
            $sentEmail->update(['status' => 'sent', 'occurred_at' => now()]);
            $mensagem->update(['last_activity_at' => now()]);
        } catch (Throwable $exception) {
            Log::error('O e-mail foi aceite para envio, mas o histórico não foi atualizado.', [
                'mensagem_id' => $mensagem->id,
                'email_id' => $sentEmail->id,
                'exception' => $exception,
            ]);

            return redirect()->route($this->route('show'), $mensagem)
                ->with('error', 'O e-mail pode ter sido enviado, mas não foi possível atualizar o histórico. Verifique no Resend antes de tentar novamente.');
        }

        return redirect()->route($this->route('show'), $mensagem)
            ->with('success', 'Resposta enviada por e-mail para '.$mensagem->email.'.');
    }

    public function marcarLida(Mensagem $mensagem)
    {
        $this->authorizeMailbox($mensagem);
        $mensagem->update(['lida' => ! $mensagem->lida]);

        return back()->with('success', 'Estado da mensagem atualizado.');
    }

    public function downloadAttachment(Mensagem $mensagem, MensagemEmail $email, string $attachmentId)
    {
        $this->authorizeMailbox($mensagem);
        abort_unless($email->mensagem_id === $mensagem->id && $email->direction === 'inbound', 404);
        abort_unless(collect($email->attachments)->contains(fn ($attachment) => ($attachment['id'] ?? null) === $attachmentId), 404);
        abort_unless($email->provider_email_id && preg_match('/^[a-zA-Z0-9-]{10,80}$/', $attachmentId), 404);

        $key = (string) config('services.resend.inbound_key');
        abort_if($key === '', 503, 'A consulta de anexos ainda não está configurada.');

        $details = Http::withToken($key)->acceptJson()->timeout(15)
            ->get("https://api.resend.com/emails/receiving/{$email->provider_email_id}/attachments/{$attachmentId}")
            ->throw()->json();
        $url = $details['download_url'] ?? null;
        abort_unless(is_string($url) && str_starts_with($url, 'https://'), 502, 'O Resend não devolveu o anexo.');

        return redirect()->away($url);
    }

    public function destroy(Mensagem $mensagem)
    {
        $this->authorizeMailbox($mensagem);
        $mensagem->delete();

        return redirect()->route($this->route('index'))
            ->with('success', 'Mensagem eliminada.');
    }

    private function mailbox(): string
    {
        return request()->routeIs('comercial.*') ? 'comercial' : 'geral';
    }

    private function route(string $action): string
    {
        return ($this->mailbox() === 'comercial' ? 'comercial' : 'admin').'.mensagens.'.$action;
    }

    private function authorizeMailbox(Mensagem $mensagem): void
    {
        abort_unless($mensagem->mailbox === $this->mailbox(), 404);
    }
}
