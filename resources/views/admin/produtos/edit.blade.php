<x-app-layout>
    <x-slot name="header">
        <h1 class="font-cinzel-deco text-3xl uppercase text-center">Editar produto</h1>
        <p class="mt-1 text-sm text-branco/60">Cadastrado em {{ $produto->created_at->format('d/m/Y') }}</p>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <div class="cartao">
            @include('admin.produtos.form', [
                'produto'    => $produto,
                'categorias' => $categorias,
                'tags'       => $tags,
                'acao'       => route('admin.produtos.update', $produto),
                'metodo'     => 'PUT',
            ])
        </div>
    </div>
</x-app-layout>