{{--
    Formulário usado em "Novo produto" e "Editar produto".
    Recebe: $produto, $categorias, $acao (URL) e $metodo (POST ou PUT).
--}}
<form method="POST" action="{{ $acao }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @if ($metodo !== 'POST')
        @method($metodo)
    @endif

    {{-- Nome --}}
    <div>
        <label for="nome" class="rotulo">Nome</label>
        <input id="nome" type="text" name="nome" value="{{ old('nome', $produto->nome) }}" class="campo" required autofocus>
        @error('nome') <p class="erro">{{ $message }}</p> @enderror
    </div>

    {{-- Descrição --}}
    <div>
        <label for="descricao" class="rotulo">Descrição do produto</label>
        <textarea id="descricao" name="descricao" rows="4" class="campo normal-case">{{ old('descricao', $produto->descricao) }}</textarea>
        @error('descricao') <p class="erro">{{ $message }}</p> @enderror
    </div>

    {{-- Preço + categoria --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="preco" class="rotulo">Preço (R$)</label>
            <input id="preco" type="text" name="preco" inputmode="decimal" placeholder="0,00"
                   value="{{ old('preco', $produto->exists ? number_format((float) $produto->preco, 2, ',', '') : '') }}"
                   class="campo" required>
            @error('preco') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="categoria_id" class="rotulo">Categoria</label>
            <select id="categoria_id" name="categoria_id" class="campo" required>
                <option value="">Selecione</option>
                @foreach ($categorias as $c)
                    <option value="{{ $c->id }}" @selected((string) old('categoria_id', $produto->categoria_id) === (string) $c->id)>{{ $c->nome }}</option>
                @endforeach
            </select>
            @error('categoria_id') <p class="erro">{{ $message }}</p> @enderror
            <button type="button" @click="tagsAbertas = true"
                    class="link-claro mt-1 inline-block cursor-pointer border-0 bg-transparent p-0 text-xs">Cadastrar nova categoria</button>
        </div>
    </div>

    {{-- Quantidade em estoque (informada pelo administrador) --}}
    <div>
        <label for="quantidade" class="rotulo">Quantidade em estoque</label>
        <input id="quantidade" type="number" min="0" step="1" name="quantidade"
               value="{{ old('quantidade', $produto->quantidade ?? 0) }}" class="campo" required>
        <p class="mt-1 text-xs text-branco/60">Informe quantas unidades você tem deste produto.</p>
        @error('quantidade') <p class="erro">{{ $message }}</p> @enderror
    </div>

    {{-- Tags: marque as que valem para este produto (a ligação fica na tabela pivot produto_tag) --}}
    <div>
        <label class="rotulo">Tags</label>

        @if ($tags->isEmpty())
            <p id="tags-vazio" class="text-xs text-branco/60">Nenhuma tag cadastrada ainda.</p>
        @endif

        <div id="tags-list" class="flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <label class="flex cursor-pointer items-center gap-2 rounded-full border border-branco/40 px-3 py-1 text-xs">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                           @checked(in_array($tag->id, old() ? old('tags', []) : $produto->tags->pluck('id')->all()))
                           class="h-4 w-4 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                    {{ $tag->nome }}
                </label>
            @endforeach
        </div>

        <button type="button" @click="tagsAbertas = true"
                class="link-claro mt-2 inline-block cursor-pointer border-0 bg-transparent p-0 text-xs">Cadastrar novas tags</button>
        @error('tags.*') <p class="erro">{{ $message }}</p> @enderror
    </div>

    {{-- Dados usados nos filtros da página de bebidas --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="estabelecimento" class="rotulo">Estabelecimento</label>
            <input id="estabelecimento" type="text" name="estabelecimento" placeholder="Ex.: Vendedor Central"
                   value="{{ old('estabelecimento', $produto->estabelecimento) }}" class="campo normal-case">
            @error('estabelecimento') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="origem" class="rotulo">Origem</label>
            <select id="origem" name="origem" class="campo">
                <option value="">Não informar</option>
                <option value="nacional" @selected(old('origem', $produto->origem) === 'nacional')>Nacional</option>
                <option value="internacional" @selected(old('origem', $produto->origem) === 'internacional')>Internacional</option>
            </select>
            @error('origem') <p class="erro">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="ingredientes" class="rotulo">Ingredientes</label>
        <input id="ingredientes" type="text" name="ingredientes" placeholder="gin, limão, frutas cítricas"
               value="{{ old('ingredientes', implode(', ', $produto->ingredientes ?? [])) }}" class="campo normal-case">
        <p class="mt-1 text-xs text-branco/60">Separe com vírgula. Dica: use os mesmos nomes do filtro (ex.: "gin", "frutas cítricas").</p>
        @error('ingredientes') <p class="erro">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="rotulo">Restrições</label>
        <div class="flex flex-wrap gap-6">
            @foreach (['zero lactose' => 'Zero lactose', 'light' => 'Light', 'diet' => 'Diet'] as $valor => $rotulo)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="restricoes[]" value="{{ $valor }}"
                           @checked(in_array($valor, old() ? old('restricoes', []) : ($produto->restricoes ?? [])))
                           class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                    {{ $rotulo }}
                </label>
            @endforeach
        </div>
    </div>

    {{-- Fotos: principal + até 4 adicionais (5 no total) --}}
    <div x-data="{ previa: @js($produto->imagem_url), previas: [] }">
        <label for="imagem" class="rotulo">Foto principal</label>

        <div class="flex flex-wrap items-center gap-4">
            <template x-if="previa">
                <img :src="previa" alt="Pré-visualização" class="h-20 w-20 rounded-lg object-cover">
            </template>

            <input id="imagem" type="file" name="imagem" accept="image/png,image/jpeg,image/webp"
                   @change="previa = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : previa"
                   class="block min-w-0 flex-1 text-sm text-branco/80 file:mr-4 file:rounded-md file:border-0 file:bg-vermelho file:px-4 file:py-2 file:font-cinzel file:text-xs file:uppercase file:text-white">
        </div>
        <p class="mt-1 text-xs text-branco/60">JPG, PNG ou WEBP, até 2 MB.</p>
        @error('imagem') <p class="erro">{{ $message }}</p> @enderror

        @if ($produto->imagem)
            <label class="mt-2 flex items-center gap-2 text-xs">
                <input type="checkbox" name="remover_imagem" value="1"
                       class="h-4 w-4 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                Remover a imagem atual
            </label>
        @endif

        <div class="mt-6">
            <label for="imagens" class="rotulo">Fotos adicionais (até 4)</label>
            <p class="mt-1 text-xs text-branco/60">Junto com a principal, o produto pode ter até 5 imagens.</p>

            @if ($produto->imagens->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-3">
                    @foreach ($produto->imagens as $imagem)
                        <label class="group relative block cursor-pointer overflow-hidden rounded-lg border border-branco/20">
                            <img src="{{ $imagem->url }}" alt="Foto adicional" class="h-20 w-20 object-cover">

                            <span class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1 bg-preto/80 py-1 text-[10px] uppercase tracking-wide text-branco">
                                <input type="checkbox" name="remover_imagens[]" value="{{ $imagem->id }}"
                                       class="h-3.5 w-3.5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                                Remover
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif

            <input id="imagens" type="file" name="imagens[]" multiple accept="image/png,image/jpeg,image/webp"
                   @change="previas = Array.from($event.target.files).map(function (arquivo) { return URL.createObjectURL(arquivo); })"
                   class="mt-3 block w-full min-w-0 text-sm text-branco/80 file:mr-4 file:rounded-md file:border-0 file:bg-vermelho file:px-4 file:py-2 file:font-cinzel file:text-xs file:uppercase file:text-white">
            <p class="mt-1 text-xs text-branco/60">Selecione até 4 imagens de uma vez. Cada uma pode ter até 2 MB.</p>
            @error('imagens') <p class="erro">{{ $message }}</p> @enderror
            @error('imagens.*') <p class="erro">{{ $message }}</p> @enderror

            <div x-show="previas.length" class="mt-3 flex flex-wrap gap-3" style="display: none">
                <template x-for="(foto, indice) in previas" :key="indice">
                    <img :src="foto" alt="Pré-visualização da foto adicional" class="h-20 w-20 rounded-lg object-cover">
                </template>
            </div>
        </div>
    </div>

    {{-- Classificações especiais + ativo (old() vazio = primeira vez que abre o formulário) --}}
    <div class="flex flex-wrap gap-6 pt-1">
        @if (auth()->user()->isAdmin())
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="destaque" value="1"
                       @checked(old() ? old('destaque') : $produto->destaque)
                       class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                Destaque
            </label>

            @if ($produto->exists)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="oficial" value="1"
                           @checked(old() ? old('oficial') : $produto->oficial)
                           class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                    Selo OFICIAL
                </label>
            @endif
        @endif

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="ativo" value="1"
                   @checked(old() ? old('ativo') : ($produto->exists ? $produto->ativo : true))
                   class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
            Publicado
        </label>
    </div>

    @if (auth()->user()->isAdmin() && ! $produto->exists)
        <p class="text-xs text-branco/60">Todo produto criado pelo ADM recebe automaticamente o selo OFICIAL.</p>
    @endif

    <div class="acoes-form flex flex-wrap items-center gap-3 pt-2">
        <button type="submit" class="btn-vermelho">Salvar</button>
        <a href="{{ route('admin.produtos.index') }}" class="btn-contorno">Cancelar</a>
    </div>
</form>