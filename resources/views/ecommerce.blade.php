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
                 class="h-[clamp(360px,52vw,700px)] w-full object-cover object-center">

            {{-- Esconde o nome estampado na lateral esquerda sem cortar o banner --}}
            <div class="pointer-events-none absolute inset-y-0 left-0 w-1/3 bg-linear-to-r from-black via-black/80 to-transparent sm:w-1/4"
                 aria-hidden="true"></div>
        </div>
    </section>

    {{-- Faixas vermelhas decorativas ficam atrás de tudo --}}
    <div class="relative isolate overflow-hidden">
        <div class="pointer-events-none absolute left-1/2 top-24 -z-10 h-64 w-[220vw] -translate-x-1/2 rotate-[18deg] bg-[#430008] sm:w-[180vw]"></div>
        <div class="pointer-events-none absolute left-1/2 top-[750px] -z-10 h-64 w-[220vw] -translate-x-1/2 -rotate-[8deg] bg-[#350006] sm:w-[180vw]"></div>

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

                {{-- Cards --}}
                <section id="drinks" class="mt-14 grid grid-cols-2 gap-4 lg:grid-cols-3 lg:gap-x-6 lg:gap-y-8">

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
                    @endphp

                    <nav class="mx-auto my-12 flex items-center justify-center gap-2" aria-label="Paginação dos produtos">
                        @if ($produtos->onFirstPage())
                            <span class="{{ $pagina }} cursor-not-allowed opacity-35" aria-hidden="true">&lt;</span>
                        @else
                            <a href="{{ $produtos->previousPageUrl() }}" class="{{ $pagina }} hover:border-vermelho hover:bg-vermelho" aria-label="Página anterior">&lt;</a>
                        @endif

                        @foreach ($produtos->getUrlRange(1, $produtos->lastPage()) as $numero => $url)
                            <a href="{{ $url }}"
                               class="{{ $pagina }} {{ $produtos->currentPage() === $numero ? 'border-vermelho bg-vermelho' : 'hover:border-vermelho hover:bg-vermelho' }}"
                               @if ($produtos->currentPage() === $numero) aria-current="page" @endif>
                                {{ str_pad((string) $numero, 2, '0', STR_PAD_LEFT) }}
                            </a>
                        @endforeach

                        @if ($produtos->hasMorePages())
                            <a href="{{ $produtos->nextPageUrl() }}" class="{{ $pagina }} hover:border-vermelho hover:bg-vermelho" aria-label="Próxima página">&gt;</a>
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