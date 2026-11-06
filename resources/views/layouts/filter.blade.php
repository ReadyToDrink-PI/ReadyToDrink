@php
    $formatarPreco = static fn (float $valor): string => 'R$ ' . number_format($valor, 2, ',', '.');
@endphp

<div class="filter-container">

    <header class="filter-header">
        <h1>Aplicar Filtros</h1>
        <p>Filtrar drinks e produtos.</p>
    </header>

    <!-- CATEGORIAS -->
    <section id="categories" class="filter-section">

        <hr>
        <h3>Categorias dos drinks</h3>

        <div class="select-options">

            @forelse ($categorias as $categoria)
                <label class="select">
                    <input type="checkbox"
                           name="categories[]"
                           value="{{ $categoria->id }}"
                           @checked(in_array($categoria->id, $categoriasSelecionadas))>
                    <span>{{ $categoria->nome }}</span>
                </label>
            @empty
                <p class="filter-empty">Nenhuma categoria cadastrada.</p>
            @endforelse

        </div>
    </section>


    <!-- PREÇOS -->
    <section id="prices" class="filter-section">

        <h3>Preços</h3>

        <div class="prices">

            <div class="price-slider">
                <div class="range-inputs"
                     style="--faixa-inicio: {{ $percentualMin }}%; --faixa-fim: {{ 100 - $percentualMax }}%;">
                    <input type="range"
                           data-price-range="min"
                           min="{{ $precoMinBanco }}"
                           max="{{ $precoMaxBanco }}"
                           step="0.01"
                           value="{{ $precoMinSelecionado }}"
                           aria-label="Preço mínimo">

                    <input type="range"
                           data-price-range="max"
                           min="{{ $precoMinBanco }}"
                           max="{{ $precoMaxBanco }}"
                           step="0.01"
                           value="{{ $precoMaxSelecionado }}"
                           aria-label="Preço máximo">
                </div>

                <div class="range-values">
                    <span data-price-label="min">{{ $formatarPreco($precoMinSelecionado) }}</span>
                    <span data-price-label="max">{{ $formatarPreco($precoMaxSelecionado) }}</span>
                </div>

                <div class="range-labels">
                    <span>MIN. VALOR</span>
                    <span>VALOR MAX.</span>
                </div>
            </div>

            <div class="price-values">
                <label>
                    <span>R$</span>
                    <input type="number"
                           name="price_min"
                           data-price-number="min"
                           min="{{ $precoMinBanco }}"
                           max="{{ $precoMaxBanco }}"
                           step="0.01"
                           value="{{ number_format($precoMinSelecionado, 2, '.', '') }}"
                           placeholder="Mínimo">
                </label>

                <label>
                    <span>R$</span>
                    <input type="number"
                           name="price_max"
                           data-price-number="max"
                           min="{{ $precoMinBanco }}"
                           max="{{ $precoMaxBanco }}"
                           step="0.01"
                           value="{{ number_format($precoMaxSelecionado, 2, '.', '') }}"
                           placeholder="Máximo">
                </label>
            </div>

        </div>
    </section>


    <!-- ESTABELECIMENTO E ORIGEM -->
    <section id="local" class="filter-section">

        <h3>Estabelecimento</h3>

        <div class="search">
            <input type="search"
                   name="establishment"
                   value="{{ $estabelecimento }}"
                   placeholder="Pesquisar estabelecimento">
        </div>

        <h3>Origem</h3>

        <div class="origin-options">

            <label class="origem">
                <input type="radio"
                       name="origin"
                       value="nacional"
                       @checked($origemSelecionada === 'nacional')>
                <span>Nacional</span>
                <span class="origin-emoji" aria-hidden="true">🇧🇷</span>
            </label>

            <label class="origem">
                <input type="radio"
                       name="origin"
                       value="internacional"
                       @checked($origemSelecionada === 'internacional')>
                <span>Internacional</span>
                <span class="origin-emoji" aria-hidden="true">🌎</span>
            </label>

        </div>

        <hr>
    </section>


    <!-- INGREDIENTES -->
    <section id="ingredients" class="filter-section">

        <h2>Ingredientes</h2>

        <div class="ingredient-picker"
             data-ingredient-picker
             data-ingredients='@json($sugestoesIngredientes)'>

            <div class="search">
                <input type="search"
                       data-ingredient-search
                       placeholder="Pesquisar ingredientes"
                       autocomplete="off"
                       aria-label="Pesquisar ingredientes"
                       aria-controls="ingredient-suggestions"
                       aria-expanded="false">
            </div>

            <ul class="ingredient-suggestions"
                id="ingredient-suggestions"
                data-ingredient-suggestions
                hidden></ul>

            <div class="ingredient-options">

                @foreach ($ingredientesFixos as $valor => $rotulo)
                    <label class="opcao">
                        <input type="checkbox"
                               name="ingredients[]"
                               value="{{ $valor }}"
                               @checked(in_array($valor, $ingredientesSelecionados, true))>
                        <span>{{ $rotulo }}</span>
                    </label>
                @endforeach

            </div>

            <div class="ingredient-selected" data-ingredient-selected>

                @foreach ($ingredientesDinamicos as $ingrediente)
                    <span class="ingredient-chip" data-ingredient-chip>
                        <input type="hidden"
                               name="ingredients[]"
                               value="{{ $ingrediente }}"
                               data-ingredient-value>
                        <span>{{ $ingrediente }}</span>
                        <button type="button"
                                data-ingredient-remove
                                aria-label="Remover {{ $ingrediente }}">&times;</button>
                    </span>
                @endforeach

            </div>

        </div>

        <hr>
    </section>


    <!-- RESTRIÇÕES -->
    <section id="restrictions" class="filter-section">

        <h2>Restrições</h2>

        <div class="restriction-options">

            <label class="restri">
                <input type="checkbox"
                       name="restrictions[]"
                       value="zero lactose"
                       @checked(in_array('zero lactose', $restricoesSelecionadas, true))>
                <span>Zero lactose</span>
            </label>

            <label class="restri">
                <input type="checkbox"
                       name="restrictions[]"
                       value="light"
                       @checked(in_array('light', $restricoesSelecionadas, true))>
                <span>Light</span>
            </label>

            <label class="restri">
                <input type="checkbox"
                       name="restrictions[]"
                       value="diet"
                       @checked(in_array('diet', $restricoesSelecionadas, true))>
                <span>Diet</span>
            </label>

        </div>

        <hr>
    </section>


    <button type="submit" class="filter-button">
        Pesquisar
    </button>

    @if ($temFiltros)
        <a href="{{ route('ecommerce') }}" class="filter-clear">Limpar filtros</a>
    @endif

</div>
