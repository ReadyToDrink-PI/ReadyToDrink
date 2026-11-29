{{-- Seção com título, "Ver todos" e grade de cards. Uso: <x-secao-produtos id="drinks" titulo="Drinks" :categoria="$idDrinks" :produtos="$drinks" /> --}}
@props(['id', 'titulo', 'produtos', 'categoria' => null, 'vazio' => 'Em breve, novidades por aqui.'])

<section id="{{ $id }}" class="mx-auto my-8 w-[94%] max-w-[1300px] scroll-mt-20 border border-branco/40 p-4">

    <div class="mb-4 flex items-end justify-between">
        <h2 class="relative pb-2 font-cinzel text-4xl font-bold after:absolute after:bottom-0 after:left-0 after:h-[4px] after:w-16 after:bg-vermelho">{{ $titulo }}</h2>

        <a href="{{ route('ecommerce', ['categories' => array_filter([$categoria])]) }}"
           class="border-b border-vermelho pb-0.5 font-cinzel text-xs transition hover:text-vermelho">Ver todos →</a>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        @forelse ($produtos as $produto)
            <x-card-produto :produto="$produto" />
        @empty
            <p class="col-span-full py-10 text-center font-cinzel text-sm text-branco/60">{{ $vazio }}</p>
        @endforelse
    </div>
</section>