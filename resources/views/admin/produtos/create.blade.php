<x-app-layout forcar-escuro>
    {{-- Fundo levemente transparente: o menu do admin continua visível atrás do modal --}}
    <div class="fixed inset-0 z-50 overflow-y-auto bg-black/70 p-4 backdrop-blur-sm">
        <div class="modal-produto mx-auto my-8 w-full max-w-2xl">
            <div class="flex items-start justify-between gap-4 border-b border-white/10 px-6 py-4 sm:px-8">
                <div>
                    <h1 class="font-cinzel text-lg font-bold uppercase tracking-wider text-white">Novo produto</h1>
                    <p class="mt-1 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">Cadastre e edite o estoque</p>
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
                    'acao'       => route('admin.produtos.store'),
                    'metodo'     => 'POST',
                ])
            </div>
        </div>
    </div>
</x-app-layout>
