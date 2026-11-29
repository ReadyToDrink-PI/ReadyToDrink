@php($fixa = $fixa ?? false)

<header class="shrink-0 {{ $fixa ? 'fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-[#121212] px-4 py-2 sm:px-6' : 'w-full' }}">
    <div class="mx-auto flex w-full max-w-[1600px] flex-wrap items-center justify-between gap-5 rounded-xl bg-black px-6 py-3 sm:px-8">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema h-10 w-auto object-contain">
        </a>

        <nav class="order-3 flex w-full items-center justify-center gap-8 border-t border-white/10 pt-4 font-cinzel text-xs uppercase tracking-widest sm:order-none sm:w-auto sm:border-0 sm:pt-0 lg:gap-10"
             aria-label="Menu do administrador">
            @foreach ([
                ['Início',    'admin.dashboard'],
                ['Pedidos',   'admin.pedidos.index'],
                ['Estoque',   'admin.produtos.index'],
                ['Clientes',  'admin.clientes.index'],
            ] as [$texto, $rota])
                <a href="{{ route($rota) }}"
                   class="border-b-2 pb-1 {{ request()->routeIs($rota) ? 'border-[#A61C1C]' : 'border-[#333333] hover:border-white/50' }}">{{ $texto }}</a>
            @endforeach
        </nav>

        <div class="relative flex items-center gap-4"
             x-data="{ menuAberto: false }"
             @click.outside="menuAberto = false"
             @keydown.escape.window="menuAberto = false">
            <a href="{{ route('admin.pedidos.index') }}" aria-label="Notificações" class="relative">
                <svg class="h-6 w-6 text-[#8E8E8E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0" />
                </svg>
                <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-[#A61C1C] ring-2 ring-black"></span>
            </a>

            <button type="button" @click="menuAberto = true" :aria-expanded="menuAberto"
                    aria-label="Foto do perfil" title="Alterar imagem de perfil"
                    class="relative shrink-0 rounded-full focus:outline-none focus:ring-2 focus:ring-[#A61C1C] focus:ring-offset-2 focus:ring-offset-black">
                @if (Auth::user()->foto_url)
                    <img src="{{ Auth::user()->foto_url }}" alt="Foto de {{ Auth::user()->name }}"
                         class="h-9 w-9 rounded-full object-cover">
                @else
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#A61C1C] font-cinzel text-sm font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                @endif

                <span class="absolute -bottom-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-[#A61C1C] ring-2 ring-black">
                    <svg class="h-2.5 w-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h3l1.5-2h7L17 7h3v12H4V7Zm8 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
                    </svg>
                </span>
            </button>

            <a href="{{ route('profile.edit') }}" aria-label="Configurações" class="text-[#8E8E8E] hover:text-white">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <circle cx="12" cy="12" r="3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a2 2 0 0 0-1.9-.3 2 2 0 0 0-1 1.6V21h-4v-.1a2 2 0 0 0-1-1.6 2 2 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a2 2 0 0 0 .3-1.9 2 2 0 0 0-1.6-1H3v-4h.1a2 2 0 0 0 1.6-1 2 2 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a2 2 0 0 0 1.9.3 2 2 0 0 0 1-1.6V3h4v.1a2 2 0 0 0 1 1.6 2 2 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a2 2 0 0 0-.3 1.9 2 2 0 0 0 1.6 1H21v4h-.1a2 2 0 0 0-1.5 1Z" />
                </svg>
            </a>

            <button type="button" @click="menuAberto = ! menuAberto" :aria-expanded="menuAberto"
                    :class="menuAberto && 'text-white'" aria-label="Abrir menu da conta"
                    class="text-[#8E8E8E] transition hover:text-white">
                <svg class="h-4 w-4 transition" :class="menuAberto && 'rotate-180'"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <div x-show="menuAberto" x-transition.opacity style="display:none"
                 class="absolute right-0 top-full z-50 mt-3 w-56 rounded-xl border border-white/10 bg-black p-2 shadow-2xl">
                <a href="{{ route('profile.edit') }}#foto"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-cinzel text-[11px] uppercase tracking-wider text-white transition hover:bg-white/10">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h3l1.5-2h7L17 7h3v12H4V7Zm8 3a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
                    </svg>
                    Alterar imagem de perfil
                </a>

                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 font-cinzel text-[11px] uppercase tracking-wider text-[#E5E5E5] transition hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                    Ir para o site
                </a>

                <div class="my-1 border-t border-white/10"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left font-cinzel text-[11px] uppercase tracking-wider text-[#F5A8A8] transition hover:bg-white/10 hover:text-white">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                        </svg>
                        Sair do admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
