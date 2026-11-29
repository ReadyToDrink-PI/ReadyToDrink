<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-cinzel-deco text-3xl uppercase text-center">Produtos</h1>
                <p class="mt-1 text-sm text-branco/60 text-center">Gerencie o catálogo da plataforma.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.categorias.index') }}" class="btn-contorno">Categorias e tags</a>
                <a href="{{ route('admin.produtos.create') }}" class="btn-vermelho">Novo produto</a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6"
         x-data="{ excluir: null }" @keydown.escape.window="excluir = null">

        {{-- Busca e filtro --}}
        <form method="GET" action="{{ route('admin.produtos.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <input type="search" name="busca" value="{{ $busca }}" placeholder="Buscar por nome ou tag"
                   class="campo normal-case sm:flex-1">

            <select name="categoria" class="campo sm:w-56">
                <option value="">Todas as categorias</option>
                @foreach ($categorias as $c)
                    <option value="{{ $c->id }}" @selected((string) $categoria === (string) $c->id)>{{ $c->nome }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-vermelho">Filtrar</button>

            @if ($busca !== '' || $categoria)
                <a href="{{ route('admin.produtos.index') }}" class="btn-contorno text-center">Limpar</a>
            @endif
        </form>

        {{-- Tabela --}}
        <div class="overflow-hidden rounded-2xl border border-branco/30">
            <div class="overflow-x-auto">
                <table class="w-full [&_.col-celula]:px-5 [&_.col-celula]:py-4 [&_.col-titulo]:px-5 [&_.col-titulo]:py-4">
                    <thead class="border-b border-branco/30">
                        <tr>
                            <th class="col-titulo">Produto</th>
                            <th class="col-titulo hidden md:table-cell">Categoria</th>
                            <th class="col-titulo">Valor</th>
                            <th class="col-titulo hidden lg:table-cell">Tags</th>
                            <th class="col-titulo">Status</th>
                            <th class="col-titulo text-right">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produtos as $p)
                            <tr class="border-t border-branco/10">
                                <td class="col-celula">
                                    <div class="flex items-center gap-4">
                                        @if ($p->imagem_url)
                                            <img src="{{ $p->imagem_url }}" alt="{{ $p->nome }}" class="h-12 w-12 shrink-0 rounded-lg object-cover">
                                        @else
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg border border-branco/20 text-[10px] text-branco/40">sem foto</div>
                                        @endif

                                        <div class="min-w-0">
                                            <p class="font-semibold">{{ $p->nome }}</p>
                                            @if ($p->destaque)
                                                <span class="text-xs text-vermelho">★ Destaque</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="col-celula hidden md:table-cell">{{ $p->categoria?->nome ?? '—' }}</td>

                                <td class="col-celula whitespace-nowrap">{{ $p->preco_formatado }}</td>

                                <td class="col-celula hidden lg:table-cell">
                                    <div class="flex flex-wrap gap-2">
                                        @forelse ($p->tags as $tag)
                                            <span class="etiqueta">{{ $tag->nome }}</span>
                                        @empty
                                            <span class="text-branco/40">—</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="col-celula">
                                    <span class="selo {{ $p->ativo ? 'selo-ativo' : 'selo-inativo' }}">{{ $p->ativo ? 'Publicado' : 'Rascunho' }}</span>
                                </td>

                                <td class="col-celula whitespace-nowrap text-right">
                                    <a href="{{ route('admin.produtos.edit', $p) }}" class="link-claro text-xs">Editar</a>
                                    <button type="button" class="link-claro ml-3 text-xs"
                                            @click="excluir = { id: {{ $p->id }}, nome: @js($p->nome) }">Excluir</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="col-celula py-10 text-center text-branco/60">
                                    Nenhum produto encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-paginacao :dados="$produtos" />

        {{-- Janela de confirmação para excluir --}}
        <div x-show="excluir" x-transition.opacity style="display:none" @click.self="excluir = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-preto/80 p-4">

            <div class="w-full max-w-md rounded-2xl border border-branco/30 bg-preto p-6 sm:p-8">
                <form method="POST" :action="'{{ url('admin/produtos') }}/' + (excluir ? excluir.id : '')">
                    @csrf
                    @method('DELETE')

                    <h2 class="titulo-cartao">Excluir produto?</h2>

                    <p class="mt-2 text-sm text-branco/70">
                        Você vai excluir <strong class="text-branco" x-text="excluir ? excluir.nome : ''"></strong>.
                        Esta ação não pode ser desfeita.
                    </p>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="excluir = null" class="btn-contorno">Cancelar</button>
                        <button type="submit" class="btn-vermelho">Excluir</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>