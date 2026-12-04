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
        @include('partials.transicao-pagina')

        {{-- Estas telas incluem o header do admin dentro do próprio conteúdo --}}
        @php(
            $headerProprio = request()->routeIs('admin.dashboard')
                || request()->routeIs('admin.produtos.index')
                || request()->routeIs('admin.pedidos.index')
                || request()->routeIs('admin.clientes.index')
                || request()->routeIs('admin.fiscalizacao.*')
        )
        @unless ($headerProprio)
            @include('layouts.navigation')

            {{-- Espaço reservado para a navbar fixa --}}
            @php($alturaNavbar = request()->routeIs('admin.*') || request()->routeIs('profile.edit') ? 'h-[74px]' : 'h-[73px]')
            <div class="{{ $alturaNavbar }}" aria-hidden="true"></div>
        @endunless

        {{-- Avisos de sucesso / erro (somem sozinhos) --}}
        @include('partials.avisos')

        @isset($header)
            <header class="border-b border-branco/20">
                <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6">{{ $header }}</div>
            </header>
        @endisset

        <main>{{ $slot }}</main>

        {{-- Rodapé: aparece em todas as telas, menos no painel do admin --}}
        @unless (request()->routeIs('admin.*') || request()->routeIs('profile.edit'))
            <x-rodape />
        @endunless
    </body>
</html>