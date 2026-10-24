{{-- Abas Cliente | Distribuidora | Adega. Por enquanto só "Cliente" está ativa. --}}
@props(['ativa' => 'cliente'])

@php
    $abas = ['cliente' => 'Cliente', 'distribuidora' => 'Distribuidora', 'adega' => 'Adega'];
@endphp

<nav class="mb-8 flex justify-center gap-4 font-cinzel text-sm uppercase">
    @foreach ($abas as $chave => $texto)
        @if ($chave === $ativa)
            <span class="border-b-2 border-vermelho px-2 pb-1">{{ $texto }}</span>
        @else
            <span class="cursor-not-allowed border-b border-branco/50 px-2 pb-1 text-branco/40" title="Em breve">{{ $texto }}</span>
        @endif
    @endforeach
</nav>