@props(['qtd' => 0])

<a href="{{ auth()->check() ? route('cart') : route('login') }}"
   class="group relative inline-flex items-center p-1 text-branco hover:opacity-80 transition-opacity"
   aria-label="Carrinho de compras">
    {{-- Imagem do seu carrinho personalizada --}}
    <img src="{{ asset('img/carrinho.png') }}"
         alt="Carrinho"
         class="icone-tema h-6 w-6 object-contain">

    {{-- Contador de itens --}}
    @if ($qtd > 0)
        <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-vermelho text-[10px] font-bold text-white">
            {{ $qtd > 99 ? '99+' : $qtd }}
        </span>
    @endif
</a>