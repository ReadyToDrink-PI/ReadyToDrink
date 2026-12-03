@php
    $formatarPreco = static fn (float $valor): string => 'R$ ' . number_format($valor, 2, ',', '.');

    // ---- Classes que se repetem (o Tailwind lê estes textos normalmente) ----
    $titulo3 = 'mb-3 font-cinzel text-[13px] font-normal uppercase';
    $titulo2 = 'mb-4 font-cinzel text-[23px] font-bold capitalize';
    $divisor = 'mb-4 border-t border-[#777]';

    // quadradinho preto que mostra ✓ quando marcado (zera o estilo do plugin de formulários)
    $caixa = "grid size-4 shrink-0 cursor-pointer appearance-none place-content-center rounded-none border-0 bg-black bg-none checked:bg-black checked:bg-none focus:ring-0 focus:ring-offset-0 checked:before:text-[13px] checked:before:font-bold checked:before:text-white checked:before:content-['✓']";

    // campo de pesquisa cinza arredondado
    $pesquisa = 'h-9 w-full rounded-xl border-0 bg-[#D9D9D9] px-3 text-xs text-black outline-none focus:ring-0 placeholder:font-cinzel placeholder:uppercase placeholder:text-[#333]';

    // ingrediente escolhido na busca (o ecommerce.js usa as mesmas classes)
    $chip = 'inline-flex items-center gap-2 rounded-xl bg-[#F2F2F2] px-2.5 py-1.5 text-[11px] font-bold capitalize text-black';

    // bolinhas do slider de preço (duas barras sobrepostas: mínimo e máximo)
    $faixa = 'pointer-events-none absolute w-full appearance-none bg-transparent focus:outline-none '
        . '[&::-webkit-slider-runnable-track]:h-2 [&::-webkit-slider-runnable-track]:rounded-full [&::-webkit-slider-runnable-track]:bg-transparent '
        . '[&::-moz-range-track]:h-2 [&::-moz-range-track]:rounded-full [&::-moz-range-track]:bg-transparent '
        . '[&::-webkit-slider-thumb]:pointer-events-auto [&::-webkit-slider-thumb]:-mt-[3.5px] [&::-webkit-slider-thumb]:size-[15px] [&::-webkit-slider-thumb]:cursor-pointer [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-[#85000D] '
        . '[&::-moz-range-thumb]:pointer-events-auto [&::-moz-range-thumb]:size-[15px] [&::-moz-range-thumb]:cursor-pointer [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-0 [&::-moz-range-thumb]:bg-[#85000D]';
@endphp

