<x-layouts.public>
    <x-slot name="title">{{ __('services.page_title') }}</x-slot>
    <x-slot name="description">{{ __('services.page_desc') }}</x-slot>

    <x-page-intro :eyebrow="__('services.header_label')" :title="__('services.header_title')" :description="__('services.header_desc')">
        <a href="{{ route('contact') }}" class="inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('services.cta_btn') }}</a>
        <a href="#areas" class="inline-flex items-center text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">{{ __('services.explore_btn') }}</a>
    </x-page-intro>

    <section id="areas" class="scroll-mt-20 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-12 max-w-3xl">
                <span class="text-sm font-semibold text-[#9a6b18]">{{ __('services.all_services_label') }}</span>
                <h2 class="mt-2 text-3xl font-semibold text-[#1a3a5c] sm:text-4xl">{{ __('services.all_services_title') }}</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('services.all_services_desc') }}</p>
            </div>
            <x-mining-services />
            <div class="mt-10 border-t border-slate-200 pt-8">
                <h3 class="text-xl font-semibold text-[#1a3a5c]">{{ __('services.questionnaire_title') }}</h3>
                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-600">{{ __('services.questionnaire_desc') }}</p>
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <a href="{{ route('questionnaire.crushing') }}"
                       class="inline-flex rounded-md border border-[#1a3a5c] px-5 py-3 text-sm font-semibold text-[#1a3a5c] hover:bg-slate-50">
                        {{ __('services.questionnaire_open') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-slate-100 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-semibold text-[#1a3a5c]">{{ __('services.process_title') }}</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach(__('services.process_steps') as $index => $step)
                <div class="border-t-2 border-[#c9922a] pt-5">
                    <span class="text-sm font-semibold text-[#9a6b18]">0{{ $index + 1 }}</span>
                    <h3 class="mt-3 text-lg font-semibold text-[#1a3a5c]">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-[#f8f7f4] py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-semibold text-[#1a3a5c]">{{ __('services.cta_title') }}</h2>
            <p class="mt-3 text-slate-600">{{ __('services.cta_desc') }}</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('services.cta_btn') }}</a>
        </div>
    </section>
</x-layouts.public>
