{{-- Catálogo. "forcar-escuro": o filtro lateral só tem visual escuro --}}
<x-app-layout forcar-escuro>

    {{-- JS do filtro (slider de preço e busca de ingredientes) --}}
    @push('head')
        @vite(['resources/js/ecommerce.js'])
    @endpush

    {{-- Topo: banner principal, ocupando a largura toda com altura controlada --}}
    <section class="w-full bg-black">
        <div class="seloVerify relative w-full overflow-hidden">
            <img src="{{ asset('img/ecommerce-hero.png') }}" alt="Ready To Drink"
                 class="h-[clamp(440px,52vw,700px)] w-full object-cover object-center">

            {{-- Escurece de leve a lateral e a base para apoiar a tipografia sem esconder o banner --}}
            <div class="pointer-events-none absolute inset-y-0 left-0 w-3/4 bg-linear-to-r from-black/80 via-black/35 to-transparent sm:w-1/2"
                 aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-linear-to-t from-black/75 via-black/15 to-transparent"
                 aria-hidden="true"></div>

            {{-- Composição tipográfica do HERO --}}
            <div class="absolute inset-0 z-10 flex items-end px-[4%] pb-8 sm:items-center sm:pb-0">
                <div class="mx-auto w-full max-w-[1500px]">
                    <div class="max-w-[46rem]">
                        <p class="mb-4 flex items-center gap-3 font-cinzel text-[9px] uppercase tracking-[0.34em] text-white/75 sm:mb-5 sm:text-[11px]">
                            <span class="h-px w-8 bg-vermelho sm:w-12" aria-hidden="true"></span>
                            Com ou sem álcool
                        </p>

                        <h1 class="font-cinzel font-semibold uppercase text-white drop-shadow-[0_2px_18px_rgba(0,0,0,0.55)]">
                            <span class="block text-[clamp(1.7rem,4.2vw,4.4rem)] leading-[0.95] tracking-[0.01em]">
                                O extraordinário
                            </span>
                            <span class="mt-1 block text-[clamp(0.85rem,1.6vw,1.35rem)] font-normal leading-none tracking-[0.28em] text-white/80 sm:mt-2">
                                está em cada
                            </span>
                            <span class="mt-1 block font-abril text-[clamp(3.4rem,10vw,8.5rem)] font-normal normal-case leading-[0.8] text-vermelho sm:mt-2">
                                gota.
                            </span>
                        </h1>

                        <p class="mt-5 max-w-[30rem] border-l border-white/25 pl-4 text-[13px] leading-relaxed text-white/70 sm:mt-7 sm:text-[15px]">
                            Do clássico ao inesperado, descubra bebidas que transformam momentos comuns em experiências especiais. Com ou sem álcool, existe sempre algo novo para brindar.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Faixas vermelhas decorativas ficam atrás de tudo --}}
    <div class="relative isolate overflow-hidden">
        <div class="pointer-events-none absolute left-1/2 top-24 -z-10 h-64 w-[220vw] -translate-x-1/2 rotate-[18deg] bg-[#430008] sm:w-[180vw]"></div>
        <div class="pointer-events-none absolute left-1/2 top-[750px] -z-10 h-64 w-[220vw] -translate-x-1/2 -rotate-[8deg] bg-[#350006] sm:w-[180vw]"></div>
        <div class="pointer-events-none absolute left-1/2 top-[calc(1010px_+_15vw)] -z-10 h-64 w-[220vw] -translate-x-1/2 rotate-[18deg] bg-[#430008] sm:top-[calc(1010px_+_13vw)] sm:w-[180vw]"></div>

        <div class="mx-auto flex max-w-[1500px] flex-col gap-8 px-[4%] py-8 md:grid md:grid-cols-[minmax(0,1fr)_260px] lg:grid-cols-[minmax(0,1fr)_320px]">

            {{-- ============ COLUNA DOS PRODUTOS ============ --}}
            <main class="min-w-0">

                {{-- Pesquisa: pertence ao mesmo formulário do filtro (form="filtros-form") --}}
                <div class="grid grid-cols-[minmax(0,1fr)_100px] items-center gap-2 sm:grid-cols-[minmax(0,1fr)_130px] sm:gap-3">
                    <input type="search" form="filtros-form" name="busca" value="{{ $busca }}" placeholder="Pesquisar bebidas..."
                           class="h-11 w-full rounded-lg border border-neutral-500 bg-white px-4 text-sm text-black outline-none focus:border-vermelho">

                    <button type="submit" form="filtros-form"
                            class="h-11 rounded-lg bg-vermelho font-cinzel text-xs text-white transition hover:bg-vermelho-escuro">Pesquisar</button>
                </div>

                {{-- Legenda dos selos que aparecem nos cards --}}
                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 sm:gap-x-10">
                    <img src="{{ asset('img/selos/selos-drinks/bebidasoficiais.svg') }}" alt="Selo: Bebidas Oficiais"
                         draggable="false" class="h-7 w-auto max-w-full object-contain sm:h-8">
                    <img src="{{ asset('img/selos/selos-drinks/distribuidoras.svg') }}" alt="Selo: Distribuidora"
                         draggable="false" class="h-7 w-auto max-w-full object-contain sm:h-8">
                    <img src="{{ asset('img/selos/selos-drinks/naoalcoolicas.svg') }}" alt="Selo: Não Alcoólicas"
                         draggable="false" class="h-7 w-auto max-w-full object-contain sm:h-8">
                </div>

                {{-- Cards: o scroll extra mantém pesquisa, botão e topo do filtro visíveis abaixo da navbar fixa --}}
                <section id="drinks" class="mt-14 grid scroll-mt-[320px] grid-cols-2 gap-4 sm:scroll-mt-[250px] lg:grid-cols-3 lg:gap-x-6 lg:gap-y-8">

                    @forelse ($produtos as $produto)
                        <x-card-produto :produto="$produto" />
                    @empty
                        <div class="col-span-full px-5 py-16 text-center text-neutral-300">
                            @if ($catalogoVazio)
                                <p class="mb-3 font-cinzel text-lg">Ainda não há produtos cadastrados para aparecer nas pesquisas.</p>
                                <p class="mb-3 font-cinzel text-lg">Assim que novas bebidas forem cadastradas, elas aparecerão aqui.</p>
                            @else
                                <p class="mb-3 font-cinzel text-lg">Nenhuma bebida encontrada.</p>

                                @if ($temFiltros)
                                    <a href="{{ route('ecommerce') }}" class="font-cinzel text-xs uppercase text-vermelho hover:underline">Limpar filtros</a>
                                @endif
                            @endif
                        </div>
                    @endforelse

                </section>

                {{-- Paginação --}}
                @if ($produtos->hasPages())
                    @php
                        $pagina = 'flex h-8 w-8 items-center justify-center border border-neutral-500 bg-black font-cinzel text-[11px] text-white transition';
                        $urlComAncora = fn (string $url): string => $url.'#drinks';
                    @endphp

                    <nav class="mx-auto my-12 flex items-center justify-center gap-2" aria-label="Paginação dos produtos">
                        @if ($produtos->onFirstPage())
                            <span class="{{ $pagina }} cursor-not-allowed opacity-35" aria-hidden="true">&lt;</span>
                        @else
                            <a href="{{ $urlComAncora($produtos->previousPageUrl()) }}" class="{{ $pagina }} hover:border-vermelho hover:bg-vermelho" aria-label="Página anterior">&lt;</a>
                        @endif

                        @foreach ($produtos->getUrlRange(1, $produtos->lastPage()) as $numero => $url)
                            <a href="{{ $urlComAncora($url) }}"
                               class="{{ $pagina }} {{ $produtos->currentPage() === $numero ? 'border-vermelho bg-vermelho' : 'hover:border-vermelho hover:bg-vermelho' }}"
                               @if ($produtos->currentPage() === $numero) aria-current="page" @endif>
                                {{ str_pad((string) $numero, 2, '0', STR_PAD_LEFT) }}
                            </a>
                        @endforeach

                        @if ($produtos->hasMorePages())
                            <a href="{{ $urlComAncora($produtos->nextPageUrl()) }}" class="{{ $pagina }} hover:border-vermelho hover:bg-vermelho" aria-label="Próxima página">&gt;</a>
                        @else
                            <span class="{{ $pagina }} cursor-not-allowed opacity-35" aria-hidden="true">&gt;</span>
                        @endif
                    </nav>
                @endif

            </main>

            {{-- ============ COLUNA DOS FILTROS (no celular aparece primeiro) ============ --}}
            <aside class="relative z-10 order-first min-w-0 md:order-none">
                <form id="filtros-form" method="GET" action="{{ route('ecommerce') }}">
                    @include('layouts.filter')
                </form>
            </aside>

        </div>
    </div>

</x-app-layout>