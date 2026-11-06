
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

            <label class="select">
                <input type="checkbox" name="categories[]" value="cervejas">
                <span>Cervejas</span>
            </label>

            <label class="select">
                <input type="checkbox" name="categories[]" value="vinhos">
                <span>Vinhos</span>
            </label>

            <label class="select">
                <input type="checkbox" name="categories[]" value="drinks">
                <span>Drinks</span>
            </label>

            <label class="select">
                <input type="checkbox" name="categories[]" value="destilados">
                <span>Destilados</span>
            </label>

            <label class="select">
                <input type="checkbox" name="categories[]" value="champagnes">
                <span>Champagnes</span>
            </label>

            <label class="select">
                <input type="checkbox" name="categories[]" value="nao-alcoolicas">
                <span>Bebidas não alcoólicas</span>
            </label>

            <label class="select">
                <input type="checkbox" name="categories[]" value="complementos">
                <span>Complementos</span>
            </label>

        </div>
    </section>


    <!-- PREÇOS -->
    <section id="prices" class="filter-section">

        <h3>Preços</h3>

        <div class="prices">

            <div class="price-slider">
                <!-- Espaço reservado para o controle de preço -->
                <div class="range-inputs">
                    <input type="range" min="0" max="1000" value="250" aria-label="Preço mínimo">
                    <input type="range" min="0" max="1000" value="750" aria-label="Preço máximo">
                </div>

                <div class="range-labels">
                    <span>MIN. VALOR</span>
                    <span>VALOR MAX.</span>
                </div>
            </div>

            <div class="price-values">
                <label>
                    <span>$</span>
                    <input type="number" name="price_min" placeholder="Mínimo">
                </label>

                <label>
                    <span>$</span>
                    <input type="number" name="price_max" placeholder="Máximo">
                </label>
            </div>

        </div>
    </section>


    <!-- ESTABELECIMENTO E ORIGEM -->
    <section id="local" class="filter-section">

        <h3>Estabelecimento</h3>

        <div class="search">
            <input type="text" name="establishment" placeholder="Pesquisar estabelecimento">
        </div>

        <h3>Origem</h3>

        <div class="origin-options">

            <label class="origem">
                <input type="radio" name="origin" value="nacional">
                <span>Nacional</span>
            </label>

            <label class="origem">
                <input type="radio" name="origin" value="internacional">
                <span>Internacional</span>
            </label>

        </div>

        <hr>
    </section>


    <!-- INGREDIENTES -->
    <section id="ingredients" class="filter-section">

        <h2>Ingredientes</h2>

        <div class="search">
            <input type="text" name="ingredient_search" placeholder="Pesquisar ingredientes">
        </div>

        <div class="ingredient-options">

            <label class="opcao">
                <input type="checkbox" name="ingredients[]" value="frutas-citricas">
                <span>Frutas Cítricas</span>
            </label>

            <label class="opcao">
                <input type="checkbox" name="ingredients[]" value="frutas-vermelhas">
                <span>Frutas Vermelhas</span>
            </label>

            <label class="opcao">
                <input type="checkbox" name="ingredients[]" value="energetico">
                <span>Energético</span>
            </label>

            <label class="opcao">
                <input type="checkbox" name="ingredients[]" value="cha">
                <span>Chá</span>
            </label>

            <label class="opcao">
                <input type="checkbox" name="ingredients[]" value="gas">
                <span>Gás</span>
            </label>

        </div>

        <hr>
    </section>


    <!-- RESTRIÇÕES -->
    <section id="restrictions" class="filter-section">

        <h2>Restrições</h2>

        <div class="restriction-options">

            <label class="restri">
                <input type="checkbox" name="restrictions[]" value="zero-lactose">
                <span>Zero lactose</span>
            </label>

            <label class="restri">
                <input type="checkbox" name="restrictions[]" value="light">
                <span>Light</span>
            </label>

            <label class="restri">
                <input type="checkbox" name="restrictions[]" value="diet">
                <span>Diet</span>
            </label>

        </div>

        <hr>
    </section>


    <button type="submit" class="filter-button">
        Pesquisar
    </button>

</div>
