<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' — AMIS Cliente' : 'Área Cliente — AMIS' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f2] font-sans text-slate-800 antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    @php
        $nav = [
            ['route' => 'cliente.dashboard', 'label' => 'A minha área', 'icon' => 'layout-dashboard'],
            ['route' => 'services', 'label' => 'Serviços', 'icon' => 'briefcase-business'],
            ['route' => 'training', 'label' => 'Formações', 'icon' => 'book-open'],
            ['route' => 'contact', 'label' => 'Contacto', 'icon' => 'mail'],
        ];
    @endphp

    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-[#102b46]/50 lg:hidden"></div>

    <aside class="fixed inset-y-0 left-0 z-30 flex w-64 -translate-x-full flex-col border-r border-[#1a3a5c]/15 bg-white transition-transform duration-200 lg:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" aria-label="Navegação da área cliente">
        <div class="border-b border-slate-200 px-6 py-5">
            <a href="{{ route('home') }}" class="block" aria-label="AMIS — site público">
                <img src="/img/logo-amis.svg" alt="AMIS" width="110" height="42" class="h-10 w-auto">
            </a>
            <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.16em] text-slate-500">Área cliente</p>
        </div>

        <nav class="flex-1 px-3 py-6">
            <p class="mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-500">Navegação</p>
            <ul class="space-y-0.5">
                @foreach($nav as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}" @if($active) aria-current="page" @endif
                            class="flex min-h-10 items-center gap-3 border-l-2 px-3 py-2 text-sm font-semibold transition-colors {{ $active ? 'border-[#c9922a] bg-[#1a3a5c]/5 text-[#1a3a5c]' : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-[#1a3a5c]' }}">
                            <i data-lucide="{{ $item['icon'] }}" class="h-[18px] w-[18px]" aria-hidden="true"></i>
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-slate-200 px-4 py-4">
            <p class="truncate px-2 text-sm font-semibold text-[#1a3a5c]">{{ Auth::user()->name }}</p>
            <p class="truncate px-2 text-xs text-slate-500">{{ Auth::user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2 px-2 py-2 text-sm font-semibold text-slate-600 hover:text-[#1a3a5c]">
                    <i data-lucide="log-out" class="h-4 w-4" aria-hidden="true"></i>
                    Terminar sessão
                </button>
            </form>
        </div>
    </aside>

    <div class="flex min-h-screen flex-col lg:pl-64">
        <header class="sticky top-0 z-10 flex h-16 items-center gap-4 border-b border-[#1a3a5c]/15 bg-white px-5 sm:px-8">
            <button type="button" @click="sidebarOpen = true" class="p-1 text-[#1a3a5c] lg:hidden" aria-label="Abrir menu">
                <i data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>
            </button>
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-400">AMIS / Cliente</p>
                <p class="truncate text-sm font-semibold text-[#1a3a5c]">{{ $title ?? 'A minha área' }}</p>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1a3a5c] hover:underline">
                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                <span class="hidden sm:inline">Site público</span>
                <span class="sm:hidden">Site</span>
            </a>
        </header>

        <main class="w-full flex-1 p-5 sm:p-8">{{ $slot }}</main>
    </div>
</body>
</html>
