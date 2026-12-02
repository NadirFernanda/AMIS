<x-layouts.admin>
    <x-slot name="title">Visão geral</x-slot>

    <div class="mx-auto max-w-6xl">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#9a6b18]">Painel administrativo</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#1a3a5c]">Visão geral</h1>
                <p class="mt-2 text-sm text-slate-600">Clientes e pedidos registados na plataforma AMIS.</p>
            </div>
            <time class="text-sm font-semibold text-slate-500" datetime="{{ now()->toDateString() }}">{{ now()->format('d/m/Y') }}</time>
        </div>

        <a href="{{ route('admin.mensagens.index') }}" class="group flex flex-col gap-5 bg-[#102b46] px-6 py-6 text-white sm:flex-row sm:items-end sm:justify-between sm:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-white/60">Caixa de entrada</p>
                <h2 class="mt-2 text-xl font-semibold">Pedidos recebidos pelo site</h2>
                <p class="mt-2 max-w-xl text-sm text-white/75">Pedidos de contacto, questionários e respostas por e-mail num só lugar.</p>
            </div>
            <div class="flex items-center gap-5">
                <div class="text-right">
                    <p class="text-3xl font-semibold tabular-nums">{{ $stats['mensagens_nao_lidas'] }}</p>
                    <p class="text-xs text-white/65">por ler</p>
                </div>
                <i data-lucide="arrow-up-right" class="h-5 w-5 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true"></i>
            </div>
        </a>

        <div class="mt-5 grid gap-px border border-slate-200 bg-slate-200 sm:grid-cols-3">
            @foreach([
                ['Clientes', $stats['total_clientes'], 'users-round'],
                ['Contas pendentes', $stats['pendentes'], 'clock-3'],
                ['Mensagens', $stats['mensagens_total'], 'mail'],
            ] as [$label, $value, $icon])
                <div class="bg-white px-6 py-5">
                    <div class="flex items-center justify-between text-[#1a3a5c]">
                        <p class="text-sm font-semibold">{{ $label }}</p>
                        <i data-lucide="{{ $icon }}" class="h-5 w-5" aria-hidden="true"></i>
                    </div>
                    <p class="mt-3 text-3xl font-semibold tabular-nums text-[#1a3a5c]">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 xl:grid-cols-2">
            <section class="border border-slate-200 bg-white" aria-labelledby="recent-messages-title">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <h2 id="recent-messages-title" class="text-base font-semibold text-[#1a3a5c]">Mensagens recentes</h2>
                    <a href="{{ route('admin.mensagens.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#1a3a5c] hover:underline">Ver todas <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i></a>
                </div>
                @forelse($mensagensRecentes as $mensagem)
                    <a href="{{ route('admin.mensagens.show', $mensagem) }}" class="flex items-center gap-4 border-b border-slate-100 px-6 py-4 last:border-0 hover:bg-slate-50">
                        <span class="h-2 w-2 shrink-0 rounded-full {{ (!$mensagem->lida || $mensagem->has_unread_reply) ? 'bg-[#1a3a5c]' : 'bg-slate-300' }}" aria-hidden="true"></span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold text-[#1a3a5c]">{{ $mensagem->name }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $mensagem->subject_label }}</span>
                        </span>
                        <time class="shrink-0 text-xs text-slate-500">{{ ($mensagem->last_activity_at ?? $mensagem->created_at)->format('d/m') }}</time>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#1a3a5c]" aria-hidden="true"></i>
                    </a>
                @empty
                    <p class="px-6 py-10 text-sm text-slate-500">Ainda não há mensagens recebidas.</p>
                @endforelse
            </section>

            <section class="border border-slate-200 bg-white" aria-labelledby="recent-clients-title">
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <h2 id="recent-clients-title" class="text-base font-semibold text-[#1a3a5c]">Clientes recentes</h2>
                    <a href="{{ route('admin.clientes.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#1a3a5c] hover:underline">Ver todos <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i></a>
                </div>
                @forelse($recentes as $cliente)
                    <a href="{{ route('admin.clientes.show', $cliente) }}" class="flex items-center gap-4 border-b border-slate-100 px-6 py-4 last:border-0 hover:bg-slate-50">
                        <i data-lucide="circle-user-round" class="h-6 w-6 shrink-0 text-[#1a3a5c]" aria-hidden="true"></i>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold text-[#1a3a5c]">{{ $cliente->name }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $cliente->email }}</span>
                        </span>
                        <span class="shrink-0 text-xs font-semibold text-slate-600">{{ ucfirst($cliente->status) }}</span>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-[#1a3a5c]" aria-hidden="true"></i>
                    </a>
                @empty
                    <p class="px-6 py-10 text-sm text-slate-500">Ainda não há clientes registados.</p>
                @endforelse
            </section>
        </div>

        <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-200 pt-6">
            <a href="{{ route('admin.clientes.create') }}" class="inline-flex items-center gap-2 rounded-sm bg-[#1a3a5c] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#102b46]">
                <i data-lucide="user-plus" class="h-4 w-4" aria-hidden="true"></i>
                Criar cliente
            </a>
            <a href="{{ route('admin.clientes.index', ['status' => 'pendente']) }}" class="inline-flex items-center gap-2 rounded-sm border border-[#1a3a5c] px-4 py-2.5 text-sm font-semibold text-[#1a3a5c] hover:bg-white">
                <i data-lucide="clock-3" class="h-4 w-4" aria-hidden="true"></i>
                Ver contas pendentes
            </a>
        </div>
    </div>
</x-layouts.admin>
