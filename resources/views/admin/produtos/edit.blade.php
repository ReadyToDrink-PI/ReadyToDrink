<x-app-layout forcar-escuro>
<div x-data="{ tagsAbertas: false }">
    {{-- Mesmo modal do cadastro, com os dados do produto já preenchidos --}}
    <div class="fixed inset-0 z-50 overflow-y-auto bg-black/80 p-4 backdrop-blur-sm">
        <div class="modal-produto mx-auto my-8 w-full max-w-[720px]">
            <div class="flex items-start justify-between gap-4 border-b border-[#A61C1C]/40 px-6 py-4 sm:px-8">
                <div>
                    <h1 class="flex items-center gap-2 font-cinzel text-lg font-bold uppercase tracking-wider text-white">
                        <span class="inline-block h-4 w-1 rounded-sm bg-[#A61C1C]" aria-hidden="true"></span>
                        Editar produto
                    </h1>
                    <p class="mt-1 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">
                        Cadastrado em {{ $produto->created_at->format('d/m/Y') }}
                    </p>
                </div>

                <a href="{{ route('admin.produtos.index') }}" aria-label="Fechar"
                   class="rounded-lg border border-white/20 px-2.5 py-1 text-lg leading-none text-[#B3B3B3] transition hover:bg-white/10 hover:text-white">
                    &times;
                </a>
            </div>

            <div class="px-6 py-5 sm:px-8">
                @include('admin.produtos.form', [
                    'produto'    => $produto,
                    'categorias' => $categorias,
                    'tags'       => $tags,
                    'acao'       => route('admin.produtos.update', $produto),
                    'metodo'     => 'PUT',
                ])
            </div>
        </div>
    </div>

    @include('admin.categorias.modal', ['categorias' => $categorias, 'tags' => $tags])
</div>
</x-app-layout>
