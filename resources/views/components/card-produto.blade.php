{{--
    Card de produto (home e catálogo): foto, nome, preço e um botão "Comprar".
    Clicar na foto, no nome ou no preço abre a página do produto.
    Visitante -> "Comprar" leva ao login. Cliente -> vai para o carrinho. Admin -> link para editar.
    Uso: <x-card-produto :produto="$produto" />
--}}
@props(['produto'])

<article class="group relative flex flex-col overflow-hidden border border-branco/30 bg-preto p-2 transition duration-300 hover:-translate-y-1 hover:border-vermelho hover:shadow-[0_10px_25px_rgba(180,16,25,0.25)]">

    {{-- Selos (só aparecem se o model Produto tiver o campo "selos") --}}
    @if (! empty($produto->selos))
        <div class="absolute right-3 top-3 z-10 flex flex-row items-start gap-1">
            @foreach ($produto->selos as $selo)
                <img src="{{ asset($selo['imagem']) }}" alt="{{ $selo['titulo'] }}" title="{{ $selo['titulo'] }}"
                     class="w-7 drop-shadow-lg">
            @endforeach
        </div>
    @endif

    {{-- Parte que abre a página do produto --}}
    <a href="{{ route('produto.show', $produto) }}" class="block" aria-label="Ver detalhes de {{ $produto->nome }}">
        <img src="{{ $produto->imagem_url ?? asset('img/placeholder.svg') }}" alt="{{ $produto->nome }}"
             class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-105">

        <h4 class="mt-3 truncate text-center font-cinzel text-sm font-semibold">{{ $produto->nome }}</h4>

        <p class="mb-3 mt-1 text-center font-cinzel text-base font-bold">{{ $produto->preco_formatado }}</p>
    </a>

    {{-- Botão (fora do link) --}}
    @auth
        @if (auth()->user()->can('update', $produto))
            <a href="{{ route('admin.produtos.edit', $produto) }}" class="btn-card mt-auto">Editar</a>
        @elseif (auth()->user()->podeComprar())
            <form method="POST" action="{{ route('cart.add') }}" class="mt-auto flex">
                @csrf
                <input type="hidden" name="produto_id" value="{{ $produto->id }}">
                <button type="submit" name="ir" value="carrinho" class="btn-card">Comprar</button>
            </form>
        @else
            <span class="btn-card mt-auto cursor-not-allowed opacity-60">Indisponível</span>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn-card mt-auto">Comprar</a>
    @endauth
</article>