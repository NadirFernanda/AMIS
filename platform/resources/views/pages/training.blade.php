<x-layouts.public>
    <x-slot name="title">{{ __('training.page_title') }}</x-slot>
    <x-slot name="description">{{ __('training.page_desc') }}</x-slot>

    <x-page-intro :eyebrow="__('training.header_label')" :title="__('training.header_title')" :description="__('training.header_desc')">
        <a href="#catalogo" class="inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('training.explore') }}</a>
        <a href="{{ route('contact', ['servico' => 'formacao']) }}" class="inline-flex items-center text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">{{ __('training.request') }}</a>
    </x-page-intro>

    <section class="bg-[#f8f7f4] py-12 sm:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <h2 class="text-3xl font-semibold text-[#1a3a5c]">{{ __('training.intro_title') }}</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('training.intro_desc') }}</p>
            </div>
            <h3 class="mt-9 text-sm font-semibold uppercase tracking-wide text-[#9a6b18]">{{ __('training.modality_title') }}</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-3">
                @foreach(__('training.modalities') as $modality)
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h4 class="font-semibold text-[#1a3a5c]">{{ $modality['title'] }}</h4>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $modality['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="catalogo" class="scroll-mt-24 bg-white py-12 sm:py-16" x-data="{ area: 'all' }">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold text-[#9a6b18]">{{ __('training.catalog_label') }}</p>
                <h2 class="mt-2 text-3xl font-semibold text-[#1a3a5c] sm:text-4xl">{{ __('training.catalog_title') }}</h2>
                <p class="mt-4 leading-relaxed text-slate-600">{{ __('training.catalog_desc') }}</p>
                @if(__('training.catalog_language_note'))
                    <p class="mt-3 text-sm text-slate-500">{{ __('training.catalog_language_note') }}</p>
                @endif
            </div>

            <div class="mt-8 flex flex-wrap gap-2" aria-label="{{ __('training.catalog_label') }}">
                <button type="button" @click="area = 'all'" :aria-pressed="(area === 'all').toString()"
                    :class="area === 'all' ? 'border-[#1a3a5c] bg-[#1a3a5c] text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-[#1a3a5c]'"
                    class="rounded-full border px-4 py-2 text-sm font-semibold transition-colors">{{ __('training.all_areas') }}</button>
                @foreach($categories as $key => $category)
                    <button type="button" @click="area = '{{ $key }}'" :aria-pressed="(area === '{{ $key }}').toString()"
                        :class="area === '{{ $key }}' ? 'border-[#1a3a5c] bg-[#1a3a5c] text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-[#1a3a5c]'"
                        class="rounded-full border px-4 py-2 text-sm font-semibold transition-colors">{{ __('training.categories.'.$key.'.title') }}</button>
                @endforeach
            </div>

            <div class="mt-10 space-y-14">
                @foreach($categories as $key => $category)
                    <section id="{{ $key }}" x-show="area === 'all' || area === '{{ $key }}'" aria-labelledby="title-{{ $key }}">
                        <div class="border-t-2 border-[#c9922a] pt-5">
                            <p class="text-sm font-semibold text-[#9a6b18]">{{ __('training.course_count', ['count' => count($category['courses'])]) }}</p>
                            <h3 id="title-{{ $key }}" class="mt-1 text-2xl font-semibold text-[#1a3a5c]">{{ __('training.categories.'.$key.'.title') }}</h3>
                            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-600">{{ __('training.categories.'.$key.'.desc') }}</p>
                        </div>

                        <div class="mt-6 grid items-start gap-3 md:grid-cols-2">
                            @foreach($category['courses'] as $course)
                                <details class="group rounded-xl border border-slate-200 bg-white shadow-sm open:border-[#c9922a]">
                                    <summary class="flex cursor-pointer list-none items-start justify-between gap-3 px-5 py-4 [&::-webkit-details-marker]:hidden">
                                        <span class="font-semibold leading-snug text-[#1a3a5c]">{{ $course[0] }}</span>
                                        <span aria-hidden="true" class="shrink-0 text-xl leading-none text-[#9a6b18] transition-transform group-open:rotate-45">+</span>
                                    </summary>
                                    <div class="border-t border-slate-100 px-5 pb-5 pt-4">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('training.course_details') }}</p>
                                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $course[1] }}</p>
                                        <a href="{{ route('contact', ['servico' => 'formacao', 'curso' => $course[0]]) }}" class="mt-4 inline-flex text-sm font-semibold text-[#1a3a5c] underline decoration-[#c9922a] underline-offset-4 hover:text-[#9a6b18]">{{ __('training.ask_course') }}</a>
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <h2 class="text-3xl font-semibold text-[#1a3a5c]">{{ __('training.practical_title') }}</h2>
            <p class="mt-3 max-w-3xl leading-relaxed text-slate-600">{{ __('training.practical_desc') }}</p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach(__('training.practical_programs') as $program)
                    <li class="rounded-lg border border-slate-200 px-5 py-4 text-sm font-medium text-[#1a3a5c]">{{ $program }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="border-t border-slate-200 bg-[#f8f7f4] py-12 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <h2 class="text-3xl font-semibold text-[#1a3a5c]">{{ __('training.tailored_title') }}</h2>
                <p class="mt-3 leading-relaxed text-slate-600">{{ __('training.tailored_desc') }}</p>
                <a href="{{ route('contact', ['servico' => 'formacao']) }}" class="mt-6 inline-flex rounded-md bg-[#1a3a5c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#10263d]">{{ __('training.tailored_button') }}</a>
                <p class="mt-6 text-xs leading-relaxed text-slate-500">{{ __('training.availability_note') }}</p>
            </div>
        </div>
    </section>
</x-layouts.public>
