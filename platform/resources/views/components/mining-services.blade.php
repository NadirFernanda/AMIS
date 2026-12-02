<div class="grid gap-5 md:grid-cols-2">
    @foreach(__('services.areas') as $key => $area)
    <article class="border-t border-slate-200 py-6 pr-6">
        <h3 class="text-xl font-semibold text-[#1a3a5c]">{{ $area['title'] }}</h3>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $area['desc'] }}</p>
        <a href="{{ route('contact', ['servico' => $key]) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#1a3a5c] hover:text-[#c9922a]">
            {{ __('services.request_btn') }}
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </article>
    @endforeach
</div>
