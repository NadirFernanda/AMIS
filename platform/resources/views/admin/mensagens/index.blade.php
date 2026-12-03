<x-layouts.admin>
    @php($mailRoute = request()->routeIs('comercial.*') ? 'comercial' : 'admin')
    <x-slot name="title">{{ $mailRoute === 'comercial' ? 'Mensagens comerciais' : 'Mensagens gerais' }}</x-slot>

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0f2640]">
                {{ $mailRoute === 'comercial' ? 'Caixa comercial' : 'Caixa geral' }}
                @if($naoLidas > 0)
                <span class="ml-2 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">{{ $naoLidas }}</span>
                @endif
            </h1>
            <p class="text-slate-500 text-sm mt-1">Pedidos e conversas por e-mail com os clientes.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
        <i data-lucide="check" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide w-3"></th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Remetente</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Assunto</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide hidden lg:table-cell">Mensagem</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Data</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Acções</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($mensagens as $m)
                <tr class="{{ ($m->lida && ! $m->has_unread_reply) ? 'hover:bg-slate-50' : 'bg-blue-50/40 hover:bg-blue-50' }} transition-colors">
                    {{-- Indicador não lida --}}
                    <td class="pl-5 py-4">
                        @if(!$m->lida || $m->has_unread_reply)
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        @endif
                    </td>

                    {{-- Remetente --}}
                    <td class="px-5 py-4">
                        <div class="{{ ($m->lida && ! $m->has_unread_reply) ? 'font-medium' : 'font-bold' }} text-[#0f2640]">{{ $m->name }}</div>
                        <div class="text-slate-400 text-xs">{{ $m->email }}</div>
                        @if($m->has_unread_reply)
                        <div class="mt-1 text-xs font-semibold text-blue-700">Nova resposta do cliente</div>
                        @endif
                        @if($m->empresa)
                        <div class="text-slate-400 text-xs">{{ $m->empresa }}</div>
                        @endif
                        @if($m->fornecedor)
                        <div class="text-[#c9922a] text-xs mt-0.5">→ {{ $m->fornecedor->nome_empresa }}</div>
                        @endif
                    </td>

                    {{-- Assunto --}}
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                            @switch($m->subject)
                                @case('consultoria') bg-[#1a3a5c]/10 text-[#1a3a5c] @break
                                @case('equipamentos') bg-teal-100 text-teal-700 @break
                                @case('parceria') bg-purple-100 text-purple-700 @break
                                @default bg-slate-100 text-slate-600
                            @endswitch
                        ">{{ $m->subject_label }}</span>
                    </td>

                    {{-- Pré-visualização --}}
                    <td class="px-5 py-4 hidden lg:table-cell">
                        <span class="text-slate-500 text-xs line-clamp-2 max-w-xs">{{ Str::limit($m->message, 80) }}</span>
                    </td>

                    {{-- Data --}}
                    <td class="px-5 py-4 text-slate-400 text-xs whitespace-nowrap">
                        {{ ($m->last_activity_at ?? $m->created_at)->format('d/m/Y') }}<br>
                        {{ ($m->last_activity_at ?? $m->created_at)->format('H:i') }}
                    </td>

                    {{-- Acções --}}
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route($mailRoute.'.mensagens.show', $m) }}"
                               class="inline-flex items-center gap-1 text-xs font-medium text-[#0f2640] hover:text-[#c9922a] transition-colors px-3 py-1.5 rounded-lg hover:bg-slate-100">
                                <i data-lucide="eye" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                Ver
                            </a>
                            <form method="POST" action="{{ route($mailRoute.'.mensagens.destroy', $m) }}"
                                  onsubmit="return confirm('Eliminar esta mensagem?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1 text-xs font-medium text-red-500 hover:text-red-700 transition-colors px-3 py-1.5 rounded-lg hover:bg-red-50">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-16 text-center text-slate-400">
                        <i data-lucide="mail" class="w-12 h-12 mx-auto mb-4 opacity-30" aria-hidden="true"></i>
                        <p class="font-medium">Nenhuma conversa recebida ainda.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($mensagens->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $mensagens->links() }}
        </div>
        @endif
    </div>
</x-layouts.admin>
