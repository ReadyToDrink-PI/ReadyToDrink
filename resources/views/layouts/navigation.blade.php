@php
    $user = Auth::user();

    // O header do admin sÃ³ aparece no painel; o site pÃºblico mantÃ©m a navbar normal.
    $areaAdmin = request()->routeIs('admin.*') || request()->routeIs('profile.edit');

    // Links do menu: [texto, rota, padrÃ£o da rota para marcar como ativo]
    if ($areaAdmin && $user?->podeAcessarPainel()) {
        $links = [
            ['InÃ­cio',   'admin.dashboard',      'admin.dashboard'],
            ['Pedidos',  'admin.pedidos.index',  'admin.pedidos.*'],
            ['Produtos', 'admin.produtos.index', 'admin.produtos.*'],
        ];

        if ($user->isAdmin()) {
            $links[] = ['FiscalizaÃ§Ã£o', 'admin.fiscalizacao.produtos.index', 'admin.fiscalizacao.produtos.*'];
            $links[] = ['Clientes', 'admin.clientes.index', 'admin.clientes.*'];
        }
    } else {
        $links = [['InÃ­cio', 'home', 'home'], ['Bebidas', 'ecommerce', 'ecommerce'], ['FAQ', 'faq', 'faq']];

        if ($user?->podeComprar()) {
            $links[] = ['Meus pedidos', 'pedidos.index', 'pedidos.*'];
        }
    }

    // Carrinho: aparece para visitante (leva ao login) e para perfis que podem comprar.
    // Distribuidora nÃ£o compra, entÃ£o nÃ£o vÃª o Ã­cone no site pÃºblico.
    $mostrarCarrinho = ! ($areaAdmin && $user?->podeAcessarPainel())
        && (! $user || $user->podeComprar());
    $qtdCarrinho = ($user && $mostrarCarrinho) ? \App\Models\CarrinhoItem::where('user_id', $user->id)->sum('quantidade') : 0;

    // Telas sÃ³ escuras (home, carrinho, bebidas) escondem o botÃ£o de tema
    $mostrarTema = empty($forcarEscuro);

    $ativo = 'border-b-2 border-vermelho';
    $inativo = 'border-b-2 border-transparent hover:border-branco/50';
@endphp

@if ($areaAdmin && $user?->podeAcessarPainel())
    @include('admin.header', ['fixa' => true])
@else

<nav x-data="{ aberto: false }"
     class="fixed inset-x-0 top-0 z-40 border-b border-branco/20 bg-preto text-branco shadow-[0_4px_20px_rgba(0,0,0,0.35)]">

    {{-- Celular: logo + botÃµes. Computador (lg): 3 colunas = logo | links | carrinho, tema e sair --}}
    <div class="flex items-center justify-between px-4 py-3 sm:px-8 lg:grid lg:grid-cols-[1fr_auto_1fr]">

        {{-- ESQUERDA: logo --}}
        <a href="{{ route('home') }}" class="justify-self-start">
            <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema h-12 w-auto object-contain">
        </a>

        {{-- MEIO: links --}}
        <div class="hidden items-center justify-center gap-6 font-cinzel text-sm uppercase lg:flex lg:whitespace-nowrap">
            @foreach ($links as [$texto, $rota, $padrao])
                <a href="{{ route($rota) }}" class="pb-1 {{ request()->routeIs($padrao) ? $ativo : $inativo }}">{{ $texto }}</a>
            @endforeach
        </div>

        {{-- DIREITA: carrinho, tema e menu do usuÃ¡rio (ou Entrar/Cadastrar) --}}
        <div class="hidden items-center justify-end gap-3 lg:flex lg:justify-self-end">
            @auth
                <x-notificacoes-sino />
            @endauth

            @if ($mostrarCarrinho)
                <x-icone-carrinho :qtd="$qtdCarrinho" />
            @endif

            @if ($mostrarTema)
                <x-botao-tema />
            @endif

            @auth
                <x-menu-usuario />
            @else
                <a href="{{ route('login') }}" class="btn-contorno">Entrar</a>
                <a href="{{ route('register') }}" class="btn-vermelho px-5 py-2">Cadastrar</a>
            @endauth
        </div>

        {{-- BotÃµes do celular --}}
        <div class="flex items-center gap-1 lg:hidden">
            @auth
                <x-notificacoes-sino />
            @endauth

            @if ($mostrarCarrinho)
                <x-icone-carrinho :qtd="$qtdCarrinho" />
            @endif

            @if ($mostrarTema)
                <x-botao-tema/>
            @endif

            <button type="button" @click="aberto = ! aberto" aria-label="Abrir menu"
                    class="rounded-md p-2 hover:bg-branco/10 focus:outline-none focus:ring-2 focus:ring-vermelho">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="! aberto" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="aberto" style="display:none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu no celular --}}
    <div :class="{ 'hidden': ! aberto }" class="hidden border-t border-branco/20 px-4 py-4 lg:hidden">
        @auth
            <p class="mb-3 text-sm text-branco/70">{{ $user->name }}</p>
        @endauth

        <div class="flex flex-col gap-3 font-cinzel text-sm uppercase">
            @foreach ($links as [$texto, $rota, $padrao])
                <a href="{{ route($rota) }}" class="{{ request()->routeIs($padrao) ? 'text-vermelho' : '' }}">{{ $texto }}</a>
            @endforeach

            @auth
                <div class="my-1 border-t border-branco/15"></div>
                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'text-vermelho' : '' }}">ConfiguraÃ§Ãµes da conta</a>

                @if ($user->podeAcessarPainel())
                    <a href="{{ route('admin.dashboard') }}">Acessar painel administrativo</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="btn-contorno w-full">Sair da conta</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-contorno text-center">Entrar</a>
                <a href="{{ route('register') }}" class="btn-vermelho text-center">Cadastrar</a>
            @endauth
        </div>
    </div>
</nav>
@endif

