<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReplyToMessage;
use App\Models\Mensagem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MensagensAdminController extends Controller
{
    public function index()
    {
        $mensagens = Mensagem::latest()->paginate(20);
        $naoLidas  = Mensagem::naoLidas()->count();
        return view('admin.mensagens.index', compact('mensagens', 'naoLidas'));
    }

    public function show(Mensagem $mensagem)
    {
        if (! $mensagem->lida) {
            $mensagem->update(['lida' => true]);
        }
        return view('admin.mensagens.show', compact('mensagem'));
    }

    public function responder(Request $request, Mensagem $mensagem): RedirectResponse
    {
        $validated = $request->validate([
            'resposta' => ['required', 'string', 'min:5', 'max:10000'],
        ]);

        if (! in_array(config('mail.default'), ['smtp', 'resend'], true)) {
            return back()->withInput()->with('error', 'O envio de e-mail ainda não está configurado no servidor.');
        }

        try {
            Mail::to($mensagem->email)->send(new ReplyToMessage($mensagem, $validated['resposta']));
        } catch (Throwable $exception) {
            Log::error('Não foi possível enviar a resposta a uma mensagem.', [
                'mensagem_id' => $mensagem->id,
                'exception' => $exception,
            ]);

            return back()->withInput()->with('error', 'Não foi possível enviar a resposta. Verifique a configuração de e-mail e tente novamente.');
        }

        return redirect()->route('admin.mensagens.show', $mensagem)
            ->with('success', 'Resposta enviada por e-mail para ' . $mensagem->email . '.');
    }

    public function marcarLida(Mensagem $mensagem)
    {
        $mensagem->update(['lida' => ! $mensagem->lida]);
        return back()->with('success', 'Estado da mensagem atualizado.');
    }

    public function destroy(Mensagem $mensagem)
    {
        $mensagem->delete();
        return redirect()->route('admin.mensagens.index')
            ->with('success', 'Mensagem eliminada.');
    }
}
