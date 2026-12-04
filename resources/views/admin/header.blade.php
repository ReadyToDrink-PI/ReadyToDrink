@php
    $fixa = $fixa ?? false;
@endphp

<header class="shrink-0 {{ $fixa ? 'fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-[#121212] px-4 py-1 sm:px-6' : 'w-full' }}">
    <div class="mx-auto flex w-full max-w-[1600px] flex-wrap items-center justify-between gap-5 rounded-xl bg-black px-6 py-2.5 sm:px-8">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema h-14 w-auto object-contain">
        </a>

        @php
            $linksAdmin = [
                ['Início',    'admin.dashboard'],
                ['Pedidos',   'admin.pedidos.index'],
                ['Estoque',   'admin.produtos.index'],
            ];

            if (auth()->user()?->isAdmin()) {
                $linksAdmin[] = ['Fiscalização', 'admin.fiscalizacao.produtos.index'];
                $linksAdmin[] = ['Clientes', 'admin.clientes.index'];
            }
        @endphp

        <nav class="order-3 flex w-full items-center justify-center gap-10 border-t border-white/10 pt-4 font-cinzel text-base uppercase tracking-widest sm:order-none sm:w-auto sm:border-0 sm:pt-0 lg:gap-12"
             aria-label="Menu do administrador">
            @foreach ($linksAdmin as [$texto, $rota])
                <a href="{{ route($rota) }}"
                   class="border-b-2 pb-1 {{ request()->routeIs($rota) ? 'border-[#A61C1C]' : 'border-[#333333] hover:border-white/50' }}">{{ $texto }}</a>
            @endforeach
        </nav>

        <div class="relative flex items-center gap-6"
             x-data="{ menuAberto: false }"
             @click.outside="menuAberto = false"
             @keydown.escape.window="menuAberto = false">
            <a href="{{ route('admin.pedidos.index') }}" aria-label="Notificações" class="relative">
                <svg class="h-8 w-8 text-[#8E8E8E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0" />
                </svg>
                <span class="absolute -right-0.5 -top-0.5 h-3.5 w-3.5 rounded-full bg-[#A61C1C] ring-2 ring-black"></span>
            </a>

            <button type="button" @click="menuAberto = true" :aria-expanded="menuAberto"
                    aria-label="Foto do perfil" title="Alterar imagem de perfil"
                    class="relative shrink-0 rounded-full focus:outline-none focus:ring-2 focus:ring-[#A61C1C] focus:ring-offset-2 focus:ring-offset-black">
                @if (Auth::user()->foto_url)
                    <img src="{{ Auth::user()->foto_url }}" alt="Foto de {{ Auth::user()->name }}"
                         class="h-12 w-12 rounded-full object-cover">
                @else
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#A61C1C] font-cinzel text-lg font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                @endif

                <span class="absolute -bottom-0.5 -right-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-[#A61C1C] ring-2 ring-black">
                    <svg class="h-3 w-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h3l1.5-2h7L17 7h3v12H4V7Zm8 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
                    </svg>
                </span>
            </button>

            <a href="{{ route('profile.edit') }}" aria-label="Configurações" class="text-[#8E8E8E] hover:text-white">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="12" r="3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a2 2 0 0 0-1.9-.3 2 2 0 0 0-1 1.6V21h-4v-.1a2 2 0 0 0-1-1.6 2 2 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a2 2 0 0 0 .3-1.9 2 2 0 0 0-1.6-1H3v-4h.1a2 2 0 0 0 1.6-1 2 2 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a2 2 0 0 0 1.9.3 2 2 0 0 0 1-1.6V3h4v.1a2 2 0 0 0 1 1.6 2 2 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a2 2 0 0 0-.3 1.9 2 2 0 0 0 1.6 1H21v4h-.1a2 2 0 0 0-1.5 1Z" />
                </svg>
            </a>

            <button type="button" @click="menuAberto = ! menuAberto" :aria-expanded="menuAberto"
                    :class="menuAberto && 'text-white'" aria-label="Abrir menu da conta"
                    class="text-[#8E8E8E] transition hover:text-white">
                <svg class="h-6 w-6 transition" :class="menuAberto && 'rotate-180'"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <div x-show="menuAberto" x-transition.opacity style="display:none"
                 class="absolute right-0 top-full z-50 mt-3 w-72 rounded-xl border border-white/10 bg-black p-2 shadow-2xl">
                <a href="{{ route('profile.edit') }}#foto"
                   class="flex items-center gap-3 rounded-lg px-4 py-2.5 font-cinzel text-sm uppercase tracking-wider text-white transition hover:bg-white/10">
                    <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h3l1.5-2h7L17 7h3v12H4V7Zm8 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
                    </svg>
                    Alterar imagem de perfil
                </a>

                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 rounded-lg px-4 py-2.5 font-cinzel text-sm uppercase tracking-wider text-[#E5E5E5] transition hover:bg-white/10 hover:text-white">
                    <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                    Ir para o site
                </a>

                <div class="my-1 border-t border-white/10"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-4 py-2.5 text-left font-cinzel text-sm uppercase tracking-wider text-[#F5A8A8] transition hover:bg-white/10 hover:text-white">
                        <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                        </svg>
                        Sair do admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
