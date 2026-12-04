<x-app-layout>

    {{-- CSS específico da home (inclui #sobre, #respiro e .distribuidoras) --}}
    @push('head')
        @vite(['resources/css/home.css', 'resources/css/respiro.css', 'resources/css/carrossel.css'])
    @endpush

    @php
        // Slides do carrossel (as imagens ficam em public/img/carrossel/)
        $slides = [
            [
                'img' => 'carrossel_1.png', 'alt' => 'Bebidas Ready to Drink',
                'layout' => 'abertura',
                'titulo' => ['Ready to'],
                'texto' => ['Bebidas à altura dos', 'seus melhores', 'momentos.'],
                'destaque' => 'Drink', 'pergunta' => true,
            ],
            [
                'img' => 'carrossel_2.png', 'alt' => 'Variedade de bebidas',
                'layout' => 'experiencia',
                'titulo' => ['Cada momento', 'merece um brinde.'],
                'paragrafos' => [
                    [
                        'Encontre suas bebidas', 'favoritas e descubra novos', 'sabores, dos clássicos',
                        'indispensáveis às opções mais', 'exclusivas.',
                    ],
                    [
                        'Cervejas, vinhos, destilados,', 'energéticos e muito mais.',
                        'Escolha seus favoritos, descubra', 'novas opções e transforme',
                        'ingredientes em drinks do seu', 'jeito, com alternativas sem', 'álcool.',
                    ],
                ],
                'destaque' => null, 'pergunta' => false,
            ],
            [
                'img' => 'carrossel_3.png', 'alt' => 'Ready to Drink para todos os momentos',
                'layout' => 'negocios',
                'titulo' => ['Seu negócio também', 'pode fazer parte', 'disso.'],
                'texto' => [
                    'Se você tem uma adega, bar ou distribuidora, coloque',
                    'seus produtos no Ready to Drink e conecte seu estoque.',
                    'A WEM está procurando por eles.',
                ],
                'destaque' => null, 'pergunta' => false,
            ],
        ];
    @endphp

    {{-- ================= HERO / CARROSSEL (troca sozinho a cada 6 s) ================= --}}
    <section id="hero" class="relative overflow-hidden text-white"
             x-data="{
                 atual: 0,
                 total: {{ count($slides) }},
                 timer: null,
                 proximo()  { this.atual = (this.atual + 1) % this.total },
                 anterior() { this.atual = (this.atual - 1 + this.total) % this.total },
                 iniciar()  { this.parar(); this.timer = setInterval(() => this.proximo(), 6000) },
                 parar()    { clearInterval(this.timer) }
             }"
             x-init="iniciar()" @mouseenter="parar()" @mouseleave="iniciar()">

        <div class="flex transition-transform duration-700 ease-in-out"
             :style="'transform: translateX(-' + (atual * 100) + '%)'">

            @foreach ($slides as $i => $slide)
                @php
                    $larguraTexto = $slide['layout'] === 'abertura' ? 'sm:w-[60%]' : 'sm:w-[92%]';
                    $enquadramento = $i === 0 ? 'object-[center_35%]' : 'object-center';
                @endphp

                <article class="relative flex h-[clamp(360px,52vw,700px)] min-w-full items-center overflow-hidden bg-[radial-gradient(circle_at_70%_40%,#4a0008,#000_70%)]">

                    <img src="{{ asset('img/carrossel/' . $slide['img']) }}" alt="{{ $slide['alt'] }}"
                         class="absolute inset-0 h-full w-full object-cover {{ $enquadramento }}">

                    {{-- camadas de cor, vinheta e profundidade --}}
                    <div class="absolute inset-0 bg-linear-to-r from-black/90 via-black/55 to-black/10"></div>
                    <div class="absolute inset-0 bg-linear-to-t from-black/55 via-transparent to-transparent"></div>
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_35%,rgba(0,0,0,0.45))]"></div>
                    <div class="absolute inset-y-0 right-0 w-1/2 bg-[radial-gradient(circle_at_70%_50%,rgba(180,16,25,0.28),transparent_65%)]"></div>

                    <div class="relative z-10 w-[88%] p-5 sm:p-8 {{ $larguraTexto }} transition-all duration-700 ease-out"
                         :class="atual === {{ $i }} ? 'translate-y-0 opacity-100' : 'translate-y-3 opacity-0'">
                        <div class="mb-4 hidden h-px w-12 bg-vermelho sm:block"></div>
                        <div class="relative">
                            @if ($slide['layout'] === 'abertura')
                                <div class="grid gap-2 sm:grid-cols-[17rem_auto] sm:items-end sm:gap-6">
                                    <h1 class="font-cinzel text-3xl font-semibold uppercase leading-none sm:col-span-2 sm:text-[4.75rem]">
                                        @foreach ($slide['titulo'] as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                    </h1>
                                    <h4 class="mt-3 max-w-[17rem] font-sans text-[11px] uppercase leading-[1.9] tracking-[0.12em] sm:mt-5 sm:text-[15px]">
                                        @foreach ($slide['texto'] as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                    </h4>

                                    <div class="relative w-fit">
                                        <h2 class="font-cinzel text-4xl font-semibold uppercase leading-none sm:text-[4.25rem]">{{ $slide['destaque'] }}</h2>

                                        @if ($slide['pergunta'])
                                            <span class="absolute -right-10 -top-2 font-cinzel-deco text-5xl leading-none sm:text-[4.5rem]">?</span>
                                        @endif
                                    </div>
                                </div>
                            @elseif ($slide['layout'] === 'experiencia')
                                <div class="hero-caixas">
                                    <div class="hero-caixa hero-caixa--titulo">
                                        <h1>
                                            @foreach ($slide['titulo'] as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                        </h1>
                                    </div>

                                    @foreach ($slide['paragrafos'] as $paragrafo)
                                        <div class="hero-caixa hero-caixa--texto">
                                            <h4>
                                                @foreach ($paragrafo as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                            </h4>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="flex flex-col">
                                    <h1 class="font-cinzel text-2xl font-semibold uppercase leading-[1.1] sm:self-end sm:text-right">
                                        @foreach ($slide['titulo'] as $linha)
                                            <span class="block {{ $loop->first ? 'sm:text-[4rem]' : 'sm:text-[3rem]' }}">{{ $linha }}</span>
                                        @endforeach
                                    </h1>
                                    <h4 class="mt-4 max-w-[55rem] font-sans text-[10px] uppercase leading-[1.9] tracking-[0.06em] sm:mt-6 sm:self-start sm:text-[15px]">
                                        @foreach ($slide['texto'] as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                    </h4>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 flex gap-3">
                            <a href="{{ route('ecommerce') }}"
                               class="flex min-w-24 items-center justify-center border border-vermelho bg-vermelho px-4 py-2.5 font-cinzel text-xs transition hover:bg-vermelho-escuro">Adquirir</a>
                            <a href="#sobre"
                               class="flex min-w-24 items-center justify-center border border-white px-4 py-2.5 font-cinzel text-xs transition hover:border-vermelho hover:bg-vermelho">Conhecer</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Setas --}}
        <button type="button" @click="anterior(); iniciar()" aria-label="Imagem anterior"
                class="absolute left-3 top-1/2 z-20 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/45 text-white backdrop-blur-sm transition hover:scale-105 hover:border-vermelho hover:bg-vermelho">&#10094;</button>
        <button type="button" @click="proximo(); iniciar()" aria-label="Próxima imagem"
                class="absolute right-3 top-1/2 z-20 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/45 text-white backdrop-blur-sm transition hover:scale-105 hover:border-vermelho hover:bg-vermelho">&#10095;</button>

        {{-- Bolinhas --}}
        <div class="absolute bottom-3 left-1/2 z-20 flex -translate-x-1/2 gap-2">
            @foreach ($slides as $i => $slide)
                <button type="button" @click="atual = {{ $i }}; iniciar()" aria-label="Ir para a imagem {{ $i + 1 }}"
                        :class="atual === {{ $i }} ? 'w-6 bg-vermelho' : 'w-2 bg-white/50'"
                        class="h-2 rounded-full transition-all duration-300"></button>
            @endforeach
        </div>

        {{-- Contador --}}
        <span class="absolute bottom-3 right-4 z-20 hidden font-cinzel text-[11px] tracking-[0.2em] text-white/70 sm:block">
            <span x-text="String(atual + 1).padStart(2, '0')">01</span> / {{ str_pad((string) count($slides), 2, '0', STR_PAD_LEFT) }}
        </span>

        {{-- Barra de progresso: acompanha os 6s de cada slide --}}
        <div class="absolute inset-x-0 bottom-0 z-30 flex gap-px">
            @foreach ($slides as $i => $slide)
                <div class="h-0.5 flex-1 overflow-hidden bg-white/15">
                    <div class="h-full origin-left bg-vermelho"
                         :class="atual === {{ $i }} ? 'rtd-progress' : ''"
                         :style="atual > {{ $i }} ? 'width:100%' : (atual < {{ $i }} ? 'width:0%' : '')"></div>
                </div>
            @endforeach
        </div>
    </section>


    {{-- ================= OPÇÕES = categorias cadastradas no admin ================= --}}
    <div id="opcoes" class="mx-auto my-6 flex w-[94%] max-w-[1300px] scroll-mt-20 flex-wrap justify-center gap-2">
        @foreach ($categorias as $categoria)
            @php $destaqueDegrade = \Illuminate\Support\Str::slug($categoria->nome) === 'bebidas-destiladas'; @endphp

            <a href="{{ route('ecommerce', ['categories' => [$categoria->id]]) }}"
               class="flex min-w-24 flex-1 items-center justify-center rounded border border-branco/40 bg-branco/10 px-2 py-3 font-cinzel text-[12px] transition hover:border-vermelho hover:bg-vermelho hover:text-white {{ $destaqueDegrade ? 'btn-degrade' : '' }}">{{ $categoria->nome }}</a>
        @endforeach

        <a href="{{ route('ecommerce') }}"
           class="btn-degrade flex min-w-24 flex-1 items-center justify-center rounded border border-branco/40 bg-branco/10 px-2 py-3 font-cinzel text-[11px] transition hover:border-vermelho hover:bg-vermelho hover:text-white">Ver tudo</a>
    </div>


    {{-- ================= NOVIDADES (banners) ================= --}}
    <div class="mx-auto mb-5 grid w-[94%] max-w-[1300px] grid-cols-1 gap-3 sm:grid-cols-2">
        <img src="{{ asset('img/banner1.svg') }}" alt="Novidade em breve" draggable="false"
             class="banner-novidade block aspect-[624/182] w-full border border-branco/30 object-contain">
        <img src="{{ asset('img/banner2.svg') }}" alt="Ready to Drink em breve" draggable="false"
             class="banner-novidade block aspect-[624/182] w-full border border-branco/30 object-contain">
    </div>


    {{-- ================= PRODUTOS DO ADMIN: uma seção por categoria ================= --}}
    @forelse ($secoes as $secao)
        <x-secao-produtos :id="'categoria-' . $secao['categoria']->id"
                          :titulo="$secao['categoria']->nome"
                          :categoria="$secao['categoria']->id"
                          :produtos="$secao['produtos']" />

        {{-- Depois da primeira seção entram o "respiro" e as distribuidoras --}}
        @if ($loop->first)
            <x-respiro-distribuidoras />
        @endif
    @empty
        <p class="mx-auto my-16 w-[90%] max-w-5xl text-center font-cinzel text-branco/60">
            Nenhuma bebida publicada ainda. Volte em breve!
        </p>

        <x-respiro-distribuidoras />
    @endforelse

    <div class="mb-8 text-center">
        <a href="{{ route('ecommerce') }}" class="btn-vermelho inline-block">Ver todas as bebidas</a>
    </div>


   {{-- ================= SOBRE ================= --}}
<section
    id="sobre"
    class="relative isolate mx-auto my-8 w-[94%] max-w-[1300px] overflow-hidden scroll-mt-20 bg-[var(--cor-fundo,#000)] px-6 py-16 text-[var(--cor-texto,#fff)] font-cinzel md:px-12"
>
    <div class="mx-auto max-w-[960px]">

        <h2 class="text-center text-[clamp(44px,6vw,72px)] font-bold uppercase leading-none tracking-wide">
            Sobre
        </h2>

        <p class="mt-1 mb-14 text-center text-[15px] uppercase tracking-widest opacity-90 md:text-lg">
            Quem nós Somos?
        </p>

        <p class="mb-12 max-w-[780px] text-left text-lg font-bold uppercase leading-[1.6] md:text-[22px]">
            Somos uma plataforma criada para modernizar a forma como bebidas são encontradas.
        </p>

        <div class="objetivo mb-16 flex flex-col items-center justify-between gap-10 md:flex-row">
            <p class="max-w-[460px] text-base text-base font-normal uppercase leading-[1.7] tracking-wide md:text-[19px]">
                Nosso objetivo é aproximar consumidores, bares, vendedores e distribuidores por meio de uma experiência simples, digital e integrada.
            </p>

            <img
                src="{{ asset('img/sobre.svg') }}"
                alt="Imagem sobre a Ready to Drink"
                class="h-auto w-full max-w-[380px] shrink-0"
            >
        </div>

        <p class="mb-8 max-w-[700px] text-left text-2xl font-bold uppercase leading-[1.3] md:text-[34px]">
            Mais praticidade para quem compra.
        </p>

        <p class="mb-16 ml-auto max-w-[650px] text-right text-2xl font-bold uppercase leading-[1.3] md:text-[34px]">
            Mais controle para quem vende.
        </p>

        <div class="faq flex flex-col items-start justify-between gap-6 pt-4 md:flex-row md:items-center">
            <a
                href="{{ route('faq') }}"
                class="faq-button inline-flex min-w-[240px] items-center justify-center border border-white/60 bg-white/25 px-10 py-3.5 text-xl font-bold uppercase tracking-wider text-white transition hover:bg-white/35 md:min-w-[270px] md:text-2xl"
            >
                FAQ
            </a>

            <p class="max-w-[460px] text-left text-xs uppercase leading-[1.6] tracking-wider opacity-90 md:text-[13px]">
                Ficou com alguma dúvida? Confira nossa página de FAQ e veja as perguntas mais frequentes.
            </p>
        </div>

    </div>
</section>


   {{-- ================= CONTATOS ================= --}}
    @php
        // campos do formulário (mesmas classes nos três)
        $campoContato = 'w-full rounded-md border border-branco/30 bg-preto px-4 py-3 text-sm text-branco placeholder:text-branco/50 focus:border-vermelho focus:ring-1 focus:ring-vermelho';
    @endphp

    <section id="contatos" class="mx-auto w-[94%] max-w-[1300px] scroll-mt-20 pb-14 pt-12">
        <h2 class="mb-8 text-center font-cinzel text-3xl">Contatos</h2>

        <div class="grid overflow-hidden rounded-lg border border-branco/30 bg-branco/5 md:grid-cols-[280px_1fr]">

          {{-- Informações de contato --}}
            <div class="flex flex-col justify-center gap-6 border-b border-branco/20 p-6 md:border-b-0 md:border-r">
                @foreach ([
                    ['img/whatsapp.png', 'WhatsApp', '(11) 08312-0932'],
                    ['img/email.png', 'E-mail', 'contato@readytodrink.com'],
                    ['img/instagram.png', 'Instagram', '@readytodrink'],
                ] as [$icone, $rotulo, $valor])
                    <div class="group flex items-center gap-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-branco/40 p-2.5 transition group-hover:border-vermelho group-hover:bg-vermelho">
                            <img src="{{ asset($icone) }}"
                                 alt="{{ $rotulo }}"
                                 onerror="this.style.display='none'"
                                 class="icone-contato h-full w-full object-contain transition">
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[11px] uppercase tracking-wider text-branco/60">{{ $rotulo }}</span>
                            <span class="block break-words text-sm">{{ $valor }}</span>
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Formulário --}}
            <form method="POST" action="{{ route('contato.enviar') }}" class="flex flex-col gap-4 p-6 sm:p-8">
                @csrf

                <div>
                    <h3 class="font-cinzel text-lg">Nos envie uma mensagem</h3>
                    <p class="text-xs text-branco/60">Respondemos em até 1 dia útil.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Seu nome" aria-label="Seu nome"
                               class="{{ $campoContato }}" required>
                        @error('nome', 'contato') <p class="erro">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Seu e-mail" aria-label="Seu e-mail"
                               class="{{ $campoContato }}" required>
                        @error('email', 'contato') <p class="erro">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <textarea name="mensagem" rows="5" placeholder="Escreva sua mensagem" aria-label="Sua mensagem"
                              class="{{ $campoContato }} resize-y" required>{{ old('mensagem') }}</textarea>
                    @error('mensagem', 'contato') <p class="erro">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-vermelho self-end">Enviar mensagem</button>
            </form>
        </div>


    </section>
{{-- ================= PATROCINADORES ================= --}}

@php
    $patrocinadores = [
        'parceiro 1 1.jpg',
        'parceiro 2 1.jpg',
        'parceiro 3 1.jpg',
        'parceiro 4 1.jpg',
        'parceiro 5 1.jpg',
        'parceiro 6 1.jpg',
        'parceiro 7 1.jpg',
    ];
@endphp

<section
    id="patrocinadores"
    aria-label="Patrocinadores"
    class="relative w-full overflow-hidden bg-neutral-300 py-5"
>
    <div class="rtd-trilho">

        {{-- PRIMEIRO GRUPO --}}
        <div class="rtd-grupo">

            {{-- Repete os patrocinadores para preencher a tela --}}
            @foreach (range(1, 4) as $repeticao)

                @foreach ($patrocinadores as $indice => $arquivo)

                    <img
                        src="{{ asset('img/home/Patrocinadores/' . rawurlencode($arquivo)) }}"
                        alt="{{ $repeticao === 1 ? 'Patrocinador ' . ($indice + 1) : '' }}"
                        class="rounded-full border border-neutral-500 bg-white p-1"
                    >

                @endforeach

            @endforeach

        </div>

        {{-- SEGUNDO GRUPO: CÓPIA EXATAMENTE IGUAL --}}
        <div class="rtd-grupo" aria-hidden="true">

            @foreach (range(1, 4) as $repeticao)

                @foreach ($patrocinadores as $arquivo)

                    <img
                        src="{{ asset('img/home/Patrocinadores/' . rawurlencode($arquivo)) }}"
                        alt=""
                        class="rounded-full border border-neutral-500 bg-white p-1"
                    >

                @endforeach

            @endforeach

        </div>

    </div>
</section>


</x-app-layout>