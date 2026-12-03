@php
    $usuario = auth()->user();
@endphp

{{-- Ícone de usuário com menu suspenso: configurações, painel (quando houver) e sair. --}}
<div class="relative" x-data="{ aberto: false }"
     @click.outside="aberto = false"
     @keydown.escape.window="aberto = false">

    <button type="button" @click="aberto = ! aberto" :aria-expanded="aberto"
            aria-label="Menu do usuário" title="Menu do usuário"
            class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-full border border-branco/40 text-branco transition hover:border-vermelho hover:text-vermelho focus:outline-none focus:ring-2 focus:ring-vermelho">
        @if ($usuario->foto_url)
            <img src="{{ $usuario->foto_url }}" alt="Foto de {{ $usuario->name }}" class="h-full w-full object-cover">
        @else
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="8" r="3.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0 1 14 0" />
            </svg>
        @endif
    </button>

    <div x-show="aberto" x-transition.opacity style="display:none"
         class="absolute right-0 top-full z-50 mt-3 w-60 rounded-xl border border-branco/20 bg-preto p-2 text-branco shadow-2xl">
        <div class="border-b border-branco/15 px-3 pb-2 pt-1">
            <p class="truncate font-cinzel text-xs font-bold uppercase tracking-wider">{{ $usuario->name }}</p>
            <p class="mt-0.5 text-[11px] capitalize text-branco/60">{{ $usuario->tipo }}</p>
        </div>

        <a href="{{ route('profile.edit') }}"
           class="mt-1 flex items-center gap-3 rounded-lg px-3 py-2.5 font-cinzel text-xs uppercase tracking-wider transition hover:bg-branco/10">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="3" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a2 2 0 0 0-1.9-.3 2 2 0 0 0-1 1.6V21h-4v-.1a2 2 0 0 0-1-1.6 2 2 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a2 2 0 0 0 .3-1.9 2 2 0 0 0-1.6-1H3v-4h.1a2 2 0 0 0 1.6-1 2 2 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a2 2 0 0 0 1.9.3 2 2 0 0 0 1-1.6V3h4v.1a2 2 0 0 0 1 1.6 2 2 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a2 2 0 0 0-.3 1.9 2 2 0 0 0 1.6 1H21v4h-.1a2 2 0 0 0-1.5 1Z" />
            </svg>
            Configurações da conta
        </a>

        @if ($usuario->podeAcessarPainel())
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-cinzel text-xs uppercase tracking-wider transition hover:bg-branco/10">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h7v7H4V4Zm9 0h7v4h-7V4ZM4 13h7v7H4v-7Zm9-3h7v10h-7V10Z" />
                </svg>
                Acessar painel administrativo
            </a>
        @endif

        <div class="my-1 border-t border-branco/15"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left font-cinzel text-xs uppercase tracking-wider text-vermelho transition hover:bg-vermelho/10">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                </svg>
                Sair da conta
            </button>
        </form>
    </div>
</div>
