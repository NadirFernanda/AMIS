<x-layouts.admin>
    @php($mailRoute = request()->routeIs('comercial.*') ? 'comercial' : 'admin')
    <x-slot name="title">Mensagem</x-slot>

    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route($mailRoute.'.mensagens.index') }}"
           class="text-slate-400 hover:text-[#0f2640] transition-colors">
            <i data-lucide="chevron-left" class="w-5 h-5" aria-hidden="true"></i>
        </a>
        <div>
            <h1 class="text-2xl font-extrabold text-[#0f2640]">Mensagem de {{ $mensagem->name }}</h1>
            <p class="text-slate-500 text-sm mt-0.5">Recebida em {{ $mensagem->created_at->format('d/m/Y \à\s H:i') }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 max-w-3xl rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="mb-6 max-w-3xl rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="max-w-3xl space-y-6">
        {{-- Remetente --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-semibold text-[#0f2640] text-sm uppercase tracking-wide mb-4">Remetente</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-slate-400 text-xs mb-1">Nome</p>
                    <p class="font-semibold text-[#0f2640]">{{ $mensagem->name }}</p>
                </div>
                <div>
                    <p class="text-slate-400 text-xs mb-1">Email</p>
                    <a href="mailto:{{ $mensagem->email }}"
                       class="font-medium text-[#c9922a] hover:underline">{{ $mensagem->email }}</a>
                </div>
                @if($mensagem->empresa)
                <div>
                    <p class="text-slate-400 text-xs mb-1">Empresa</p>
                    <p class="font-medium text-slate-700">{{ $mensagem->empresa }}</p>
                </div>
                @endif
                @if($mensagem->fornecedor && auth()->user()->isAdmin())
                <div>
                    <p class="text-slate-400 text-xs mb-1">Fornecedor pedido</p>
                    <a href="{{ route('admin.fornecedores.edit', $mensagem->fornecedor) }}"
                       class="font-medium text-[#c9922a] hover:underline">{{ $mensagem->fornecedor->nome_empresa }}</a>
                </div>
                @endif
            </div>
        </div>

        @if($mensagem->source !== 'email')
        {{-- Pedido recebido pelo formulário --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-[#0f2640] text-sm uppercase tracking-wide">Pedido inicial · Formulário AMIS</h2>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                    @switch($mensagem->subject)
                        @case('consultoria') bg-[#1a3a5c]/10 text-[#1a3a5c] @break
                        @case('equipamentos') bg-teal-100 text-teal-700 @break
                        @case('parceria') bg-purple-100 text-purple-700 @break
                        @default bg-slate-100 text-slate-600
                    @endswitch
                ">{{ $mensagem->subject_label }}</span>
            </div>
            <div class="bg-slate-50 rounded-xl p-5 text-slate-700 text-sm leading-relaxed whitespace-pre-wrap">{{ $mensagem->message }}</div>
        </div>
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="font-semibold text-[#0f2640]">Histórico da conversa</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $mensagem->emails->count() }} {{ $mensagem->emails->count() === 1 ? 'e-mail' : 'e-mails' }} nesta conversa.</p>

            @forelse($mensagem->emails as $email)
            <article class="mt-5 rounded-xl border p-5 {{ $email->direction === 'inbound' ? 'border-blue-200 bg-blue-50/40' : 'border-slate-200 bg-slate-50' }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wide {{ $email->direction === 'inbound' ? 'text-blue-700' : 'text-[#0f2640]' }}">
                        {{ $email->direction === 'inbound' ? 'Recebido do cliente' : 'Enviado pela AMIS' }}
                        @if($email->status === 'failed') · Falhou @endif
                        @if($email->status === 'sending') · Envio em curso @endif
                    </span>
                    <time class="text-xs text-slate-500">{{ ($email->occurred_at ?? $email->created_at)->format('d/m/Y H:i') }}</time>
                </div>
                <dl class="mt-3 grid gap-1 text-sm text-slate-600">
                    <div><dt class="inline font-semibold">De:</dt> <dd class="inline">{{ $email->from_email }}</dd></div>
                    <div><dt class="inline font-semibold">Para:</dt> <dd class="inline">{{ $email->to_email }}</dd></div>
                    <div><dt class="inline font-semibold">Assunto:</dt> <dd class="inline">{{ $email->subject }}</dd></div>
                </dl>
                <div class="mt-4 whitespace-pre-wrap break-words border-t border-slate-200 pt-4 text-sm leading-relaxed text-slate-800">{{ $email->body }}</div>
                @if($email->attachments)
                <div class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-600">
                    <strong>Anexos recebidos:</strong>
                    @foreach($email->attachments as $attachment)
                        @if(isset($attachment['id']))
                        <a class="ml-2 font-semibold text-[#0f2640] underline" href="{{ route($mailRoute.'.mensagens.anexos', [$mensagem, $email, $attachment['id']]) }}">{{ $attachment['filename'] ?? 'Anexo' }}</a>
                        @else
                        <span class="ml-2">{{ $attachment['filename'] ?? 'Anexo' }}</span>
                        @endif
                    @endforeach
                </div>
                @endif
            </article>
            @empty
            <p class="mt-4 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-500">Ainda não há e-mails nesta conversa.</p>
            @endforelse
        </section>

        <section id="responder" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="font-semibold text-[#0f2640]">Responder por Email</h2>
            <p class="mt-2 text-sm font-semibold text-[#0f2640]">De: {{ $mailRoute === 'comercial' ? config('mail.commercial_address') : config('mail.from.address') }}</p>
            <p class="mt-1 text-sm text-slate-500">Para: {{ $mensagem->email }}</p>
            @if(!in_array(config('mail.default'), ['smtp', 'resend'], true))
            <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                O envio de e-mail ainda não está configurado no servidor. Configure o Resend antes de responder pelo painel.
            </p>
            @else
            <form method="POST" action="{{ route($mailRoute.'.mensagens.responder', $mensagem) }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="resposta" class="mb-2 block text-sm font-semibold text-slate-700">A sua resposta</label>
                    <textarea id="resposta" name="resposta" rows="7" required minlength="5" maxlength="10000"
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-[#0f2640] focus:outline-none focus:ring-2 focus:ring-[#0f2640]/20">{{ old('resposta') }}</textarea>
                    @error('resposta')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="rounded-xl bg-[#0f2640] px-6 py-3 text-sm font-semibold text-white hover:bg-[#1a3a5c]">Enviar Resposta</button>
            </form>
            @endif
        </section>

        {{-- Acções --}}
        <div class="flex items-center gap-3">
            <a href="#responder"
               class="inline-flex items-center gap-2 bg-[#0f2640] hover:bg-[#1a3a5c] text-white font-semibold px-6 py-3 rounded-xl text-sm transition-colors">
                <i data-lucide="reply" class="w-4 h-4" aria-hidden="true"></i>
                Responder por Email
            </a>
            <form method="POST" action="{{ route($mailRoute.'.mensagens.destroy', $mensagem) }}"
                  onsubmit="return confirm('Eliminar esta mensagem definitivamente?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center gap-2 border border-red-200 text-red-500 hover:bg-red-50 font-medium px-6 py-3 rounded-xl text-sm transition-colors">
                    <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                    Eliminar
                </button>
            </form>
            <a href="{{ route($mailRoute.'.mensagens.index') }}" class="text-slate-500 hover:text-slate-700 text-sm font-medium transition-colors px-2">
                Voltar ao inbox
            </a>
        </div>
    </div>
</x-layouts.admin>
