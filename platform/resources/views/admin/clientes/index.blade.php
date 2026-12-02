<x-layouts.admin>
    <x-slot name="title">Clientes</x-slot>

    {{-- Filtros --}}
    <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">
        <div class="relative flex-1 max-w-sm">
            <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none">
                <i data-lucide="search" class="w-4 h-4 text-slate-400" aria-hidden="true"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Pesquisar nome, email ou empresa..."
                class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] bg-white">
        </div>
        <select name="status" onchange="this.form.submit()"
            class="border border-slate-200 rounded-xl text-sm px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 bg-white text-slate-700">
            <option value="">Todos os estados</option>
            <option value="ativo"    {{ request('status') === 'ativo'    ? 'selected' : '' }}>Ativo</option>
            <option value="pendente" {{ request('status') === 'pendente' ? 'selected' : '' }}>Pendente</option>
            <option value="inativo"  {{ request('status') === 'inativo'  ? 'selected' : '' }}>Inativo</option>
        </select>
        @if(request('search') || request('status'))
        <a href="{{ route('admin.clientes.index') }}"
           class="flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 px-3 py-2.5 rounded-xl border border-slate-200 bg-white transition-colors">
            <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
            Limpar
        </a>
        @endif
        <a href="{{ route('admin.clientes.create') }}"
           class="sm:ml-auto flex items-center gap-2 bg-[#c9922a] hover:bg-[#a67a22] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors whitespace-nowrap">
            <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
            Novo Cliente
        </a>
    </form>

    {{-- Tabela --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        @if($clientes->isEmpty())
        <div class="py-16 text-center">
            <i data-lucide="users-round" class="w-12 h-12 text-slate-300 mx-auto mb-3" aria-hidden="true"></i>
            <p class="text-slate-500 font-medium">Nenhum cliente encontrado.</p>
            <a href="{{ route('admin.clientes.create') }}" class="mt-3 inline-flex text-[#c9922a] text-sm font-semibold hover:underline">
                Criar primeiro cliente →
            </a>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="text-left px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Cliente</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden md:table-cell">Empresa</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Registado em</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</th>
                        <th class="text-right px-6 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Acções</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($clientes as $cliente)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#1a3a5c]/10 flex items-center justify-center shrink-0">
                                    <span class="text-[#1a3a5c] font-bold text-sm">{{ strtoupper(substr($cliente->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-700">{{ $cliente->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $cliente->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-slate-600 hidden md:table-cell">
                            {{ $cliente->empresa ?? '—' }}
                        </td>
                        <td class="px-4 py-4 text-slate-400 text-xs hidden lg:table-cell">
                            {{ $cliente->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            <form method="POST" action="{{ route('admin.clientes.toggle', $cliente) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" title="Clique para alterar estado"
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer transition-colors
                                        {{ $cliente->status === 'ativo'    ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' :
                                           ($cliente->status === 'pendente' ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200') }}">
                                    {{ ucfirst($cliente->status) }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.clientes.show', $cliente) }}"
                                   class="text-slate-400 hover:text-[#1a3a5c] transition-colors" title="Ver detalhes">
                                    <i data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('admin.clientes.edit', $cliente) }}"
                                   class="text-slate-400 hover:text-[#c9922a] transition-colors" title="Editar">
                                    <i data-lucide="square-pen" class="w-4 h-4" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.clientes.destroy', $cliente) }}"
                                      onsubmit="return confirm('Eliminar {{ addslashes($cliente->name) }}? Esta Acção não pode ser revertida.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors" title="Eliminar">
                                        <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if($clientes->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $clientes->links() }}
        </div>
        @endif
        @endif
    </div>
</x-layouts.admin>
