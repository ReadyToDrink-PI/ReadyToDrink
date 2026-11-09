{{-- <head> comum às telas. Páginas com <x-app-layout forcar-escuro> ficam sempre no tema escuro --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'Ready Drink') }}</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Cinzel:wght@400;600;700&family=Cinzel+Decorative:wght@400;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">

{{-- Aplica o tema salvo ANTES da página aparecer (evita piscar) --}}
<script>
    if (localStorage.getItem('tema') === 'claro') document.documentElement.classList.add('claro');
</script>

{{-- Páginas que só existem no visual escuro ficam sempre escuras --}}
@if (! empty($forcarEscuro))
    <script>document.documentElement.classList.remove('claro');</script>
@endif

@vite(['resources/css/app.css', 'resources/js/app.js'])