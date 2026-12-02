<x-layouts.public>
    <x-slot name="title">{{ __('projects.page_title') }}</x-slot>
    <x-slot name="description">{{ __('projects.page_desc') }}</x-slot>

    <x-page-intro :eyebrow="__('projects.header_label')" :title="__('projects.header_title')" :description="__('projects.header_desc')" />

    <section class="bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="max-w-3xl border-l-4 border-[#c9922a] pl-6">
                <p class="text-sm font-semibold text-[#9a6b18]">{{ __('projects.status_label') }}</p>
                <h2 class="mt-2 text-3xl font-semibold text-[#1a3a5c]">{{ __('projects.status_title') }}</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('projects.status_desc') }}</p>
            </div>
        </div>
    </section>

    <section class="border-t border-slate-100 bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-3xl font-semibold text-[#1a3a5c]">{{ __('projects.areas_title') }}</h2>
            <p class="mt-3 mb-6 max-w-3xl leading-relaxed text-slate-600">{{ __('projects.areas_desc') }}</p>
            <x-mining-services />
        </div>
    </section>

    <section class="border-t border-slate-200 bg-[#f8f7f4] py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-2xl font-semibold text-[#1a3a5c]">{{ __('projects.cta_title') }}</h2>
            <p class="mt-3 max-w-2xl text-slate-600">{{ __('projects.cta_desc') }}</p>
            <a href="{{ route('contact') }}" class="mt-6 inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('projects.cta_btn') }}</a>
        </div>
    </section>
</x-layouts.public>
