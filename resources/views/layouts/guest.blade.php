<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body class="bg-preto font-sans text-branco antialiased">
        @php
            $imagemLateral = asset('img/' . $attributes->get('imagem', 'whisky.png'));
        @endphp

        <div class="flex min-h-screen flex-col md:flex-row">

            {{-- Imagem: em cima no celular, à direita no computador --}}
            <div class="order-first h-48 bg-cover bg-center md:order-last md:h-auto md:w-1/2"
                 style="background-image: url('{{ $imagemLateral }}')">
            </div>

            <main class="relative flex w-full flex-col items-center justify-center px-6 py-10 md:w-1/2">
                {{-- Voltar para a home + tema --}}
                <div class="absolute left-4 right-4 top-4 flex items-center justify-between text-xs">
                    <a href="{{ route('home') }}" class="link-claro">← Voltar ao site</a>
                    <x-botao-tema />
                </div>

                <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema mb-8 mt-8 h-[150px] w-auto object-contain">

                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>