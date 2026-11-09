<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    {{-- <x-app-layout forcar-escuro> deixa a página sempre no tema escuro (usada no catálogo) --}}
    @php($forcarEscuro = $attributes->has('forcar-escuro'))

    <head>
        @include('partials.head')

        {{-- Cada página pode acrescentar CSS/JS próprios com @push('head') --}}
        @stack('head')
    </head>

    <body class="min-h-screen bg-preto font-sans text-branco antialiased">
        {{-- Visitante (sem login) precisa confirmar que é maior de 18 --}}
        @guest
            <x-verifica-idade />
        @endguest

        @include('layouts.navigation')

        {{-- Avisos de sucesso / erro (somem sozinhos) --}}
        @include('partials.avisos')

        @isset($header)
            <header class="border-b border-branco/20">
                <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6">{{ $header }}</div>
            </header>
        @endisset

        <main>{{ $slot }}</main>

        {{-- Rodapé: aparece em todas as telas, menos no painel do admin --}}
        @unless (request()->routeIs('admin.*'))
            <x-rodape />
        @endunless
    </body>
</html>