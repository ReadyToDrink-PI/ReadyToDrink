<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Ready Drink') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Cinzel:wght@400;600;700&family=Cinzel+Decorative:wght@400;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-preto font-sans text-branco antialiased">
        @php
            $imagemLateral = asset('img/' . $attributes->get('imagem', 'whisky.png'));
        @endphp

        <div class="flex min-h-screen flex-col md:flex-row">

            <div class="order-first h-48 bg-cover bg-center md:order-last md:h-auto md:w-1/2"
                 style="background-image: url('{{ $imagemLateral }}')">
            </div>

            <main class="flex w-full flex-col items-center justify-center px-6 py-10 md:w-1/2">
                    <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class=" mb-25 h-[150px] w-auto object-contain">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>