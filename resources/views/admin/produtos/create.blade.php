<x-app-layout>
    <x-slot name="header">
        <h1 class="font-cinzel-deco text-3xl uppercase text-center">Novo produto</h1>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <div class="cartao">
            @include('admin.produtos.form', [
                'produto'    => $produto,
                'categorias' => $categorias,
                'tags'       => $tags,
                'acao'       => route('admin.produtos.store'),
                'metodo'     => 'POST',
            ])
        </div>
    </div>
</x-app-layout>