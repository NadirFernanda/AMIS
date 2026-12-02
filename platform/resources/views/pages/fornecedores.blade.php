<x-layouts.public>
    <x-slot name="title">{{ __('suppliers.page_title') }}</x-slot>
    <x-slot name="description">{{ __('suppliers.page_desc') }}</x-slot>

    <x-page-intro :eyebrow="__('suppliers.header_label')" :title="__('suppliers.header_title')" :description="__('suppliers.header_desc')">
        <a href="{{ route('contact', ['servico' => 'equipamentos']) }}" class="inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('suppliers.cta_btn') }}</a>
    </x-page-intro>

    <section class="bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-3xl font-semibold text-[#1a3a5c]">{{ __('suppliers.process_title') }}</h2>
            <p class="mt-3 max-w-3xl leading-relaxed text-slate-600">{{ __('suppliers.process_desc') }}</p>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach(__('suppliers.steps') as $index => $step)
                <div class="border-t-2 border-[#c9922a] pt-5">
                    <span class="text-sm font-semibold text-[#9a6b18]">0{{ $index + 1 }}</span>
                    <h3 class="mt-3 text-lg font-semibold text-[#1a3a5c]">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-[#f8f7f4] py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-2xl font-semibold text-[#1a3a5c]">{{ __('suppliers.cta_title') }}</h2>
            <p class="mt-3 max-w-2xl text-slate-600">{{ __('suppliers.cta_desc') }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-5">
                <a href="{{ route('contact', ['servico' => 'equipamentos']) }}" class="inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('suppliers.cta_btn') }}</a>
                <a href="{{ route('questionnaire.crushing') }}" class="text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">{{ __('suppliers.questionnaire_btn') }}</a>
            </div>
        </div>
    </section>
</x-layouts.public>
