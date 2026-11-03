<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.head')

    {{-- Estilos e script próprios da home --}}
    @vite(['resources/css/home.css', 'resources/js/carrossel.js'])
</head>
<body>
    {{-- Menu principal: mostra Entrar/Cadastrar para visitantes e os links da conta para quem está logado --}}
    @include('layouts.navigation')

    <section id="hero">

        <div class="hero-carousel">

            <div class="hero-track">

                <article class="hero-slide active">

                    <img src="{{ asset('img/carrossel/carrossel_1.png') }}"
                         alt="Bebidas Ready to Drink"
                         class="hero-image">

                    <div class="hero-content">
                        <div class="txt">
                            <h1>Ready to</h1>
                            <h4>Bebidas à altura dos seus melhores momentos.</h4>
                            <h2>Drink</h2>
                            <span class="question">?</span>
                        </div>

                        <div class="btn">
                            <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="hero-btn">Adquirir</a>
                            <a href="#sobre" class="hero-btn">Conhecer</a>
                        </div>
                    </div>

                </article>


                <article class="hero-slide">

                    <img src="{{ asset('img/carrossel/carrossel_2.png') }}"
                         alt="Variedade de bebidas"
                         class="hero-image">

                    <div class="hero-content">
                        <div class="txt">
                            <h1>Descubra</h1>
                            <h4>Novas experiências para todos os momentos.</h4>
                            <h2>Novos sabores</h2>
                        </div>

                        <div class="btn">
                            <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="hero-btn">Adquirir</a>
                            <a href="#sobre" class="hero-btn">Conhecer</a>
                        </div>
                    </div>

                </article>


                <article class="hero-slide">

                    <img src="{{ asset('img/carrossel/carrossel_3.png') }}"
                         alt="Ready to Drink para todos os momentos"
                         class="hero-image">

                    <div class="hero-content">
                        <div class="txt">
                            <h1>Ready para</h1>
                            <h4>Encontre suas bebidas favoritas em um só lugar.</h4>
                            <h2>Todo momento</h2>
                        </div>

                        <div class="btn">
                            <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="hero-btn">Adquirir</a>
                            <a href="#sobre" class="hero-btn">Conhecer</a>
                        </div>
                    </div>

                </article>

            </div>

            <button class="hero-arrow prev" type="button" aria-label="Imagem anterior">
                &#10094;
            </button>

            <button class="hero-arrow next" type="button" aria-label="Próxima imagem">
                &#10095;
            </button>

        </div>

        <a href="#opcoes" class="hero-options">Opções</a>

    </section>


    <div class="opcoes" id="opcoes">
        <a href="#drinks" class="opcao">Drinks</a>
        <button type="button">Vinhos</button>
        <button type="button">Destilados</button>
        <button type="button">Champagnes</button>
        <button type="button">Cervejas</button>
        <a href="#sem-alcool" class="opcao">Sem álcool</a>
    </div>

    <div class="news">

        {{-- Espaços reservados para os banners de novidades --}}
        <img src="{{ asset('img/placeholder.svg') }}" alt="Novidade em breve">
        <img src="{{ asset('img/placeholder.svg') }}" alt="Ready to Drink em breve">

    </div>


    <section class="drink">

        <div id="drinks">

            <h2>Drinks</h2>

            <div class="cards">

                @foreach (range(1, 8) as $numero)
                    <article class="product-card">
                        <img src="{{ asset('img/drinks/drink'.$numero.'.png') }}" alt="Drink {{ $numero }}">
                        <h4>Drink {{ $numero }}</h4>

                        <div class="btn">
                            <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="product-buy">Comprar</a>
                            <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="product-cart" aria-label="Adicionar ao carrinho">🛒</a>
                        </div>
                    </article>
                @endforeach

            </div>

        </div>

    </section>


    <section id="respiro">
        <h2>Por trás de cada drink, existe uma história.</h2>
        <p>Do clássico ao contemporâneo, o universo das bebidas está sempre se reinventando. Novos ingredientes, combinações e formas de preparo ampliam as possibilidades, incluindo alternativas sem álcool para diferentes preferências e ocasiões.</p>
    </section>

    <section class="distribuidoras">
        <h2>Distribuidoras</h2>
        <div class="distrIcons">
            @foreach (range(1, 10) as $numero)
                <img src="{{ asset('img/placeholder.svg') }}" alt="Distribuidora {{ $numero }}">
            @endforeach
        </div>
    </section>

    <section class="semAlcool" id="sem-alcool">

        <h2>Sem álcool</h2>

        <div class="cards">

            @foreach (range(1, 8) as $numero)
                <article class="product-card">
                    <img src="{{ asset('img/nao-alcoolicas/nao-alcoolica_'.$numero.'.png') }}" alt="Bebida sem álcool {{ $numero }}">
                    <h4>Bebida sem álcool {{ $numero }}</h4>

                    <div class="btn">
                        <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="product-buy">Comprar</a>
                        <a href="{{ auth()->check() ? route('cart') : route('login') }}" class="product-cart" aria-label="Adicionar ao carrinho">🛒</a>
                    </div>
                </article>
            @endforeach

        </div>

    </section>

    <section id="sobre">
        <h2>Sobre</h2>
        <h3>Quem nós Somos?</h3>
        <p>Somos uma plataforma criada para modernizar a forma
        como bebidas são encontradas.</p>
        <div class="objetivo">
            <p>Nosso objetivo é aproximar consumidores, bares, adegas e distribuidores por meio de uma experiência simples, digital e integrada.</p>
            <img src="{{ asset('img/placeholder.svg') }}" alt="Imagem sobre a Ready to Drink">
        </div>
        <h3>Mais praticidade para quem compra.</h3>
        <h3>Mais controle para quem vende.</h3>
        <div class="faq">
            <a href="{{ route('faq') }}" class="faq-button">FAQ</a>
            <p>Ficou com alguma dúvida?
            Confira nossa página de FAQ e veja as perguntas mais frequentes.</p>
        </div>
    </section>

    <section id="contatos">
        <h2>Contatos</h2>
        <div class="form">
            <div class="info">
                <img src="{{ asset('img/placeholder.svg') }}" alt="Ícone de WhatsApp">
                <h4>WhatsApp</h4>
                <h4>(11) 08312-0932</h4>
            </div>
            <div class="info">
                <img src="{{ asset('img/placeholder.svg') }}" alt="Ícone de e-mail">
                <h4>E-mail</h4>
                <h4>contato@readytodrink.com</h4>
            </div>
            <div class="info">
                <img src="{{ asset('img/placeholder.svg') }}" alt="Ícone de Instagram">
                <h4>Instagram</h4>
                <h4>@readytodrink</h4>
            </div>

            <div class="formulario">
                <h3>Nos envie uma mensagem</h3>

                <form class="dados" onsubmit="return false;">
                    <input type="text" class="campo" placeholder="Seu nome" aria-label="Seu nome">
                    <input type="email" class="campo" placeholder="Seu e-mail" aria-label="Seu e-mail">
                    <textarea class="campo" rows="4" placeholder="Escreva sua mensagem" aria-label="Sua mensagem"></textarea>
                    <button type="submit" class="btn-vermelho self-start">Enviar</button>
                </form>
            </div>
        </div>
    </section>

    <section id="patrocinadores">

        <div class="sponsor-track">

            <div class="sponsor-group">

                @foreach (range(1, 6) as $numero)
                    <img src="{{ asset('img/placeholder.svg') }}" alt="Patrocinador {{ $numero }}">
                @endforeach

            </div>

            <div class="sponsor-group" aria-hidden="true">

                @foreach (range(1, 6) as $numero)
                    <img src="{{ asset('img/placeholder.svg') }}" alt="">
                @endforeach

            </div>

        </div>

    </section>

    <footer class="flex flex-col items-center justify-center gap-3 py-10">
        <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema h-12 w-auto object-contain">
        <p class="text-xs text-branco/60">&copy; {{ date('Y') }} Ready To Drink</p>
    </footer>
</body>
</html>