<div class="w-full max-w-[350px] bg-black p-5 font-sans text-white">

    <header>
        <h1 class="mb-0.5 font-cinzel text-[22px] font-bold uppercase">Aplicar Filtros</h1>
        <p class="font-cinzel text-xs uppercase text-[#ccc]">Filtrar drinks e produtos.</p>
    </header>

    <!-- CATEGORIAS -->
    <section id="categories" class="mt-[18px]">

        <hr class="{{ $divisor }}">
        <h3 class="{{ $titulo3 }}">Categorias dos drinks</h3>

        <div class="flex flex-col gap-2.5">

            @forelse ($categorias as $categoria)
                <label class="filtro-opcao flex min-h-9 w-full cursor-pointer items-center justify-between rounded-xl bg-[#858585] px-4 py-2 text-xs text-black has-[:checked]:bg-[#D9D9D9]">
                    <input type="checkbox"
                           name="categories[]"
                           value="{{ $categoria->id }}"
                           class="{{ $caixa }} order-last"
                           @checked(in_array($categoria->id, $categoriasSelecionadas))>
                    <span>{{ $categoria->nome }}</span>
                </label>
            @empty
                <p class="text-xs text-[#ccc]">Nenhuma categoria cadastrada.</p>
            @endforelse

        </div>
    </section>


    <!-- PREÇOS -->
    <section id="prices" class="mt-[18px]">

        <h3 class="{{ $titulo3 }}">Preços</h3>

        <div class="border border-[#D9D9D9] px-3 py-4">

            <div class="mb-3">
                {{-- data-price-track: o ecommerce.js atualiza --faixa-inicio e --faixa-fim aqui --}}
                <div class="relative flex h-6 items-center"
                     data-price-track
                     style="--faixa-inicio: {{ $percentualMin }}%; --faixa-fim: {{ 100 - $percentualMax }}%;">

                    <div class="absolute inset-x-0 h-2 rounded-full bg-[#D9D9D9]"></div>
                    <div class="pointer-events-none absolute left-[var(--faixa-inicio,0%)] right-[var(--faixa-fim,0%)] h-2 rounded-full bg-vermelho"></div>

                    <input type="range"
                           data-price-range="min"
                           min="{{ $precoMinBanco }}"
                           max="{{ $precoMaxBanco }}"
                           step="0.01"
                           value="{{ $precoMinSelecionado }}"
                           class="{{ $faixa }}"
                           aria-label="Preço mínimo">

                    <input type="range"
                           data-price-range="max"
                           min="{{ $precoMinBanco }}"
                           max="{{ $precoMaxBanco }}"
                           step="0.01"
                           value="{{ $precoMaxSelecionado }}"
                           class="{{ $faixa }}"
                           aria-label="Preço máximo">
                </div>

                <div class="mt-1 flex justify-between text-xs font-bold text-white">
                    <span data-price-label="min">{{ $formatarPreco($precoMinSelecionado) }}</span>
                    <span data-price-label="max">{{ $formatarPreco($precoMaxSelecionado) }}</span>
                </div>

                <div class="mt-0.5 flex justify-between font-cinzel text-[11px] text-[#ccc]">
                    <span>MIN. VALOR</span>
                    <span>VALOR MAX.</span>
                </div>
            </div>

            <div class="flex gap-2">
                @foreach ([
                    ['min', 'price_min', $precoMinSelecionado, 'Mínimo'],
                    ['max', 'price_max', $precoMaxSelecionado, 'Máximo'],
                ] as [$lado, $nome, $valor, $dica])
                    <label class="flex w-1/2 items-center gap-1 bg-[#D9D9D9] p-1.5 text-black">
                        <span>R$</span>
                        <input type="number"
                               name="{{ $nome }}"
                               data-price-number="{{ $lado }}"
                               min="{{ $precoMinBanco }}"
                               max="{{ $precoMaxBanco }}"
                               step="0.01"
                               value="{{ number_format($valor, 2, '.', '') }}"
                               placeholder="{{ $dica }}"
                               class="w-full min-w-0 border-0 bg-transparent p-0 text-black outline-none focus:ring-0 placeholder:text-[11px] placeholder:text-[#555]">
                    </label>
                @endforeach
            </div>

        </div>
    </section>


    <!-- ESTABELECIMENTO E ORIGEM -->
    <section id="local" class="mt-[18px]">

        <h3 class="{{ $titulo3 }}">Estabelecimento</h3>

        <div class="mb-[18px] w-full">
            <input type="search"
                   name="establishment"
                   value="{{ $estabelecimento }}"
                   placeholder="Pesquisar estabelecimento"
                   class="{{ $pesquisa }}">
        </div>

        <h3 class="{{ $titulo3 }}">Origem</h3>

        <div class="mb-4 flex gap-2">

            @foreach ([
                ['nacional', 'Nacional', '🇧🇷'],
                ['internacional', 'Internacional', '🌎'],
            ] as [$valor, $rotulo, $emoji])
                <label class="filtro-opcao flex min-h-9 flex-1 cursor-pointer items-center justify-center gap-1 border border-[#D9D9D9] px-2 font-cinzel text-[10px] uppercase has-[:checked]:border-vermelho has-[:checked]:bg-vermelho has-[:checked]:text-white">
                    <input type="radio"
                           name="origin"
                           value="{{ $valor }}"
                           class="mr-1.5 size-[15px] cursor-pointer appearance-none rounded-none border border-white bg-black bg-none checked:bg-black checked:bg-none focus:ring-0 focus:ring-offset-0 checked:before:block checked:before:text-center checked:before:text-xs checked:before:text-white checked:before:content-['✓']"
                           @checked($origemSelecionada === $valor)>
                    <span>{{ $rotulo }}</span>
                    <span class="text-sm leading-none" aria-hidden="true">{{ $emoji }}</span>
                </label>
            @endforeach

        </div>

        <hr class="{{ $divisor }}">
    </section>


    <!-- INGREDIENTES -->
    <section id="ingredients" class="mt-[18px]">

        <h2 class="{{ $titulo2 }}">Ingredientes</h2>

        <div class="relative"
             data-ingredient-picker
             data-ingredients='@json($sugestoesIngredientes)'>

            <div class="mb-[18px] w-full">
                <input type="search"
                       data-ingredient-search
                       placeholder="Pesquisar ingredientes"
                       autocomplete="off"
                       aria-label="Pesquisar ingredientes"
                       aria-controls="ingredient-suggestions"
                       aria-expanded="false"
                       class="{{ $pesquisa }}">
            </div>

            <ul class="absolute left-0 right-0 top-9 z-20 m-0 max-h-48 list-none overflow-y-auto rounded-xl border border-[#D9D9D9] bg-black p-1 shadow-[0_12px_28px_rgba(0,0,0,0.55)]"
                id="ingredient-suggestions"
                data-ingredient-suggestions
                hidden></ul>

            <div class="flex flex-wrap gap-2" data-ingredient-fixed>

                @foreach ($ingredientesFixos as $valor => $rotulo)
                    <label class="filtro-opcao flex cursor-pointer items-center gap-1.5 rounded-xl bg-[#858585] px-3 py-2 text-[11px] font-bold text-black has-[:checked]:bg-[#F2F2F2]">
                        <input type="checkbox"
                               name="ingredients[]"
                               value="{{ $valor }}"
                               class="{{ $caixa }}"
                               @checked(in_array($valor, $ingredientesSelecionados, true))>
                        <span>{{ $rotulo }}</span>
                    </label>
                @endforeach

            </div>

            <div class="mt-2.5 flex flex-wrap gap-1.5" data-ingredient-selected>

                @foreach ($ingredientesDinamicos as $ingrediente)
                    <span class="{{ $chip }}" data-ingredient-chip>
                        <input type="hidden"
                               name="ingredients[]"
                               value="{{ $ingrediente }}"
                               data-ingredient-value>
                        <span>{{ $ingrediente }}</span>
                        <button type="button"
                                data-ingredient-remove
                                class="cursor-pointer border-0 bg-transparent p-0 text-[17px] leading-none text-[#85000D]"
                                aria-label="Remover {{ $ingrediente }}">&times;</button>
                    </span>
                @endforeach

            </div>

        </div>

        <hr class="{{ $divisor }} mt-4">
    </section>


    <!-- RESTRIÇÕES -->
    <section id="restrictions" class="mt-10">

        <h2 class="{{ $titulo2 }}">Restrições</h2>

        <div class="flex flex-col gap-2.5">

            @foreach (['zero lactose' => 'Zero lactose', 'light' => 'Light', 'diet' => 'Diet'] as $valor => $rotulo)
                <label class="filtro-opcao flex min-h-9 w-full cursor-pointer items-center justify-between rounded-xl bg-[#D9D9D9] px-4 py-2 text-xs text-black has-[:checked]:bg-[#F2F2F2]">
                    <input type="checkbox"
                           name="restrictions[]"
                           value="{{ $valor }}"
                           class="{{ $caixa }} order-last"
                           @checked(in_array($valor, $restricoesSelecionadas, true))>
                    <span>{{ $rotulo }}</span>
                </label>
            @endforeach

        </div>

        <hr class="{{ $divisor }} mt-4">
    </section>


    <button type="submit"
            class="mx-auto mb-2.5 mt-8 block min-h-[45px] w-[65%] cursor-pointer rounded-[10px] border-0 bg-vermelho font-cinzel text-[15px] font-bold uppercase text-white transition hover:bg-vermelho-escuro">
        Pesquisar
    </button>

    @if ($temFiltros)
        <a href="{{ route('ecommerce') }}"
           class="mx-auto mb-2.5 block w-fit text-xs text-[#ccc] underline underline-offset-4 transition hover:text-white">Limpar filtros</a>
    @endif

</div>