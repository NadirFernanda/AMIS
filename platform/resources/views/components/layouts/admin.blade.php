<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' — AMIS' : 'Painel — AMIS' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f5f6f4] font-sans text-slate-800 antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    @php
        $isComercial = Auth::user()->isComercial();
        $activeMailbox = request()->routeIs('comercial.*') ? 'comercial' : 'geral';
        $naoLidasCount = \App\Models\Mensagem::mailbox($activeMailbox)->naoLidas()->count();
        $testPendentes = $isComercial ? 0 : \App\Models\Testemunho::where('ativo', false)->count();
        $navGroups = $isComercial ? [
            'Trabalho' => [
                ['route' => 'comercial.mensagens.index', 'active' => 'comercial.mensagens.*', 'label' => 'Mensagens comerciais', 'icon' => 'inbox', 'badge' => $naoLidasCount],
            ],
        ] : [
            'Trabalho' => [
                ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Visão geral', 'icon' => 'layout-dashboard'],
                ['route' => 'admin.mensagens.index', 'active' => 'admin.mensagens.*', 'label' => 'Mensagens gerais', 'icon' => 'inbox', 'badge' => \App\Models\Mensagem::mailbox('geral')->naoLidas()->count()],
                ['route' => 'comercial.mensagens.index', 'active' => 'comercial.mensagens.*', 'label' => 'Mensagens comerciais', 'icon' => 'mail', 'badge' => \App\Models\Mensagem::mailbox('comercial')->naoLidas()->count()],
                ['route' => 'admin.clientes.index', 'active' => 'admin.clientes.*', 'label' => 'Clientes', 'icon' => 'users-round'],
            ],
            'Conteúdo do site' => [
                ['route' => 'admin.consultorias.index', 'active' => 'admin.consultorias.*', 'label' => 'Consultorias', 'icon' => 'briefcase-business'],
                ['route' => 'admin.equipa.index', 'active' => 'admin.equipa.*', 'label' => 'Equipa', 'icon' => 'user-round'],
                ['route' => 'admin.projectos.index', 'active' => 'admin.projectos.*', 'label' => 'Projectos', 'icon' => 'folder-kanban'],
                ['route' => 'admin.equipamentos.index', 'active' => 'admin.equipamentos.*', 'label' => 'Equipamentos', 'icon' => 'wrench'],
                ['route' => 'admin.fornecedores.index', 'active' => 'admin.fornecedores.*', 'label' => 'Fornecedores', 'icon' => 'handshake'],
                ['route' => 'admin.estatisticas.index', 'active' => 'admin.estatisticas.*', 'label' => 'Estatísticas', 'icon' => 'chart-no-axes-combined'],
                ['route' => 'admin.testemunhos.index', 'active' => 'admin.testemunhos.*', 'label' => 'Testemunhos', 'icon' => 'message-square-quote', 'badge' => $testPendentes],
            ],
        ];
    @endphp

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-[#102b46]/60 lg:hidden"></div>

    <aside class="fixed inset-y-0 left-0 z-30 flex w-64 -translate-x-full flex-col bg-[#102b46] text-white transition-transform duration-200 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" aria-label="Navegação administrativa">
        <div class="border-b border-white/15 px-6 py-5">
            <a href="{{ route($isComercial ? 'comercial.mensagens.index' : 'admin.dashboard') }}" class="block" aria-label="AMIS — painel">
                <img src="/img/logo-amis-branco.svg" alt="AMIS" width="110" height="42" class="h-10 w-auto">
            </a>
            <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-white/60">{{ $isComercial ? 'Painel comercial' : 'Painel administrativo' }}</p>
        </div>

        <nav class="flex-1 space-y-7 overflow-y-auto px-3 py-6">
            @foreach($navGroups as $group => $items)
                <div>
                    <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.14em] text-white/50">{{ $group }}</p>
                    <ul class="space-y-0.5">
                        @foreach($items as $item)
                            @php $active = request()->routeIs($item['active']); @endphp
                            <li>
                                <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                                    class="flex min-h-10 items-center gap-3 border-l-2 px-3 py-2 text-sm font-semibold transition-colors {{ $active ? 'border-[#c9922a] bg-white/10 text-white' : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white' }}">
                                    <i data-lucide="{{ $item['icon'] }}" class="h-[18px] w-[18px] shrink-0" aria-hidden="true"></i>
                                    <span class="flex-1">{{ $item['label'] }}</span>
                                    @if(($item['badge'] ?? 0) > 0)
                                        <span class="min-w-6 rounded-sm bg-white/15 px-1.5 py-0.5 text-center text-[11px] font-bold text-white">{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div>
                <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.14em] text-white/50">Ligações</p>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="flex min-h-10 items-center gap-3 border-l-2 border-transparent px-3 py-2 text-sm font-semibold text-white/70 transition-colors hover:bg-white/5 hover:text-white">
                    <i data-lucide="external-link" class="h-[18px] w-[18px]" aria-hidden="true"></i>
                    Site público
                </a>
            </div>
        </nav>

        <div class="border-t border-white/15 px-4 py-4">
            <p class="truncate px-2 text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
            <p class="truncate px-2 text-xs text-white/55">{{ Auth::user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2 px-2 py-2 text-sm font-semibold text-white/70 hover:text-white">
                    <i data-lucide="log-out" class="h-4 w-4" aria-hidden="true"></i>
                    Terminar sessão
                </button>
            </form>
        </div>
    </aside>

    <div class="flex min-h-screen flex-col lg:pl-64">
        <header class="sticky top-0 z-10 flex h-16 items-center gap-4 border-b border-slate-200 bg-white px-5 sm:px-8">
            <button type="button" @click="sidebarOpen = true" class="p-1 text-[#1a3a5c] lg:hidden" aria-label="Abrir menu">
                <i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>
            </button>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400">AMIS / {{ $isComercial ? 'Comercial' : 'Administração' }}</p>
                <p class="truncate text-sm font-semibold text-[#1a3a5c]">{{ $title ?? 'Visão geral' }}</p>
            </div>
            <a href="{{ route($activeMailbox === 'comercial' ? 'comercial.mensagens.index' : 'admin.mensagens.index') }}" class="hidden items-center gap-2 text-sm font-semibold text-[#1a3a5c] hover:underline sm:inline-flex">
                <i data-lucide="inbox" class="h-4 w-4" aria-hidden="true"></i>
                {{ $activeMailbox === 'comercial' ? 'Comercial' : 'Mensagens' }}
                @if($naoLidasCount > 0)<span class="rounded-sm bg-[#1a3a5c] px-1.5 py-0.5 text-[11px] text-white">{{ $naoLidasCount }}</span>@endif
            </a>
            @unless($isComercial)
            <a href="{{ route('admin.clientes.create') }}" class="inline-flex items-center gap-2 rounded-sm bg-[#1a3a5c] px-3 py-2 text-xs font-bold text-white hover:bg-[#0f2640]">
                <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                <span class="hidden sm:inline">Novo cliente</span>
                <span class="sm:hidden">Novo</span>
            </a>
            @endunless
        </header>

        @if(session('success'))
            <div role="status" class="mx-5 mt-5 flex items-start gap-3 border-l-2 border-[#1a3a5c] bg-white px-4 py-3 text-sm text-[#1a3a5c] sm:mx-8">
                <i data-lucide="circle-check" class="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true"></i>
                {{ session('success') }}
            </div>
        @endif

        <main class="w-full flex-1 p-5 sm:p-8">{{ $slot }}</main>
    </div>
</body>
</html>
