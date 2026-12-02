<x-layouts.public>
    <x-slot name="title">{{ __('nav.home') }}</x-slot>

    <section class="bg-white py-10 sm:py-14">
        <div class="mx-auto grid max-w-5xl items-center gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:gap-8">
            <div>
                <p class="mb-4 text-sm font-semibold text-[#9a6b18]">{{ __('home.hero_badge') }}</p>
                <h1 class="max-w-2xl text-4xl font-semibold leading-tight tracking-tight text-[#1a3a5c] sm:text-5xl">
                    {{ __('home.hero_title_1') }} {{ __('home.hero_title_2') }} {{ __('home.hero_title_3') }}
                </h1>
                <p class="mt-4 max-w-xl text-lg leading-relaxed text-slate-600">{{ __('home.hero_desc') }}</p>
                <div class="mt-6 flex flex-wrap items-center gap-5">
                    <a href="{{ route('contact') }}" class="inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('home.cta_consulting') }}</a>
                    <a href="{{ route('services') }}" class="text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">{{ __('nav.services') }}</a>
                </div>
            </div>
            <img src="/img/2.jpeg" alt="{{ __('home.hero_badge') }}" class="h-64 w-full rounded-lg object-cover sm:h-80">
        </div>
    </section>

    {{-- SERVIÇOS --}}
    <section class="border-t border-slate-100 bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="mb-8 max-w-3xl">
                <span class="text-sm font-semibold text-[#9a6b18]">{{ __('home.services_label') }}</span>
                <h2 class="mt-2 text-3xl font-semibold text-[#1a3a5c] sm:text-4xl">{{ __('home.services_title') }}</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('home.services_desc') }}</p>
            </div>
            <x-mining-services />
        </div>
    </section>

    <section class="border-t border-slate-100 bg-white py-12 sm:py-14">
        <div class="mx-auto grid max-w-5xl gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:items-center">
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

    <section class="border-t border-slate-200 bg-[#f8f7f4] py-10 sm:py-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-2xl font-semibold text-[#1a3a5c]">{{ __('home.cta_section_title') }}</h2>
            <p class="mt-3 max-w-2xl text-slate-600">{{ __('home.cta_section_desc') }}</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('home.cta_contact') }}</a>
        </div>
    </section>
</x-layouts.public>
