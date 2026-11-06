<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ready To Drink</title>
    @vite([
    'resources/css/app.css',
    'resources/css/navigation.css',
    'resources/css/filter.css',
    'resources/css/ecommerce.css',
    'resources/js/ecommerce.js'
])
</head>
<body>

@include('layouts.navigation')

    <section id="hero">
        <div class="seloVerify">
            <img src="{{ asset('img/ecommerce-hero.png') }}" alt="">
        </div>
        <img src="" alt="">
    </section>

    <div class="ecommerce-content">

    <!-- COLUNA DOS PRODUTOS -->
    <main class="ecommerce-main">

        <div class="search">
            <input type="text" placeholder="Pesquisar bebidas...">
            <button type="button">Pesquisar</button>

            <div class="selo">
                <img src="{{ asset('img/selos/Bebidas Oficiais.png') }}" alt="Bebidas Oficiais">
                <img src="{{ asset('img/selos/Distribuidora.png') }}" alt="Não Alcoolicas">
                <img src="{{ asset('img/selos/Não Alcoolicas.png') }}" alt="Distribuidora">
            </div>
        </div>

        <section id="drinks">

            @foreach (range(1, 8) as $numero)

                <article class="product-card">

                    <img
                        src="{{ asset('img/nao-alcoolicas/nao-alcoolica_'.$numero.'.png') }}"
                        alt="Bebida sem álcool {{ $numero }}"
                    >

                    <h4>Bebida sem álcool {{ $numero }}</h4>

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

            @endforeach

        </section>

        <div id="pages"></div>

    </main>


    <!-- COLUNA DOS FILTROS -->
    <aside class="filtros">

        @include('layouts.filter')

    </aside>

</div>

<footer class="flex flex-col items-center justify-center gap-3 py-10">
        <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema h-12 w-auto object-contain">
        <p class="text-xs text-branco/60">&copy; {{ date('Y') }} Ready To Drink</p>
</footer>

</body>
</html>