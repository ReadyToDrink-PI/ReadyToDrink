<x-app-layout forcar-escuro>
    <div class="flex min-h-screen flex-col bg-[#121212] px-4 py-6 text-white sm:px-6 lg:h-screen lg:overflow-hidden lg:py-4"
         x-data="{ excluir: null }" @keydown.escape.window="excluir = null">

        {{-- BARRA SUPERIOR --}}
        @include('admin.header')

        {{-- CABEÇALHO DA PÁGINA --}}
        <div class="mx-auto mt-8 mb-6 w-full max-w-[1600px] shrink-0 text-left">
            <h1 class="font-cinzel text-[34px] font-bold uppercase leading-none">Produtos</h1>
            <p class="mt-2 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">Cadastre e edite o estoque</p>
            <div class="mt-2 inline-block min-w-[260px] border-b-[1.5px] border-[#A61C1C]"></div>
        </div>

        {{-- RESUMO DO ESTOQUE --}}
        <div class="mx-auto mb-6 grid w-full max-w-[1600px] shrink-0 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-white/10 bg-[#181818] p-4">
                <p class="font-cinzel text-xs uppercase tracking-wider text-[#B3B3B3]">Quantidade em estoque</p>
                <p id="total-unidades" class="mt-2 inline-block border-b-2 border-[#A61C1C] font-cinzel text-2xl font-bold">{{ $totalUnidades }}</p>
                <p class="mt-3 text-[10px] uppercase tracking-wider text-[#8E8E8E]">{{ $totalProdutos }} produtos cadastrados</p>
            </div>

            <div class="rounded-xl border border-white/10 bg-[#181818] p-4">
                <p class="font-cinzel text-xs uppercase tracking-wider text-[#B3B3B3]">Valor investido</p>
                <p id="valor-investido" class="mt-2 inline-block border-b-2 border-[#A61C1C] font-cinzel text-2xl font-bold">R$ {{ number_format($valorInvestido, 2, ',', '.') }}</p>
                <p class="mt-3 text-[10px] uppercase tracking-wider text-[#8E8E8E]">Total dos produtos em estoque</p>
            </div>
        </div>

        {{-- CATÁLOGO DE PRODUTOS --}}
        <section class="mx-auto flex min-h-[220px] w-full max-w-[1600px] flex-1 flex-col overflow-hidden rounded-xl bg-black p-6">
            <div class="flex shrink-0 items-center justify-between gap-4 pb-5">
                <h2 class="font-cinzel text-lg font-bold uppercase">Catálogo de produtos</h2>

                <a href="{{ route('admin.produtos.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-[#666666] px-4 py-2 font-cinzel text-[11px] uppercase tracking-wider text-white transition hover:bg-white/10">
                    <span class="text-sm leading-none" aria-hidden="true">+</span>
                    Novo produto
                </a>
            </div>

            <div class="min-h-0 flex-1 overflow-auto">
                <table class="w-full min-w-[1200px] border-collapse text-left">
                    <thead class="border-y border-[#262626] font-cinzel text-sm uppercase tracking-wider text-[#B3B3B3]">
                        <tr>
                            <th class="w-24 px-7 py-3.5 text-center font-medium">Produto</th>
                            <th class="px-7 py-3.5 font-medium">Nome</th>
                            <th class="px-7 py-3.5 font-medium">Categoria</th>
                            <th class="px-7 py-3.5 font-medium">Valor</th>
                            <th class="px-7 py-3.5 text-center font-medium">Qtd.</th>
                            <th class="px-7 py-3.5 font-medium">Valor total em estoque</th>
                            <th class="px-7 py-3.5 font-medium">Status</th>
                            <th class="px-7 py-3.5 text-center font-medium">Editar Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produtos as $p)
                            <tr class="border-b border-[#1F1F1F]">
                                <td class="px-7 py-6 align-middle">
                                    <div class="flex justify-center">
                                        @if ($p->imagem_url)
                                            <img src="{{ $p->imagem_url }}" alt="{{ $p->nome }}"
                                                 class="h-20 w-20 rounded-lg bg-white object-contain">
                                        @else
                                            <div class="flex h-20 w-20 items-center justify-center rounded-lg bg-white text-sm text-[#737373]">—</div>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-7 py-6 align-middle">
                                    <p class="text-[17px] font-semibold text-white">{{ $p->nome }}</p>
                                    @if ($p->descricao)
                                        <p class="mt-1 max-w-[360px] text-xs leading-[1.4] text-[#A3A3A3]">{{ $p->descricao }}</p>
                                    @endif
                                </td>

                                <td class="px-7 py-6 align-middle text-sm text-[#E5E5E5]">
                                    {{ $p->categoria?->nome ?? '—' }}
                                </td>

                                <td class="px-7 py-6 align-middle text-[15px] whitespace-nowrap text-white">
                                    {{ $p->preco_formatado }}
                                </td>

                                <td class="px-7 py-6 align-middle text-center text-[15px] font-semibold text-white">
                                    {{ $p->quantidade }}
                                </td>

                                <td class="px-7 py-6 align-middle text-[15px] whitespace-nowrap font-bold text-white">
                                    {{ $p->valor_total_formatado }}
                                </td>

                                <td class="px-7 py-6 align-middle">
                                    <span class="inline-block rounded-lg px-5 py-1.5 text-sm font-semibold {{ $p->ativo ? 'bg-[#2E6B24] text-[#D9F99D]' : 'bg-[#3A2020] text-[#F5A8A8]' }}">
                                        {{ $p->ativo ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>

                                <td class="px-7 py-6 align-middle">
                                    <div class="flex items-center justify-center gap-2.5">
                                        <a href="{{ route('admin.produtos.edit', $p) }}"
                                           class="rounded border border-[#666666] bg-transparent px-4 py-1.5 text-xs text-white transition hover:bg-white/10">Editar</a>
                                        <button type="button"
                                                class="rounded bg-[#F8B4B4] px-4 py-1.5 text-xs text-[#991B1B] transition hover:bg-[#F5A8A8]"
                                                @click="excluir = { id: {{ $p->id }}, nome: @js($p->nome) }">Excluir</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-7 py-10 text-center text-sm text-[#8E8E8E]">Nenhum produto encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Janela de confirmação para excluir --}}
        <div x-show="excluir" x-transition.opacity style="display:none" @click.self="excluir = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">

            <div class="w-full max-w-md rounded-xl border border-white/20 bg-black p-6 sm:p-8">
                <form method="POST" :action="'{{ url('admin/produtos') }}/' + (excluir ? excluir.id : '')">
                    @csrf
                    @method('DELETE')

                    <h2 class="font-cinzel text-lg font-bold uppercase">Excluir produto?</h2>

                    <p class="mt-2 text-sm text-white/70">
                        Você vai excluir <strong class="text-white" x-text="excluir ? excluir.nome : ''"></strong>.
                        Esta ação não pode ser desfeita.
                    </p>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" @click="excluir = null"
                                class="rounded-lg border border-[#666666] px-4 py-2 font-cinzel text-xs uppercase text-white">Cancelar</button>
                        <button type="submit"
                                class="rounded-lg bg-[#A61C1C] px-4 py-2 font-cinzel text-xs uppercase text-white">Excluir</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
