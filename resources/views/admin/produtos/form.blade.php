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
        <label for="nome" class="rotulo text-lg">Nome</label>
        <input id="nome" type="text" name="nome" value="{{ old('nome', $produto->nome) }}" class="campo" required autofocus>
        @error('nome') <p class="erro">{{ $message }}</p> @enderror
    </div>

    {{-- Descrição --}}
    <div>
        <label for="descricao" class="rotulo text-lg">Descrição do produto</label>
        <textarea id="descricao" name="descricao" rows="4" class="campo normal-case">{{ old('descricao', $produto->descricao) }}</textarea>
        @error('descricao') <p class="erro">{{ $message }}</p> @enderror
    </div>

    {{-- Preço + categoria --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="preco" class="rotulo text-lg">Preço (R$)</label>
            <input id="preco" type="text" name="preco" inputmode="decimal" placeholder="0,00"
                   value="{{ old('preco', $produto->exists ? number_format((float) $produto->preco, 2, ',', '') : '') }}"
                   class="campo" required>
            @error('preco') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="categoria_id" class="rotulo text-lg">Categoria</label>
            <select id="categoria_id" name="categoria_id" class="campo" required>
                <option value="">Selecione</option>
                @foreach ($categorias as $c)
                    <option value="{{ $c->id }}" @selected((string) old('categoria_id', $produto->categoria_id) === (string) $c->id)>{{ $c->nome }}</option>
                @endforeach
            </select>
            @error('categoria_id') <p class="erro">{{ $message }}</p> @enderror
            <a href="{{ route('admin.categorias.index') }}" class="link-claro mt-2 inline-block text-lg">Cadastrar nova categoria</a>
        </div>
    </div>

    {{-- Tags: marque as que valem para este produto (a ligação fica na tabela pivot produto_tag) --}}
    <div>
        <label class="rotulo text-lg">Tags</label>

        @if ($tags->isEmpty())
            <p class="text-lg text-branco/60">Nenhuma tag cadastrada ainda.</p>
        @else
            <div class="flex flex-wrap gap-2">
                @foreach ($tags as $tag)
                    <label class="flex cursor-pointer items-center gap-2 rounded-full border border-branco/40 px-3 py-1 text-xs">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                               @checked(in_array($tag->id, old() ? old('tags', []) : $produto->tags->pluck('id')->all()))
                               class="h-4 w-4 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                        {{ $tag->nome }}
                    </label>
                @endforeach
            </div>
        @endif

        <a href="{{ route('admin.categorias.index') }}" class=" text-lg link-claro mt-2 inline-block">Cadastrar novas tags</a>
        @error('tags.*') <p class="erro">{{ $message }}</p> @enderror
    </div>

    {{-- Imagem (com pré-visualização) --}}
    <div x-data="{ previa: @js($produto->imagem_url) }">
        <label for="imagem" class="rotulo text-lg">Imagem do produto</label>

        <div class="flex flex-wrap items-center gap-4">
            <template x-if="previa">
                <img :src="previa" alt="Pré-visualização" class="h-20 w-20 rounded-lg object-cover">
            </template>

            <input id="imagem" type="file" name="imagem" accept="image/png,image/jpeg,image/webp"
                   @change="previa = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : previa"
                   class="block min-w-0 flex-1 text-lg text-branco/80 file:mr-4 file:rounded-md file:border-0 file:bg-vermelho file:px-4 file:py-2 file:font-cinzel file:text-xs file:uppercase file:text-white">
        </div>
        <p class="mt-1 text-lg text-branco/60">JPG, PNG ou WEBP, até 2 MB.</p>
        @error('imagem') <p class="erro">{{ $message }}</p> @enderror

        @if ($produto->imagem)
            <label class="mt-2 flex items-center gap-2 text-lg">
                <input type="checkbox" name="remover_imagem" value="1"
                       class="h-4 w-4 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                Remover a imagem atual
            </label>
        @endif
    </div>

    {{-- Destaque + ativo (old() vazio = primeira vez que abre o formulário) --}}
    <div class="flex flex-wrap gap-6 pt-1">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="destaque" value="1"
                   @checked(old() ? old('destaque') : $produto->destaque)
                   class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
            Destaque
        </label>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="ativo" value="1"
                   @checked(old() ? old('ativo') : ($produto->exists ? $produto->ativo : true))
                   class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
            Publicado
        </label>
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <button type="submit" class="btn-vermelho">Salvar</button>
        <a href="{{ route('admin.produtos.index') }}" class="btn-contorno">Cancelar</a>
    </div>
</form>