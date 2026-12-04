{{--
    Card de produto (home e catálogo): foto, nome, preço e os botões de ação.
    "Comprar" abre a página completa da bebida; o botão com emoji de carrinho
    adiciona sem sair da página e atualiza o contador do carrinho.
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

    {{-- Ações: "Comprar" abre os detalhes e o botão com emoji adiciona sem sair da página --}}
    <div class="mt-auto flex flex-col gap-1.5" x-data="carrinhoRapido()">
        <div class="flex items-stretch gap-1.5">
            <a href="{{ route('produto.show', $produto) }}" class="btn-card">Comprar</a>

            @auth
            @if (auth()->user()->podeComprar())
            <form method="POST" action="{{ route('cart.add') }}" class="flex shrink-0" @submit.prevent="adicionar($event)">
                @csrf
                <input type="hidden" name="produto_id" value="{{ $produto->id }}">
                <input type="hidden" name="quantidade" value="1">

                <button type="submit" aria-label="Adicionar ao carrinho" title="Adicionar ao carrinho"
                    class="btn-card w-10 flex-none px-0 text-base leading-none" :disabled="enviando"
                    :class="enviando && 'cursor-wait opacity-60'">

                    <img x-show="! enviando"
                        src="{{ asset('img/carrinho.png') }}"
                        alt="Carrinho"
                        class="w-5 h-5 object-contain">

                    <span x-show="enviando" style="display:none" aria-hidden="true">…</span>
                </button>
                </button>
            </form>
            @endif
            @else
            <a href="{{ route('login') }}"
                aria-label="Adicionar ao carrinho"
                title="Adicionar ao carrinho"
                class="btn-card w-10 flex-none px-0 text-base leading-none">
                <img src="{{ asset('img/carrinho.png') }}"
                    alt="Carrinho"
                    class="w-5 h-5 object-contain">
            </a>
            @endauth
        </div>

        <p x-show="mensagem" x-transition style="display:none" class="text-center text-[11px] text-green-500" x-text="mensagem"></p>
        <p x-show="erro" x-transition style="display:none" class="text-center text-[11px] text-red-400" x-text="erro"></p>

        @auth
        @if (! auth()->user()->podeComprar())
        <p class="text-center text-[10px] leading-4 text-branco/60">
            Contas de distribuidora não podem adicionar produtos ao carrinho.
        </p>
        @endif

        @can('update', $produto)
        <a href="{{ route('admin.produtos.edit', $produto) }}" class="btn-card">Editar</a>
        @endcan
        @endauth
    </div>
</article>