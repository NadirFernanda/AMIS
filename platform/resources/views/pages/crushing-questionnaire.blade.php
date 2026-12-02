<x-layouts.public>
    <x-slot name="title">{{ __('questionnaire.title') }}</x-slot>
    <x-slot name="description">{{ __('questionnaire.description') }}</x-slot>

    <section class="border-b border-slate-100 bg-white py-14 sm:py-18">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <a href="{{ route('services') }}#areas" class="text-sm font-semibold text-[#9a6b18] hover:underline">← {{ __('questionnaire.back') }}</a>
            <h1 class="mt-5 text-3xl font-semibold text-[#1a3a5c] sm:text-4xl">{{ __('questionnaire.title') }}</h1>
            <p class="mt-4 max-w-3xl leading-relaxed text-slate-600">{{ __('questionnaire.intro') }}</p>
        </div>
    </section>

    <section class="bg-white py-14 sm:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            @if(session('success'))
                <div role="status" class="mb-8 rounded-xl border border-teal-200 bg-teal-50 p-5 font-semibold text-teal-800">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div role="alert" class="mb-8 rounded-xl border border-red-200 bg-red-50 p-5 text-red-800">
                    <p class="font-semibold">{{ __('questionnaire.validation_error') }}</p>
                    <ul class="mt-2 list-disc pl-5 text-sm">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('questionnaire.crushing.store') }}" class="space-y-8">
                @csrf
                <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-[#1a3a5c]">{{ __('questionnaire.section_contact') }}</h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        @foreach([
                            ['company', 'text', true], ['name', 'text', true],
                            ['email', 'email', true], ['phone', 'tel', false],
                            ['company_location', 'text', false], ['project_location', 'text', false],
                        ] as [$field, $type, $required])
                            <div>
                                <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.' . $field) }} @if($required)<span class="text-red-600">*</span>@endif</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" @required($required)
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-[#1a3a5c]">{{ __('questionnaire.section_project') }}</h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        @foreach(['project_type', 'stage'] as $field)
                            <div>
                                <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.' . $field) }}</label>
                                <select id="{{ $field }}" name="{{ $field }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">
                                    <option value="">{{ __('questionnaire.select') }}</option>
                                    @foreach(__('questionnaire.options.' . $field) as $value => $label)
                                        <option value="{{ $value }}" @selected(old($field) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                    <fieldset class="mt-6">
                        <legend class="text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.support') }}</legend>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach(__('questionnaire.options.support') as $value => $label)
                                <label class="flex items-center gap-3 text-sm text-slate-700">
                                    <input type="checkbox" name="support[]" value="{{ $value }}" @checked(in_array($value, (array) old('support', []), true)) class="rounded border-slate-300 text-[#1a3a5c]">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <div class="mt-6">
                        <label for="objective" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.objective') }} <span class="text-red-600">*</span></label>
                        <textarea id="objective" name="objective" rows="4" required class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">{{ old('objective') }}</textarea>
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-[#1a3a5c]">{{ __('questionnaire.section_material') }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ __('questionnaire.unknown_hint') }}</p>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        @foreach([
                            ['material', 'text', true], ['feed_size_mm', 'number', false],
                            ['moisture_pct', 'number', false], ['abrasiveness', 'text', false],
                        ] as [$field, $type, $required])
                            <div>
                                <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.' . $field) }} @if($required)<span class="text-red-600">*</span>@endif</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" @if($type === 'number') step="any" min="0" @endif @required($required)
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5">
                        <label for="feed_distribution" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.feed_distribution') }}</label>
                        <textarea id="feed_distribution" name="feed_distribution" rows="3" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">{{ old('feed_distribution') }}</textarea>
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-[#1a3a5c]">{{ __('questionnaire.section_output') }}</h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        @foreach([
                            ['capacity_t_h', 'number'], ['days_year', 'number'],
                            ['shifts_day', 'number'], ['hours_shift', 'number'],
                        ] as [$field, $type])
                            <div>
                                <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.' . $field) }}</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" step="any" min="0" value="{{ old($field) }}"
                                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">
                            </div>
                        @endforeach
                    </div>
                    @foreach(['target_fractions', 'product_quality'] as $field)
                        <div class="mt-5">
                            <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.' . $field) }}</label>
                            <textarea id="{{ $field }}" name="{{ $field }}" rows="3" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">{{ old($field) }}</textarea>
                        </div>
                    @endforeach
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-[#1a3a5c]">{{ __('questionnaire.section_site') }}</h2>
                    <div class="mt-6">
                        <label for="configuration" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.configuration') }}</label>
                        <select id="configuration" name="configuration" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">
                            <option value="">{{ __('questionnaire.select') }}</option>
                            @foreach(__('questionnaire.options.configuration') as $value => $label)
                                <option value="{{ $value }}" @selected(old('configuration') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @foreach(['power_source', 'environment', 'existing_equipment', 'other_requirements'] as $field)
                        <div class="mt-5">
                            <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('questionnaire.fields.' . $field) }}</label>
                            @if($field === 'power_source')
                                <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ old($field) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">
                            @else
                                <textarea id="{{ $field }}" name="{{ $field }}" rows="3" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#1a3a5c] focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/20">{{ old($field) }}</textarea>
                            @endif
                        </div>
                    @endforeach
                </section>

                <div class="border-t border-slate-200 pt-8">
                    <p class="text-sm text-slate-600">{{ __('questionnaire.submit_hint') }}</p>
                    <button type="submit" class="mt-5 rounded-md bg-[#1a3a5c] px-7 py-3 font-semibold text-white hover:bg-[#10263d]">{{ __('questionnaire.submit') }}</button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.public>
