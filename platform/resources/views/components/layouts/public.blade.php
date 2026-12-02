<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'Consultoria mineira em Angola.' }}">
    <title>{{ isset($title) ? $title . ' — AMIS' : 'AMIS — Angola Mining Innovation & Solutions' }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-800 antialiased" x-data="{ mobileOpen: false }">
    <nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur-sm" aria-label="{{ __('nav.home') }}">
        <div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-5 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="AMIS — {{ __('nav.home') }}">
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-[#c9922a] text-sm font-bold text-white">A</span>
                <span class="leading-tight"><strong class="block text-lg text-[#1a3a5c]">AMIS</strong><small class="block text-xs text-slate-500">Angola Mining</small></span>
            </a>

            <div class="hidden items-center gap-6 lg:flex">
                @foreach([
                    ['home', __('nav.home')], ['services', __('nav.services')],
                    ['fornecedores', __('nav.suppliers')], ['projects', __('nav.projects')],
                    ['about', __('nav.about')], ['contact', __('nav.contact')],
                ] as [$routeName, $label])
                    <a href="{{ route($routeName) }}" class="text-sm font-medium transition-colors hover:text-[#1a3a5c] {{ request()->routeIs($routeName) ? 'text-[#1a3a5c] underline decoration-[#c9922a] decoration-2 underline-offset-8' : 'text-slate-600' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden items-center gap-2 text-xs font-semibold text-slate-500 sm:flex">
                    @foreach(['pt' => 'PT', 'en' => 'EN', 'fr' => 'FR'] as $code => $label)
                        <a href="{{ route('locale.switch', $code) }}" lang="{{ $code }}" class="hover:text-[#1a3a5c] {{ app()->getLocale() === $code ? 'text-[#1a3a5c] underline underline-offset-4' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
                <a href="{{ Auth::check() ? route('cliente.dashboard') : route('login') }}" class="hidden text-sm font-semibold text-[#1a3a5c] hover:underline md:inline">{{ __('nav.client_area') }}</a>
                <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-controls="mobile-navigation" class="rounded-md border border-slate-200 p-2 text-[#1a3a5c] lg:hidden">
                    <span class="sr-only">Menu</span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
        <div id="mobile-navigation" x-show="mobileOpen" x-cloak class="border-t border-slate-200 bg-white lg:hidden">
            <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6">
                @foreach([
                    ['home', __('nav.home')], ['services', __('nav.services')],
                    ['fornecedores', __('nav.suppliers')], ['projects', __('nav.projects')],
                    ['about', __('nav.about')], ['contact', __('nav.contact')],
                ] as [$routeName, $label])
                    <a href="{{ route($routeName) }}" class="rounded-md px-2 py-2 text-sm text-slate-700 hover:bg-slate-50">{{ $label }}</a>
                @endforeach
                <a href="{{ Auth::check() ? route('cliente.dashboard') : route('login') }}" class="rounded-md px-2 py-2 text-sm font-semibold text-[#1a3a5c]">{{ __('nav.client_area') }}</a>
                <div class="flex gap-4 border-t border-slate-100 px-2 pt-3 text-sm sm:hidden">
                    @foreach(['pt' => 'PT', 'en' => 'EN', 'fr' => 'FR'] as $code => $label)
                        <a href="{{ route('locale.switch', $code) }}" lang="{{ $code }}" class="{{ app()->getLocale() === $code ? 'font-bold text-[#1a3a5c]' : 'text-slate-500' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </nav>

    <main>{{ $slot }}</main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <h2 class="text-xl font-bold text-[#1a3a5c]">AMIS</h2>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-slate-600">{{ __('nav.footer_desc') }}</p>
            </div>
            <div>
                <h2 class="font-semibold text-[#1a3a5c]">{{ __('nav.footer_services') }}</h2>
                <div class="mt-3 flex flex-col gap-2 text-sm text-slate-600">
                    <a href="{{ route('services') }}#areas" class="hover:underline">{{ __('nav.tech_consulting') }}</a>
                    <a href="{{ route('fornecedores') }}" class="hover:underline">{{ __('nav.suppliers_network') }}</a>
                    <a href="{{ route('about') }}" class="hover:underline">{{ __('nav.about_amis') }}</a>
                </div>
            </div>
            <div>
                <h2 class="font-semibold text-[#1a3a5c]">{{ __('nav.footer_contact') }}</h2>
                <p class="mt-3 text-sm text-slate-600">Luanda, Angola</p>
                <a href="mailto:info@amis.ao" class="mt-2 inline-block text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">info@amis.ao</a>
            </div>
        </div>
        <div class="border-t border-slate-100 px-4 py-5 text-center text-xs text-slate-500">© {{ date('Y') }} Angola Mining Innovation & Solutions. {{ __('nav.all_rights') }}</div>
    </footer>
</body>
</html>
