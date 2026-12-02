<x-layouts.admin>
    <x-slot name="title">Novo Cliente</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.clientes.index') }}" class="text-sm text-slate-500 hover:text-[#1a3a5c] flex items-center gap-1.5 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
            Voltar
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-slate-200 p-8">
            <h2 class="text-lg font-bold text-[#0f2640] mb-6">Dados do Novo Cliente</h2>

            <form method="POST" action="{{ route('admin.clientes.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Nome Completo *</label>
                        <input type="text" name="name" required value="{{ old('name') }}"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] @error('name') border-red-300 bg-red-50 @enderror"
                            placeholder="João da Silva">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Email *</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] @error('email') border-red-300 bg-red-50 @enderror"
                            placeholder="joao@empresa.ao">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Empresa</label>
                        <input type="text" name="empresa" value="{{ old('empresa') }}"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c]"
                            placeholder="Nome da empresa">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Telefone</label>
                        <input type="text" name="telefone" value="{{ old('telefone') }}"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c]"
                            placeholder="+244 9XX XXX XXX">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Estado</label>
                    <select name="status"
                        class="w-full sm:w-48 px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] bg-white">
                        <option value="pendente" {{ old('status', 'pendente') === 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="ativo"    {{ old('status') === 'ativo'    ? 'selected' : '' }}>Ativo</option>
                        <option value="inativo"  {{ old('status') === 'inativo'  ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>

                <hr class="border-slate-100">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5" x-data="{ show: false }">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Palavra-passe *</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" required
                                class="w-full px-4 py-3 pr-11 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c] @error('password') border-red-300 bg-red-50 @enderror"
                                placeholder="Mínimo 8 caracteres">
                            <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                <i data-lucide="eye" x-show="!show" class="w-4 h-4" aria-hidden="true"></i>
                                <i data-lucide="eye-off" x-show="show" class="w-4 h-4" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Confirmar Palavra-passe *</label>
                        <input :type="show ? 'text' : 'password'" name="password_confirmation" required
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#1a3a5c]/30 focus:border-[#1a3a5c]"
                            placeholder="Repetir palavra-passe">
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="bg-[#c9922a] hover:bg-[#a67a22] text-white font-bold px-6 py-3 rounded-xl text-sm transition-colors">
                        Criar Cliente
                    </button>
                    <a href="{{ route('admin.clientes.index') }}"
                       class="text-slate-500 hover:text-slate-700 text-sm font-medium px-4 py-3 rounded-xl hover:bg-slate-100 transition-colors">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
