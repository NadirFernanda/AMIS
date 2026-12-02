<x-layouts.public>
    <x-slot name="title">{{ __('nav.home') }}</x-slot>

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
            <div>
                <p class="mb-4 text-sm font-semibold text-[#9a6b18]">{{ __('home.hero_badge') }}</p>
                <h1 class="max-w-2xl text-4xl font-semibold leading-tight tracking-tight text-[#1a3a5c] sm:text-5xl">
                    {{ __('home.hero_title_1') }} {{ __('home.hero_title_2') }} {{ __('home.hero_title_3') }}
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">{{ __('home.hero_desc') }}</p>
                <div class="mt-8 flex flex-wrap items-center gap-5">
                    <a href="{{ route('contact') }}" class="inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('home.cta_consulting') }}</a>
                    <a href="{{ route('services') }}" class="text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">{{ __('nav.services') }}</a>
                </div>
            </div>
            <img src="/img/2.jpeg" alt="{{ __('home.hero_badge') }}" class="h-72 w-full rounded-lg object-cover sm:h-96">
        </div>
    </section>

    {{-- SERVIÇOS --}}
    <section class="border-t border-slate-100 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl">
                <span class="text-sm font-semibold text-[#9a6b18]">{{ __('home.services_label') }}</span>
                <h2 class="mt-2 text-3xl font-semibold text-[#1a3a5c] sm:text-4xl">{{ __('home.services_title') }}</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('home.services_desc') }}</p>
            </div>
            <x-mining-services />
            <div class="mt-10">
                <a href="{{ route('contact') }}" class="inline-flex rounded-xl bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('home.cta_consulting') }}</a>
            </div>
        </div>
    </section>

    {{-- FORNECEDORES EM DESTAQUE --}}
    @if($fornecedoresDestaque->isNotEmpty())
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-[#c9922a] text-sm font-semibold uppercase tracking-wider">{{ __('home.suppliers_label') }}</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1a3a5c] mt-2">{{ __('home.suppliers_title') }}</h2>
                </div>
                <a href="{{ route('fornecedores') }}" class="text-[#1a3a5c] hover:text-[#c9922a] font-semibold text-sm flex items-center gap-1 transition-colors shrink-0">
                    {{ __('home.see_all_suppliers') }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($fornecedoresDestaque as $f)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition-shadow group p-6">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl text-lg font-extrabold text-white"
                             style="background: linear-gradient(135deg, {{ $f->cor }}, {{ $f->cor }}cc);">
                            {{ strtoupper(substr($f->nome_empresa, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-[#1a3a5c] leading-snug group-hover:text-[#c9922a] transition-colors truncate">{{ $f->nome_empresa }}</h3>
                            <p class="text-slate-400 text-xs">{{ $f->cidade ? $f->cidade . ', ' : '' }}{{ $f->pais }}</p>
                        </div>
                    </div>
                    <p class="text-slate-500 text-sm leading-relaxed mb-4 line-clamp-2">{{ $f->descricao }}</p>
                    <a href="{{ route('fornecedores') }}" class="bg-[#1a3a5c] hover:bg-[#c9922a] text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors inline-block">
                        {{ __('home.see_supplier') }}
                    </a>
                </div>
                @empty
                <div class="col-span-3 text-center text-slate-400 py-16">
                    <p>{{ __('home.no_suppliers') }}</p>
                    <a href="{{ route('fornecedores') }}" class="text-[#c9922a] hover:underline mt-2 inline-block text-sm">{{ __('home.see_all_suppliers') }}</a>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    @endif

    {{-- PROJETOS EM DESTAQUE --}}
    @if($projectos->count())
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-[#c9922a] text-sm font-semibold uppercase tracking-wider">Portfólio</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1a3a5c] mt-1">Projectos em Destaque</h2>
                    <p class="text-slate-500 mt-3 max-w-xl">Resultados concretos que demonstram a nossa capacidade e compromisso com a excelência.</p>
                </div>
                <a href="{{ route('projects') }}" class="shrink-0 text-[#1a3a5c] border border-[#1a3a5c] hover:bg-[#1a3a5c] hover:text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all inline-flex items-center gap-2">
                    Ver todos
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($projectos as $p)
                @php
                    $tipoColors = ['consultoria' => '#1a3a5c', 'formacao' => '#c9922a', 'equipamentos' => '#0d8a7d'];
                    $tipoLabels = ['consultoria' => 'Consultoria', 'formacao' => 'Formação', 'equipamentos' => 'Equipamentos'];
                    $cor = $tipoColors[$p->tipo] ?? '#1a3a5c';
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-xl transition-all group">
                    {{-- Photo --}}
                    <div class="relative h-48 overflow-hidden">
                        @if($p->foto)
                        <img src="/img/{{ $p->foto }}" alt="{{ $p->titulo }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        @else
                        <div class="w-full h-full" style="background-color: {{ $cor }}20;"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute top-4 left-4">
                            <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full text-white"
                                  style="background-color: {{ $cor }};">{{ $tipoLabels[$p->tipo] ?? $p->tipo }}</span>
                        </div>
                        @if($p->local)
                        <div class="absolute bottom-4 left-4 flex items-center gap-1.5 text-white text-xs font-medium">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $p->local }}
                        </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <h3 class="font-extrabold text-[#1a3a5c] text-lg leading-snug mb-3 group-hover:text-[#c9922a] transition-colors">{{ $p->titulo }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed mb-5">{{ Str::limit($p->descricao, 120) }}</p>
                        @if($p->resultado)
                        <div class="flex items-start gap-2.5 bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                            <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0 mt-0.5" style="background-color: {{ $cor }}20;">
                                <svg class="w-3.5 h-3.5" style="color: {{ $cor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold text-slate-600 leading-snug">{{ $p->resultado }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="border-t border-slate-100 bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
            <div>
                <p class="text-sm font-semibold text-[#9a6b18]">{{ __('home.about_label') }}</p>
                <h2 class="mt-2 text-3xl font-semibold text-[#1a3a5c] sm:text-4xl">{{ __('home.about_title') }}</h2>
                <p class="mt-5 leading-relaxed text-slate-600">{{ __('home.about_desc1') }}</p>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('home.about_desc2') }}</p>
                <a href="{{ route('about') }}" class="mt-6 inline-block text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">{{ __('home.know_team') }}</a>
            </div>
            @if($equipaDestaque->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach($equipaDestaque as $membro)
                        <a href="{{ route('fundador', $membro->slug) }}" class="block">
                            @if($membro->foto)
                                <img src="/img/{{ $membro->foto }}" alt="{{ $membro->nome }}" class="h-56 w-full rounded-lg object-cover object-top">
                            @endif
                            <p class="mt-3 font-semibold text-[#1a3a5c]">{{ $membro->nome }}</p>
                            <p class="text-sm text-slate-600">{{ $membro->cargo }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="border-t border-slate-200 bg-[#f8f7f4] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-semibold text-[#1a3a5c]">{{ __('home.cta_section_title') }}</h2>
            <p class="mt-3 max-w-2xl text-slate-600">{{ __('home.cta_section_desc') }}</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('home.cta_contact') }}</a>
        </div>
    </section>
</x-layouts.public>
