@props(['eyebrow' => null, 'title', 'description' => null])
<header class="border-b border-slate-100 bg-white py-10 sm:py-12">
    <div class="mx-auto max-w-5xl px-4 sm:px-6">
        @if($eyebrow)<p class="text-sm font-semibold text-[#9a6b18]">{{ $eyebrow }}</p>@endif
        <h1 class="mt-2 max-w-4xl text-4xl font-semibold leading-tight tracking-tight text-[#1a3a5c] sm:text-5xl">{{ $title }}</h1>
        @if($description)<p class="mt-3 max-w-2xl text-lg leading-relaxed text-slate-600">{{ $description }}</p>@endif
        @if($slot->isNotEmpty())<div class="mt-5 flex flex-wrap gap-4">{{ $slot }}</div>@endif
    </div>
</header>
