<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar na plataforma — AMIS</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f7f6f2] font-sans text-[#1a3a5c] antialiased">
    <header class="border-b border-[#1a3a5c]/15 bg-white">
        <div class="mx-auto flex h-20 max-w-6xl items-center justify-between px-5 sm:px-8">
            <a href="{{ route('home') }}" aria-label="AMIS — site público">
                <img src="/img/logo-amis.svg" alt="AMIS" width="126" height="48" class="h-11 w-auto">
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#1a3a5c] hover:underline">
                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
                <span class="hidden sm:inline">Voltar ao site</span>
                <span class="sm:hidden">Site</span>
            </a>
        </div>
    </header>

    <main class="mx-auto grid min-h-[calc(100vh-10rem)] max-w-6xl items-center gap-12 px-5 py-12 sm:px-8 lg:grid-cols-[minmax(0,1fr)_27rem] lg:gap-20 lg:py-20">
        <section class="order-2 max-w-xl lg:order-1">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#9a6b18]">AMIS / Plataforma</p>
            <h1 class="mt-5 max-w-lg text-4xl font-semibold leading-[1.12] tracking-tight sm:text-5xl">Um acesso para a equipa e os clientes.</h1>
            <p class="mt-6 max-w-md text-lg leading-relaxed text-slate-600">Entre com o endereço associado à sua conta. A plataforma apresenta automaticamente a área correspondente ao seu perfil.</p>

            <div class="mt-10 max-w-md border-t border-[#1a3a5c]/20">
                <div class="grid grid-cols-[7rem_1fr] gap-4 border-b border-[#1a3a5c]/15 py-4 text-sm">
                    <span class="font-bold text-[#1a3a5c]">Administração</span>
                    <span class="text-slate-600">Pedidos, clientes e conteúdo do site.</span>
                </div>
                <div class="grid grid-cols-[7rem_1fr] gap-4 border-b border-[#1a3a5c]/15 py-4 text-sm">
                    <span class="font-bold text-[#1a3a5c]">Comercial</span>
                    <span class="text-slate-600">Conversas recebidas no endereço comercial.</span>
                </div>
                <div class="grid grid-cols-[7rem_1fr] gap-4 border-b border-[#1a3a5c]/15 py-4 text-sm">
                    <span class="font-bold text-[#1a3a5c]">Clientes</span>
                    <span class="text-slate-600">Dados da conta e acesso aos serviços AMIS.</span>
                </div>
            </div>
        </section>

        <section aria-labelledby="login-title" class="order-1 border border-[#1a3a5c]/15 bg-white p-6 sm:p-9 lg:order-2">
            <div class="mb-7 border-b border-slate-200 pb-6">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#9a6b18]">Acesso seguro</p>
                <h2 id="login-title" class="mt-2 text-2xl font-semibold text-[#1a3a5c]">Entrar na plataforma</h2>
                <p class="mt-1 text-sm text-slate-500">Use as credenciais da sua conta AMIS.</p>
            </div>

            @if($errors->any())
                <div role="alert" class="mb-5 flex gap-3 border-l-2 border-red-600 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <i data-lucide="circle-alert" class="mt-0.5 h-4 w-4 shrink-0" aria-hidden="true"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#1a3a5c]">Endereço de e-mail</label>
                    <div class="relative">
                        <i data-lucide="at-sign" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" aria-hidden="true"></i>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            class="w-full rounded-md border border-slate-300 bg-white py-3 pl-10 pr-3 text-sm text-slate-900 outline-none transition focus:border-[#1a3a5c] focus:ring-2 focus:ring-[#1a3a5c]/15 @error('email') border-red-500 @enderror"
                            placeholder="email@empresa.ao">
                    </div>
                </div>

                <div x-data="{ show: false }">
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#1a3a5c]">Palavra-passe</label>
                    <div class="relative">
                        <i data-lucide="lock-keyhole" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" aria-hidden="true"></i>
                        <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                            class="w-full rounded-md border border-slate-300 bg-white py-3 pl-10 pr-12 text-sm text-slate-900 outline-none transition focus:border-[#1a3a5c] focus:ring-2 focus:ring-[#1a3a5c]/15">
                        <button type="button" @click="show = !show" :aria-label="show ? 'Ocultar palavra-passe' : 'Mostrar palavra-passe'"
                            class="absolute inset-y-0 right-2 flex w-9 items-center justify-center text-slate-500 hover:text-[#1a3a5c]">
                            <i data-lucide="eye" x-show="!show" class="h-4 w-4" aria-hidden="true"></i>
                            <i data-lucide="eye-off" x-show="show" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#1a3a5c] focus:ring-[#1a3a5c]/20">
                    Manter sessão iniciada
                </label>

                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-md bg-[#1a3a5c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0f2640]">
                    Entrar
                    <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
                </button>
            </form>

            <p class="mt-7 border-t border-slate-200 pt-5 text-sm text-slate-600">Ainda não tem acesso? <a href="{{ route('contact') }}" class="font-semibold text-[#1a3a5c] underline underline-offset-4">Fale com a equipa AMIS</a>.</p>
        </section>
    </main>

    <footer class="border-t border-[#1a3a5c]/10 px-5 py-5 text-center text-xs text-slate-500">© {{ date('Y') }} AMIS · Angola Mining Innovation &amp; Solutions</footer>
</body>
</html>
