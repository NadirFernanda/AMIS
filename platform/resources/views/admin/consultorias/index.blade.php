<x-layouts.admin>
    <x-slot name="title">Consultorias</x-slot>

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0f2640]">Pacotes de Consultoria</h1>
            <p class="text-slate-500 text-sm mt-1">Gerir os pacotes exibidos na página de serviços.</p>
        </div>
        <a href="{{ route('admin.consultorias.create') }}"
           class="inline-flex items-center gap-2 bg-[#0f2640] hover:bg-[#1a3a5c] text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            Novo Pacote
        </a>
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
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Ordem</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Pacote</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Destaque</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Estado</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">Acções</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($consultorias as $c)
                <tr class="hover:bg-slate-50 transition-colors">
                    {{-- Color bar + ordem --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-1 h-8 rounded-full shrink-0" style="background-color: {{ $c->cor }}"></div>
                            <span class="font-mono text-slate-400 text-xs">{{ $c->ordem }}</span>
                        </div>
                    </td>

                    {{-- Title + tagline --}}
                    <td class="px-5 py-4">
                        <div class="font-semibold text-[#0f2640]">{{ $c->titulo }}</div>
                        <div class="text-slate-400 text-xs mt-0.5 max-w-xs truncate">{{ $c->tagline }}</div>
                        <div class="text-slate-400 text-xs mt-0.5">{{ count($c->features ?? []) }} funcionalidades</div>
                    </td>

                    {{-- Destaque --}}
                    <td class="px-5 py-4">
                        @if($c->destaque)
                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <i data-lucide="star" class="w-3 h-3" aria-hidden="true"></i>
                            Destaque
                        </span>
                        @else
                        <span class="text-slate-300 text-xs">—</span>
                        @endif
                    </td>

                    {{-- Toggle ativo --}}
                    <td class="px-5 py-4">
                        <form method="POST" action="{{ route('admin.consultorias.toggle', $c) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full transition-colors
                                       {{ $c->ativo ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $c->ativo ? 'bg-green-500' : 'bg-slate-400' }}"></span>
                                {{ $c->ativo ? 'Ativo' : 'Inativo' }}
                            </button>
                        </form>
                    </td>

                    {{-- Acções --}}
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.consultorias.edit', $c) }}"
                               class="inline-flex items-center gap-1 text-xs font-medium text-[#0f2640] hover:text-[#c9922a] transition-colors px-3 py-1.5 rounded-lg hover:bg-slate-100">
                                <i data-lucide="square-pen" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                Editar
                            </a>
                            <form method="POST" action="{{ route('admin.consultorias.destroy', $c) }}"
                                  onsubmit="return confirm('Eliminar o pacote «{{ addslashes($c->titulo) }}»?')">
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
                    <td colspan="5" class="px-5 py-16 text-center text-slate-400">
                        <i data-lucide="shield-check" class="w-12 h-12 mx-auto mb-4 opacity-30" aria-hidden="true"></i>
                        <p class="font-medium">Nenhum pacote criado ainda.</p>
                        <a href="{{ route('admin.consultorias.create') }}" class="mt-2 inline-block text-[#c9922a] hover:underline text-sm">Criar o primeiro pacote</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($consultorias->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $consultorias->links() }}
        </div>
        @endif
    </div>
</x-layouts.admin>
