<?php

namespace App\Http\Controllers;

use App\Models\Membro;
use App\Models\Mensagem;
use App\Support\NewMessageNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $equipaDestaque = Membro::ativos()->limit(2)->get();

        return view('pages.home', compact('equipaDestaque'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function training(): View
    {
        return view('pages.training', ['categories' => config('training.categories')]);
    }

    public function suppliers(): View
    {
        return view('pages.fornecedores');
    }

    public function projects(): View
    {
        return view('pages.projects');
    }

    public function about(): View
    {
        $equipa = Membro::ativos()->get();

        return view('pages.about', compact('equipa'));
    }

    public function fundador(string $slug): View
    {
        $membro = Membro::where('slug', $slug)->where('ativo', true)->firstOrFail();
        $initials = collect(explode(' ', $membro->nome))
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->filter(fn ($c) => ctype_upper($c))
            ->take(2)
            ->implode('');

        return view('pages.fundador', compact('membro', 'initials'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request, NewMessageNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'company' => ['nullable', 'string', 'max:100'],
            'subject' => ['required', 'in:consultoria,equipamentos,tratamento,planeamento,prospeccao,formacao,parceria,outro'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $mensagem = Mensagem::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'empresa' => $validated['company'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        $notifier->send($mensagem);

        return redirect()->route('contact')->with('success', 'Mensagem recebida! Entraremos em contacto consigo.');
    }
}
