<x-layouts.public>
    <x-slot name="title">{{ __('contact.page_title') }}</x-slot>
    <x-slot name="description">{{ __('contact.page_desc') }}</x-slot>

    <x-page-intro :eyebrow="__('contact.header_label')" :title="__('contact.header_title')" :description="__('contact.header_desc')" />

    {{-- CONTACT SECTION --}}
    <section class="py-12 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-5 gap-8">

            {{-- Contact info --}}
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-[#1a3a5c] mb-2">{{ __('contact.info_title') }}</h2>
                    <p class="text-slate-500 text-sm">{{ __('contact.info_desc') }}</p>
                </div>

                <div class="border-t border-slate-200 pt-5">
                    <p class="text-sm text-slate-500">{{ __('contact.label_location') }}</p>
                    <p class="mt-1 font-semibold text-[#1a3a5c]">Luanda, Angola</p>
                </div>
                <div class="border-t border-slate-200 pt-5">
                    <p class="text-sm text-slate-500">{{ __('contact.label_email') }}</p>
                    <a href="mailto:geral@amis.ao" class="mt-1 inline-block font-semibold text-[#1a3a5c] underline underline-offset-4">geral@amis.ao</a>
                </div>
                <img src="/img/13.jpeg" alt="" class="h-48 w-full rounded-lg object-cover">
            </div>

            {{-- Contact form --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8">
                    <h3 class="text-xl font-extrabold text-[#1a3a5c] mb-6">{{ __('contact.send_message') }}</h3>

                    @if(session('success'))
                    <div class="bg-[#0d8a7d]/10 border border-[#0d8a7d]/20 text-[#0d8a7d] rounded-xl p-4 mb-6 flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('contact.field_name') }} <span class="text-red-500">*</span></label>
                                <input type="text" name="name" required
                                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] transition-all"
                                    placeholder="{{ __('contact.placeholder_name') }}"
                                    value="{{ old('name') }}">
                                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('contact.field_email') }} <span class="text-red-500">*</span></label>
                                <input type="email" name="email" required
                                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] transition-all"
                                    placeholder="{{ __('contact.placeholder_email') }}"
                                    value="{{ old('email') }}">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('contact.field_company') }}</label>
                            <input type="text" name="company"
                                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] transition-all"
                                placeholder="{{ __('contact.placeholder_company') }}"
                                value="{{ old('company') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('contact.field_subject') }} <span class="text-red-500">*</span></label>
                            @php
                                $serviceSubjects = ['consultoria', 'equipamentos', 'tratamento', 'planeamento', 'prospeccao', 'formacao'];
                                $selectedSubject = old('subject', in_array(request('servico'), $serviceSubjects, true) ? request('servico') : null);
                            @endphp
                            <select name="subject" required
                                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] transition-all bg-white">
                                <option value="" disabled @selected(!$selectedSubject)>{{ __('contact.field_subject') }}</option>
                                @foreach([
                                    'consultoria' => __('contact.subject_consulting'),
                                    'equipamentos' => __('contact.subject_equipment'),
                                    'tratamento' => __('contact.subject_processing'),
                                    'planeamento' => __('contact.subject_planning'),
                                    'prospeccao' => __('contact.subject_prospecting'),
                                    'formacao' => __('contact.subject_training'),
                                    'parceria' => __('contact.subject_partnership'),
                                    'outro' => __('contact.subject_general'),
                                ] as $value => $label)
                                <option value="{{ $value }}" @selected($selectedSubject === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('subject')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">{{ __('contact.field_message') }} <span class="text-red-500">*</span></label>
                            @php
                                $requestedCourse = request('curso');
                                $courseMessage = is_string($requestedCourse) && trim($requestedCourse) !== ''
                                    ? __('contact.training_interest', ['course' => Str::limit($requestedCourse, 150)])
                                    : '';
                            @endphp
                            <textarea name="message" rows="5" required
                                class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] transition-all resize-none"
                                placeholder="{{ __('contact.placeholder_message') }}">{{ old('message', $courseMessage) }}</textarea>
                            @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit"
                            class="w-full bg-[#1a3a5c] hover:bg-[#0f2640] text-white font-bold py-3.5 rounded-xl transition-colors text-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            {{ __('contact.submit_btn') }}
                        </button>

                        <p class="text-slate-400 text-xs text-center">Os seus dados são tratados com confidencialidade e não serão partilhados com terceiros.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
