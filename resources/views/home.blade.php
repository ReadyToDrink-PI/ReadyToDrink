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

            @foreach ($slides as $slide)
                @php
                    $larguraTexto = $slide['layout'] === 'abertura' ? 'sm:w-[60%]' : 'sm:w-[92%]';
                @endphp

                <article class="relative flex h-[clamp(420px,71.111vw,1024px)] min-w-full items-center overflow-hidden bg-[radial-gradient(circle_at_70%_40%,#4a0008,#000_70%)]">

                    <img src="{{ asset('img/carrossel/' . $slide['img']) }}" alt="{{ $slide['alt'] }}"
                         class="absolute inset-0 h-full w-full object-cover object-center">

                    {{-- camada escura para ler o texto --}}
                    <div class="absolute inset-0 bg-linear-to-r from-black/85 to-black/15"></div>

                    <div class="relative z-10 w-[88%] p-6 sm:p-10 {{ $larguraTexto }}">
                        <div class="relative">
                            @if ($slide['layout'] === 'abertura')
                                <div class="grid gap-2 sm:grid-cols-[20rem_auto] sm:items-end sm:gap-8">
                                    <h1 class="font-cinzel text-4xl font-semibold uppercase leading-none sm:col-span-2 sm:text-[6.25rem]">
                                        @foreach ($slide['titulo'] as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                    </h1>
                                    <h4 class="mt-4 max-w-[20rem] font-sans text-[11px] uppercase leading-[2.1] tracking-[0.12em] sm:mt-7 sm:text-[18px]">
                                        @foreach ($slide['texto'] as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                    </h4>

                                    <div class="relative">
                                        <h2 class="font-cinzel text-5xl font-semibold uppercase leading-none sm:text-[5.5rem]">{{ $slide['destaque'] }}</h2>

                                        @if ($slide['pergunta'])
                                            <span class="absolute -right-4 -top-10 font-cinzel-deco text-7xl leading-none sm:-translate-x-1 sm:text-[8rem]">?</span>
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
                                    <h1 class="font-cinzel text-3xl font-semibold uppercase leading-[1.1] sm:self-end sm:text-right">
                                        @foreach ($slide['titulo'] as $linha)
                                            <span class="block {{ $loop->first ? 'sm:text-[5.5rem]' : 'sm:text-[4.25rem]' }}">{{ $linha }}</span>
                                        @endforeach
                                    </h1>
                                    <h4 class="mt-6 max-w-[55rem] font-sans text-[10px] uppercase leading-[2.1] tracking-[0.06em] sm:mt-8 sm:self-start sm:text-[17px]">
                                        @foreach ($slide['texto'] as $linha)<span class="block">{{ $linha }}</span>@endforeach
                                    </h4>
                                </div>
                            @endif
                        </div>

                        <div class="mt-5 flex gap-3">
                            <a href="{{ route('ecommerce') }}"
                               class="flex min-w-28 items-center justify-center border border-vermelho bg-vermelho px-5 py-3 font-cinzel text-xs transition hover:bg-vermelho-escuro">Adquirir</a>
                            <a href="#sobre"
                               class="flex min-w-28 items-center justify-center border border-white px-5 py-3 font-cinzel text-xs transition hover:border-vermelho hover:bg-vermelho">Conhecer</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Setas --}}
        <button type="button" @click="anterior(); iniciar()" aria-label="Imagem anterior"
                class="absolute left-3 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/55 text-white transition hover:bg-vermelho">&#10094;</button>
        <button type="button" @click="proximo(); iniciar()" aria-label="Próxima imagem"
                class="absolute right-3 top-1/2 z-20 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/55 text-white transition hover:bg-vermelho">&#10095;</button>

        {{-- Bolinhas --}}
        <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 gap-2">
            @foreach ($slides as $i => $slide)
                <button type="button" @click="atual = {{ $i }}; iniciar()" aria-label="Ir para a imagem {{ $i + 1 }}"
                        :class="atual === {{ $i }} ? 'bg-vermelho' : 'bg-white/50'"
                        class="h-2.5 w-2.5 rounded-full transition"></button>
            @endforeach
        </div>
    </section>


    {{-- ================= OPÇÕES = categorias cadastradas no admin ================= --}}
    <div id="opcoes" class="mx-auto my-6 flex w-[94%] max-w-[1300px] scroll-mt-20 flex-wrap justify-center gap-2">
        @foreach ($categorias as $categoria)
            <a href="{{ route('ecommerce', ['categories' => [$categoria->id]]) }}"
               class="flex min-w-24 flex-1 items-center justify-center rounded border border-branco/40 bg-branco/10 px-2 py-3 font-cinzel text-[12px] transition hover:border-vermelho hover:bg-vermelho hover:text-white">{{ $categoria->nome }}</a>
        @endforeach

        <a href="{{ route('ecommerce') }}"
           class="flex min-w-24 flex-1 items-center justify-center rounded border border-branco/40 bg-branco/10 px-2 py-3 font-cinzel text-[11px] transition hover:border-vermelho hover:bg-vermelho hover:text-white">Ver tudo</a>
    </div>


    {{-- ================= NOVIDADES (banners) ================= --}}
    <div class="mx-auto mb-6 grid w-[94%] max-w-[1300px] grid-cols-2 gap-3">
        <img src="{{ asset('img/banner1.svg') }}" alt="Novidade em breve" class="h-24 w-full border border-branco/30 object-cover sm:h-36">
        <img src="{{ asset('img/image.svg') }}" alt="Ready to Drink em breve" class="h-24 w-full border border-branco/30 object-cover sm:h-36">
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


    {{-- ================= SOBRE (configurações em resources/css/home.css) ================= --}}
    <section id="sobre">
        <h2>Sobre</h2>
        <h3>Quem nós Somos?</h3>

        <p>Somos uma plataforma criada para modernizar a forma como bebidas são encontradas.</p>

        <div class="objetivo">
            <p>Nosso objetivo é aproximar consumidores, bares, vendedores e distribuidores por meio de uma experiência simples, digital e integrada.</p>
            <img src="{{ asset('img/sobre.svg') }}" alt="Imagem sobre a Ready to Drink">
        </div>

        <h3>Mais praticidade para quem compra.</h3>
        <h3>Mais controle para quem vende.</h3>

        <div class="faq">
            <a href="{{ route('faq') }}" class="faq-button">FAQ</a>
            <p>Ficou com alguma dúvida? Confira nossa página de FAQ e veja as perguntas mais frequentes.</p>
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

   {{-- ================= PATROCINADORES (letreiro infinito) ================= --}}
<section id="patrocinadores"
         aria-label="Patrocinadores"
         class="group relative w-full overflow-hidden bg-neutral-300 py-5">

    <style>
        @keyframes rtdMoverPatrocinadores {
            from {
                transform: translate3d(0, 0, 0);
            }
            to {
                transform: translate3d(-50%, 0, 0);
            }
        }

        #patrocinadores .rtd-trilho {
            display: flex;
            width: max-content;
            animation-name: rtdMoverPatrocinadores;
            animation-duration: 20s;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
            will-change: transform;
        }

        #patrocinadores:hover .rtd-trilho {
            animation-play-state: paused;
        }
    </style>

    <div class="rtd-trilho">
        @foreach ([false, true] as $copia)
            <div class="flex shrink-0 items-center gap-6 pr-6" @if ($copia) aria-hidden="true" @endif>
                @foreach (range(1, 10) as $numero)
                    <img src="{{ asset('img/placeholder.svg') }}"
                         alt="{{ $copia ? '' : 'Patrocinador ' . $numero }}"
                         class="h-20 w-20 shrink-0 rounded-full border border-neutral-500 bg-white object-contain p-1">
                @endforeach
            </div>
        @endforeach
    </div>
</section>

</x-app-layout>