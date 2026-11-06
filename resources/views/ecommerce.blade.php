<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ready To Drink</title>
    @vite([
        'resources/css/app.css',
        'resources/css/filter.css',
        'resources/css/ecommerce.css',
        'resources/js/app.js',
        'resources/js/ecommerce.js',
    ])
</head>
<body>

@include('layouts.navigation')

<section id="hero">
    <div class="seloVerify">
        <img src="{{ asset('img/ecommerce-hero.png') }}" alt="Ready To Drink">
    </div>
</section>

{{-- A barra de pesquisa e o filtro fazem parte do mesmo formulário: os dois botões "Pesquisar" consultam o banco. --}}
<form method="GET" action="{{ route('ecommerce') }}" class="ecommerce-content">

    <!-- COLUNA DOS PRODUTOS -->
    <main class="ecommerce-main">

        <div class="search">
            <input type="search" name="busca" value="{{ $busca }}" placeholder="Pesquisar bebidas...">
            <button type="submit">Pesquisar</button>
        </div>

        <section id="drinks">

            @forelse ($produtos as $produto)

                <article class="product-card">

                    @if ($produto->selos)
                        <div class="product-selos">
                            @foreach ($produto->selos as $selo)
                                <img src="{{ asset($selo['imagem']) }}"
                                     alt="{{ $selo['titulo'] }}"
                                     title="{{ $selo['titulo'] }}">
                            @endforeach
                        </div>
                    @endif

                    <img
                        src="{{ $produto->imagem_url ?? asset('img/placeholder.svg') }}"
                        alt="{{ $produto->nome }}"
                    >

                    <h4>{{ $produto->nome }}</h4>

                    <p class="product-price">{{ $produto->preco_formatado }}</p>

                    <div class="btn">

                        <a href="{{ auth()->check() ? route('cart') : route('login') }}"
                           class="product-buy">
                            Comprar
                        </a>

                        <a href="{{ auth()->check() ? route('cart') : route('login') }}"
                           class="product-cart"
                           aria-label="Adicionar ao carrinho">
                            🛒
                        </a>

                    </div>

                </article>

            @empty

                <div class="no-products">
                    @if ($catalogoVazio)
                        <p>Ainda não há produtos cadastrados para aparecer nas pesquisas.</p>
                        <p>Assim que novas bebidas forem cadastradas, elas aparecerão aqui.</p>
                    @else
                        <p>Nenhuma bebida encontrada.</p>

                        @if ($temFiltros)
                            <a href="{{ route('ecommerce') }}">Limpar filtros</a>
                        @endif
                    @endif
                </div>

            @endforelse

        </section>

        @if ($produtos->hasPages())
            <nav id="pages" aria-label="Paginação dos produtos">
                @if ($produtos->onFirstPage())
                    <span class="page-link disabled" aria-hidden="true">&lt;</span>
                @else
                    <a href="{{ $produtos->previousPageUrl() }}" class="page-link" aria-label="Página anterior">&lt;</a>
                @endif

                @foreach ($produtos->getUrlRange(1, $produtos->lastPage()) as $pagina => $url)
                    <a href="{{ $url }}"
                       class="page-link {{ $produtos->currentPage() === $pagina ? 'active' : '' }}"
                       @if ($produtos->currentPage() === $pagina) aria-current="page" @endif>
                        {{ str_pad((string) $pagina, 2, '0', STR_PAD_LEFT) }}
                    </a>
                @endforeach

                @if ($produtos->hasMorePages())
                    <a href="{{ $produtos->nextPageUrl() }}" class="page-link" aria-label="Próxima página">&gt;</a>
                @else
                    <span class="page-link disabled" aria-hidden="true">&gt;</span>
                @endif
            </nav>
        @endif

    </main>


    <!-- COLUNA DOS FILTROS -->
    <aside class="filtros">

        @include('layouts.filter')

    </aside>

</form>

<footer class="flex flex-col items-center justify-center gap-3 py-10">
    <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema h-12 w-auto object-contain">
    <p class="text-xs text-branco/60">&copy; {{ date('Y') }} Ready To Drink</p>
</footer>

</body>
</html>
