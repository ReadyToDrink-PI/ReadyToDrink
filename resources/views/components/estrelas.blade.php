{{-- Estrelas da nota (0 a 5). Uso: <x-estrelas :nota="4.3" class="text-xl" /> --}}
@props(['nota' => 0])

<span {{ $attributes->merge(['class' => 'inline-flex gap-0.5']) }} role="img" aria-label="Nota {{ number_format((float) $nota, 1, ',', '') }} de 5">
    @foreach (range(1, 5) as $n)
        <span class="{{ $nota >= $n - 0.25 ? 'text-yellow-400' : ($nota >= $n - 0.75 ? 'text-yellow-400/60' : 'text-branco/30') }}">★</span>
    @endforeach
</span>