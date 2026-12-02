<x-layouts.public>
    <x-slot name="title">{{ __('about.page_title') }}</x-slot>
    <x-slot name="description">{{ __('about.header_desc') }}</x-slot>

    <x-page-intro :eyebrow="__('about.header_label')" :title="__('about.header_title')" :description="__('about.header_desc')" />

    {{-- MISSÃO / VISÃO / VALORES --}}
    <section class="py-12 sm:py-14 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                @foreach([
                    [__('about.mission_label'), __('about.mission_desc1')],
                    [__('about.val_innov_title'), __('about.val_innov_desc')],
                    [__('about.val_ethics_title'), __('about.val_ethics_desc')],
                ] as [$title, $text])
                <div class="border-t border-slate-200 py-6">
                    <h3 class="text-xl font-semibold mb-3 text-[#1a3a5c]">{{ $title }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">{{ $text }}</p>
                </div>
                @endforeach
            </div>

            {{-- HISTÓRIA --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <span class="text-[#9a6b18] text-sm font-semibold">{{ __('about.mission_label') }}</span>
                    <h2 class="text-3xl font-semibold text-[#1a3a5c] mt-2 mb-6">{{ __('about.mission_title') }}</h2>
                    <p class="text-slate-500 leading-relaxed mb-4">
                        {{ __('about.mission_desc1') }}
                    </p>
                    <p class="text-slate-500 leading-relaxed mb-4">
                        {{ __('about.mission_desc2') }}
                    </p>
                    <p class="text-slate-500 leading-relaxed">
                        {{ __('about.mission_desc3') }}
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 overflow-hidden rounded-lg h-64 relative">
                        <img src="/img/19.jpeg" alt="Angola Mining" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FUNDADORES --}}
    <section id="fundadores" class="border-t border-slate-100 py-12 sm:py-14 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-8">
                <span class="text-[#c9922a] text-sm font-semibold uppercase tracking-wider">{{ __('about.team_label') }}</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1a3a5c] mt-2">{{ __('about.team_title') }}</h2>
                <p class="text-slate-500 mt-4 max-w-xl mx-auto">{{ __('about.team_desc') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                @forelse($equipa as $i => $m)
                @php
                    $initials = collect(explode(' ', $m->nome))->map(fn($w) => strtoupper(mb_substr($w,0,1)))->filter(fn($c) => ctype_upper($c))->take(2)->implode('');
                    $cor = $m->cor ?? '#1a3a5c';
                    $tags = is_array($m->tags) ? $m->tags : [];
                @endphp
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                    <div class="h-64 relative overflow-hidden bg-slate-100">
                        @if($m->foto)
                        <img src="/img/{{ $m->foto }}" alt="{{ $m->nome }}" class="w-full h-full object-cover object-top">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="w-20 h-20 rounded-full flex items-center justify-center bg-white text-2xl font-semibold text-[#1a3a5c]">
                                {{ $initials }}
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="p-8">
                        <div class="text-xs font-bold uppercase tracking-widest mb-1" style="color: {{ $cor }};">{{ $m->cargo }}</div>
                        <h3 class="text-2xl font-extrabold text-[#1a3a5c] mb-1">{{ $m->nome }}</h3>
                        @if($m->especializacao)<p class="text-sm font-medium mb-4" style="color: {{ $cor }};">{{ $m->especializacao }}</p>@endif
                        @if($m->bio)<p class="text-slate-500 text-sm leading-relaxed mb-6">{{ Str::limit($m->bio, 160) }}</p>@endif
                        @if(count($tags))
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach($tags as $tag)
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium" style="background-color: {{ $cor }}18; color: {{ $cor }};">{{ $tag }}</span>
                            @endforeach
                        </div>
                        @endif
                        @if($m->slug)
                        <a href="{{ route('fundador', $m->slug) }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold transition-colors group"
                           style="color: {{ $cor }};">
                            {{ __('about.view_profile') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                        @endif
                        @if($m->slug === 'fernanda-goncalves')
                        <a href="https://www.fernandagoncalves.dev/" target="_blank" rel="noopener noreferrer"
                           class="mt-3 block text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">
                            {{ __('about.view_portfolio') }} ↗
                        </a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-2 text-center text-slate-400 py-16">
                    <p>{{ __('about.no_team') }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-[#f8f7f4] py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-2xl font-semibold text-[#1a3a5c]">{{ __('about.cta_title') }}</h2>
            <p class="mt-3 max-w-2xl text-slate-600">{{ __('about.cta_desc') }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-6">
                <a href="{{ route('contact') }}" class="rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('about.cta_talk') }}</a>
                <a href="{{ route('fornecedores') }}" class="text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">{{ __('about.cta_suppliers') }}</a>
            </div>
        </div>
    </section>
</x-layouts.public>
