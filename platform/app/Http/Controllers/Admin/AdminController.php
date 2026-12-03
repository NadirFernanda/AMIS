<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mensagem;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_clientes'  => User::where('role', 'cliente')->count(),
            'ativos'          => User::where('role', 'cliente')->where('status', 'ativo')->count(),
            'pendentes'       => User::where('role', 'cliente')->where('status', 'pendente')->count(),
            'inativos'        => User::where('role', 'cliente')->where('status', 'inativo')->count(),
            'mensagens_total' => Mensagem::mailbox('geral')->count(),
            'mensagens_nao_lidas' => Mensagem::mailbox('geral')->naoLidas()->count(),
        ];

        $recentes = User::where('role', 'cliente')
            ->latest()
            ->take(5)
            ->get();

        $mensagensRecentes = Mensagem::query()
            ->mailbox('geral')
            ->withExists(['emails as has_unread_reply' => fn ($query) => $query->where('direction', 'inbound')->whereNull('read_at')])
            ->orderByRaw('COALESCE(last_activity_at, created_at) DESC')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentes', 'mensagensRecentes'));
    }
}
