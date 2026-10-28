<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-preto font-sans text-branco antialiased">
        {{-- Visitante (sem login) precisa confirmar que é maior de 18 --}}
        @guest
            <x-verifica-idade />
        @endguest

        @include('layouts.navigation')

        {{-- Mensagens de sucesso / erro de qualquer tela --}}
        @if (session('sucesso') || session('erro'))
            <div class="mx-auto max-w-5xl px-4 pt-4 sm:px-6">
                <div class="rounded-2xl border px-4 py-3 text-sm {{ session('erro') ? 'border-vermelho text-red-500' : 'border-branco/30' }}">
                    {{ session('sucesso') ?? session('erro') }}
                </div>
            </div>
        @endif

        @isset($header)
            <header class="border-b border-branco/20">
                <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6">{{ $header }}</div>
            </header>
        @endisset

        <main>{{ $slot }}</main>
    </body>
</html>