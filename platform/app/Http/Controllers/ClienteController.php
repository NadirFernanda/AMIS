<?php

namespace App\Http\Controllers;

use App\Models\Testemunho;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ClienteController extends Controller
{
    public function dashboard(): View|RedirectResponse
    {
        if (Auth::user()->isAdmin() || Auth::user()->isComercial()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'comercial.mensagens.index');
        }

        return view('cliente.dashboard', [
            'user'             => Auth::user(),
            'jaTestemunhou'    => Testemunho::where('nome', Auth::user()->name)
                                            ->exists(),
        ]);
    }

    public function storeTestemunho(Request $request)
    {
        $user = Auth::user();
        abort_if($user->isAdmin() || $user->isComercial(), 403);

        // Enforce one testimonial per user (same check as UI)
        if (Testemunho::where('nome', $user->name)->exists()) {
            return back()->with('testemunho_enviado', true);
        }

        $validated = $request->validate([
            'cargo'  => 'required|string|max:100',
            'texto'  => 'required|string|min:20|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testemunho::create([
            'nome'    => $user->name,
            'cargo'   => $validated['cargo'],
            'empresa' => $user->empresa ?? '',
            'texto'   => $validated['texto'],
            'rating'  => $validated['rating'],
            'ativo'   => false, // aguarda aprovação do admin
        ]);

        return back()->with('testemunho_enviado', true);
    }
}
