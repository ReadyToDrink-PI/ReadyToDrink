<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-cinzel-deco text-3xl uppercase text-center">Categorias e tags</h1>
                <p class="mt-1 text-sm text-branco/60 text-center">Cadastre aqui e depois escolha no formulário do produto.</p>
            </div>
            <a href="{{ route('admin.produtos.index') }}" class="btn-contorno">← Produtos</a>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-5xl gap-6 px-4 py-8 sm:px-6 md:grid-cols-2">

        {{-- ================= CATEGORIAS ================= --}}
        <div class="cartao">
            <h2 class="titulo-cartao">Categorias</h2>

            <form method="POST" action="{{ route('admin.categorias.store') }}" class="mt-4 flex gap-2">
                @csrf
                <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Nova categoria" class="campo" required>
                <button type="submit" class="btn-vermelho px-4">Adicionar</button>
            </form>
            @error('nome', 'categoria') <p class="erro">{{ $message }}</p> @enderror

            <ul class="mt-4 divide-y divide-branco/10">
                @forelse ($categorias as $c)
                    <li class="flex items-center justify-between gap-3 py-2 text-sm">
                        <span>{{ $c->nome }} <span class="text-xs text-branco/50">({{ $c->produtos_count }})</span></span>

                        <form method="POST" action="{{ route('admin.categorias.destroy', $c) }}"
                              onsubmit="return confirm('Excluir a categoria {{ addslashes($c->nome) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-claro text-xs">Excluir</button>
                        </form>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-branco/60">Nenhuma categoria ainda.</li>
                @endforelse
            </ul>
        </div>

        {{-- ================= TAGS ================= --}}
        <div class="cartao">
            <h2 class="titulo-cartao">Tags</h2>

            <form method="POST" action="{{ route('admin.tags.store') }}" class="mt-4 flex gap-2">
                @csrf
                <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Nova tag" maxlength="30" class="campo" required>
                <button type="submit" class="btn-vermelho px-4">Adicionar</button>
            </form>
            @error('nome', 'tag') <p class="erro">{{ $message }}</p> @enderror

            <ul class="mt-4 divide-y divide-branco/10">
                @forelse ($tags as $t)
                    <li class="flex items-center justify-between gap-3 py-2 text-sm">
                        <span>{{ $t->nome }} <span class="text-xs text-branco/50">({{ $t->produtos_count }})</span></span>

                        <form method="POST" action="{{ route('admin.tags.destroy', $t) }}"
                              onsubmit="return confirm('Excluir a tag {{ addslashes($t->nome) }}? Ela sai de todos os produtos.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-claro text-xs">Excluir</button>
                        </form>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-branco/60">Nenhuma tag ainda.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>