<x-layouts.public>
    <x-slot name="title">{{ __('services.page_title') }}</x-slot>
    <x-slot name="description">{{ __('services.page_desc') }}</x-slot>

    <section class="relative overflow-hidden bg-[#102b47] py-20 sm:py-28">
        <div class="absolute inset-0">
            <img src="/img/9.jpeg" alt="" class="h-full w-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-r from-[#102b47] via-[#102b47]/85 to-[#102b47]/55"></div>
        </div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-sm font-bold uppercase tracking-wider text-[#f1cc7f]">{{ __('services.header_label') }}</span>
            <h1 class="mt-3 max-w-4xl text-4xl font-extrabold text-white sm:text-5xl">{{ __('services.header_title') }}</h1>
            <p class="mt-5 max-w-3xl text-lg leading-relaxed text-slate-200">{{ __('services.header_desc') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="rounded-xl bg-[#c9922a] px-6 py-3 text-sm font-semibold text-white hover:bg-[#a67a22]">{{ __('services.cta_btn') }}</a>
                <a href="#areas" class="rounded-xl border border-white/30 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">{{ __('services.explore_btn') }}</a>
            </div>
        </div>
    </section>

    <section id="areas" class="scroll-mt-20 bg-slate-50 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl">
                <span class="text-sm font-semibold uppercase tracking-wider text-[#c9922a]">{{ __('services.all_services_label') }}</span>
                <h2 class="mt-2 text-3xl font-extrabold text-[#1a3a5c] sm:text-4xl">{{ __('services.all_services_title') }}</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('services.all_services_desc') }}</p>
            </div>
            <x-mining-services />
            <div class="mt-10 rounded-2xl border border-[#c9922a]/30 bg-white p-6 sm:p-8">
                <h3 class="text-xl font-bold text-[#1a3a5c]">{{ __('services.questionnaire_title') }}</h3>
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-600">{{ __('services.questionnaire_desc') }}</p>
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <a href="{{ asset('formularios/questionario-britagem-crivagem-amis.pdf') }}" download
                       class="inline-flex rounded-xl bg-[#1a3a5c] px-5 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">
                        {{ __('services.questionnaire_download') }}
                    </a>
                    <span class="text-sm text-slate-600">{{ __('services.questionnaire_send') }} <a href="mailto:info@amis.ao" class="font-semibold text-[#1a3a5c] underline">info@amis.ao</a></span>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-[#1a3a5c]">{{ __('services.process_title') }}</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach(__('services.process_steps') as $index => $step)
                <div class="rounded-2xl border border-slate-200 p-7">
                    <span class="text-sm font-bold text-[#c9922a]">0{{ $index + 1 }}</span>
                    <h3 class="mt-3 text-lg font-bold text-[#1a3a5c]">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#1a3a5c] py-16">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white">{{ __('services.cta_title') }}</h2>
            <p class="mt-4 text-slate-300">{{ __('services.cta_desc') }}</p>
            <a href="{{ route('contact') }}" class="mt-8 inline-flex rounded-xl bg-[#c9922a] px-7 py-3 font-semibold text-white hover:bg-[#a67a22]">{{ __('services.cta_btn') }}</a>
        </div>
    </section>
</x-layouts.public>
