<x-layouts.cliente>
    <x-slot name="title">A minha área</x-slot>

    <div class="mx-auto max-w-5xl">
        <div class="mb-9">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#9a6b18]">Conta AMIS</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-[#1a3a5c] sm:text-4xl">Olá, {{ $user->name }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-600">Consulte os seus dados e encontre a forma certa de falar com a nossa equipa.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(17rem,1fr)]">
            <section class="border border-[#1a3a5c]/15 bg-white" aria-labelledby="services-title">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h2 id="services-title" class="text-xl font-semibold text-[#1a3a5c]">Como podemos ajudar</h2>
                    <p class="mt-1 text-sm text-slate-500">Escolha o próximo passo para a sua necessidade.</p>
                </div>
                @foreach([
                    ['route' => 'services', 'icon' => 'briefcase-business', 'title' => 'Consultoria e serviços', 'description' => 'Conheça as áreas em que a AMIS pode apoiar a sua operação.'],
                    ['route' => 'training', 'icon' => 'book-open', 'title' => 'Formação técnica', 'description' => 'Explore os temas de capacitação para profissionais e equipas.'],
                    ['route' => 'contact', 'icon' => 'mail', 'title' => 'Contactar a equipa', 'description' => 'Envie-nos a sua questão ou solicite uma proposta.'],
                ] as $item)
                    <a href="{{ route($item['route']) }}" class="group flex items-start gap-4 border-b border-slate-100 px-6 py-5 last:border-0 hover:bg-[#f7f6f2]">
                        <i data-lucide="{{ $item['icon'] }}" class="mt-0.5 h-5 w-5 shrink-0 text-[#1a3a5c]" aria-hidden="true"></i>
                        <span class="min-w-0 flex-1">
                            <span class="block font-semibold text-[#1a3a5c]">{{ $item['title'] }}</span>
                            <span class="mt-1 block text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</span>
                        </span>
                        <i data-lucide="arrow-up-right" class="h-4 w-4 shrink-0 text-[#1a3a5c] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true"></i>
                    </a>
                @endforeach
            </section>

            <section class="self-start border border-[#1a3a5c]/15 bg-white" aria-labelledby="account-title">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h2 id="account-title" class="text-xl font-semibold text-[#1a3a5c]">Dados da conta</h2>
                    <p class="mt-1 text-sm text-slate-500">Informação associada ao seu acesso.</p>
                </div>
                <dl class="divide-y divide-slate-100 px-6">
                    <div class="py-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Nome</dt>
                        <dd class="mt-1 break-words text-sm font-semibold text-[#1a3a5c]">{{ $user->name }}</dd>
                    </div>
                    <div class="py-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">E-mail</dt>
                        <dd class="mt-1 break-all text-sm font-semibold text-[#1a3a5c]">{{ $user->email }}</dd>
                    </div>
                    <div class="py-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Empresa</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#1a3a5c]">{{ $user->empresa ?: '—' }}</dd>
                    </div>
                    <div class="py-4">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Estado da conta</dt>
                        <dd class="mt-1 text-sm font-semibold text-[#1a3a5c]">{{ ucfirst($user->status) }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        <section class="mt-8 border border-[#1a3a5c]/15 bg-white" aria-labelledby="testimonial-title">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 id="testimonial-title" class="text-xl font-semibold text-[#1a3a5c]">Partilhar a sua experiência</h2>
                <p class="mt-1 text-sm text-slate-500">Os testemunhos aparecem no site apenas após revisão da equipa.</p>
            </div>
            <div class="px-6 py-5">
                @if(session('testemunho_enviado'))
                    <p role="status" class="flex items-center gap-2 text-sm font-semibold text-[#1a3a5c]"><i data-lucide="circle-check" class="h-4 w-4" aria-hidden="true"></i>Testemunho recebido. Obrigado pelo seu contributo.</p>
                @elseif($jaTestemunhou)
                    <p class="text-sm text-slate-600">Já submeteu um testemunho. Obrigado pelo seu contributo.</p>
                @else
                    <details @if($errors->has('cargo') || $errors->has('texto') || $errors->has('rating')) open @endif>
                        <summary class="cursor-pointer text-sm font-semibold text-[#1a3a5c] underline underline-offset-4">Escrever testemunho</summary>

                        @if($errors->has('cargo') || $errors->has('texto') || $errors->has('rating'))
                            <ul role="alert" class="mt-4 list-inside list-disc text-sm text-red-700">
                                @foreach($errors->only(['cargo', 'texto', 'rating']) as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        @endif

                        <form method="POST" action="{{ route('cliente.testemunho.store') }}" class="mt-5 max-w-2xl space-y-5" x-data="{ rating: {{ (int) old('rating', 0) }} }">
                            @csrf
                            <div>
                                <label for="cargo" class="mb-1 block text-sm font-semibold text-[#1a3a5c]">Cargo ou função</label>
                                <input id="cargo" type="text" name="cargo" value="{{ old('cargo') }}" required maxlength="100"
                                    class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-[#1a3a5c] focus:ring-2 focus:ring-[#1a3a5c]/15">
                            </div>
                            <div>
                                <span class="mb-2 block text-sm font-semibold text-[#1a3a5c]">Classificação</span>
                                <div class="flex gap-1" role="group" aria-label="Classificação de 1 a 5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <button type="button" @click="rating = {{ $i }}" :aria-pressed="(rating === {{ $i }}).toString()" aria-label="{{ $i }} {{ $i === 1 ? 'estrela' : 'estrelas' }}" class="rounded-sm p-1 focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]">
                                            <i data-lucide="star" class="h-6 w-6 text-[#1a3a5c]" :class="rating >= {{ $i }} ? 'opacity-100' : 'opacity-25'" aria-hidden="true"></i>
                                        </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" :value="rating">
                            </div>
                            <div>
                                <label for="texto" class="mb-1 block text-sm font-semibold text-[#1a3a5c]">A sua experiência com a AMIS</label>
                                <textarea id="texto" name="texto" rows="4" required minlength="20" maxlength="1000"
                                    class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-[#1a3a5c] focus:ring-2 focus:ring-[#1a3a5c]/15">{{ old('texto') }}</textarea>
                                <p class="mt-1 text-xs text-slate-500">Mínimo de 20 caracteres.</p>
                            </div>
                            <button type="submit" class="rounded-sm bg-[#1a3a5c] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#102b46]">Enviar testemunho</button>
                        </form>
                    </details>
                @endif
            </div>
        </section>
    </div>
</x-layouts.cliente>
