<x-app-layout forcar-escuro>
    
    <div class="flex min-h-screen flex-col bg-[#121212] px-4 py-6 text-white sm:px-6 lg:min-h-screen lg:py-4"
         x-data="{ excluir: null }" @keydown.escape.window="excluir = null">

        @include('admin.header')

        <div class="mx-auto mt-8 mb-6 w-full max-w-[1600px] shrink-0 text-left">
            <h1 class="font-cinzel text-[34px] font-bold uppercase leading-none">Fiscalização de produtos</h1>
            <p class="mt-2 font-cinzel text-[15px] uppercase tracking-wider text-[#8E8E8E]">Monitore produtos, denúncias e desempenho</p>
            <div class="mt-2 inline-block min-w-[320px] border-b-[1.5px] border-[#A61C1C]"></div>
        </div>

        <section class="mx-auto flex min-h-[220px] w-full max-w-[1600px] flex-1 flex-col overflow-hidden rounded-xl bg-black p-6">
            <div class="flex shrink-0 flex-col gap-4 border-b border-[#262626] pb-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="font-cinzel text-lg font-bold uppercase">Todos os produtos</h2>
                    <p class="mt-1 text-xs text-[#8E8E8E]">Pesquise, ordene e fiscalize os produtos cadastrados.</p>
                </div>

                <form method="GET" action="{{ route('admin.fiscalizacao.produtos.index') }}" class="flex w-full flex-col gap-3 sm:flex-row lg:w-auto">
                    <label class="block w-full sm:w-72">
                        <span class="mb-1 block font-cinzel text-[10px] uppercase tracking-wider text-[#B3B3B3]">Pesquisar por nome</span>
                        <input type="text" name="busca" value="{{ $busca }}" placeholder="Nome do produto"
                               class="w-full rounded-lg border border-[#666666] bg-[#121212] px-3 py-2 text-sm text-white placeholder:text-[#737373] focus:border-[#A61C1C] focus:outline-none focus:ring-1 focus:ring-[#A61C1C]">
                    </label>

                    <label class="block w-full sm:w-60">
                        <span class="mb-1 block font-cinzel text-[10px] uppercase tracking-wider text-[#B3B3B3]">Ordenar por</span>
                        <select name="ordenar" onchange="this.form.submit()"
                                class="w-full rounded-lg border border-[#666666] bg-[#121212] px-3 py-2 text-sm text-white focus:border-[#A61C1C] focus:outline-none focus:ring-1 focus:ring-[#A61C1C]">
                            <option value="recentes" @selected($ordenar === 'recentes')>Mais recentes</option>
                            <option value="curtidas" @selected($ordenar === 'curtidas')>Mais curtidos</option>
                            <option value="visualizacoes" @selected($ordenar === 'visualizacoes')>Mais visualizados</option>
                            <option value="denuncias" @selected($ordenar === 'denuncias')>Mais denunciados</option>
                        </select>
                    </label>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="rounded-lg bg-[#A61C1C] px-4 py-2 font-cinzel text-xs uppercase tracking-wider text-white transition hover:bg-[#8f1717]">Filtrar</button>
                        @if ($busca !== '' || $ordenar !== 'recentes')
                            <a href="{{ route('admin.fiscalizacao.produtos.index') }}" class="rounded-lg border border-[#666666] px-4 py-2 font-cinzel text-xs uppercase tracking-wider text-white transition hover:bg-white/10">Limpar</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="min-h-0 flex-1 overflow-auto">
                <table class="w-full min-w-[1280px] border-collapse text-left">
                    <thead class="border-y border-[#262626] font-cinzel text-xs uppercase tracking-wider text-[#B3B3B3]">
                        <tr>
                            <th class="w-24 px-5 py-3.5 text-center font-medium">Produto</th>
                            <th class="px-5 py-3.5 font-medium">Nome</th>
                            <th class="px-5 py-3.5 font-medium">Cadastrado por</th>
                            <th class="px-5 py-3.5 text-center font-medium">Curtidas</th>
                            <th class="px-5 py-3.5 text-center font-medium">Visualizações</th>
                            <th class="px-5 py-3.5 text-center font-medium">Denúncias</th>
                            <th class="px-5 py-3.5 font-medium">Situação</th>
                            <th class="px-5 py-3.5 text-center font-medium">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produtos as $produto)
                            <tr class="border-b border-[#1F1F1F] align-middle">
                                <td class="px-5 py-5">
                                    <div class="flex justify-center">
                                        @if ($produto->imagem_url)
                                            <img src="{{ $produto->imagem_url }}" alt="{{ $produto->nome }}" class="h-16 w-16 rounded-lg bg-white object-contain">
                                        @else
                                            <div class="flex h-16 w-16 items-center justify-center rounded-lg bg-white/10 text-xs text-[#737373]">Sem imagem</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-5">
                                    <p class="font-semibold text-white">{{ $produto->nome }}</p>
                                    <p class="mt-1 text-xs text-[#8E8E8E]">ID #{{ $produto->id }}</p>
                                </td>
                                <td class="px-5 py-5 text-sm text-[#E5E5E5]">
                                    <p>{{ $produto->user?->name ?? 'Conta removida' }}</p>
                                    <p class="mt-1 text-xs uppercase text-[#8E8E8E]">{{ $produto->user?->tipo ?? '—' }}</p>
                                </td>
                                <td class="px-5 py-5 text-center text-sm font-semibold text-white">{{ $produto->curtidas }}</td>
                                <td class="px-5 py-5 text-center text-sm font-semibold text-white">{{ $produto->visualizacoes }}</td>
                                <td class="px-5 py-5 text-center">
                                    <span class="inline-flex min-w-[48px] justify-center rounded-full px-3 py-1 text-xs font-bold {{ $produto->denuncias_count >= 20 ? 'bg-[#7f1d1d] text-[#fecaca]' : 'bg-[#262626] text-white' }}">
                                        {{ $produto->denuncias_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-5 text-sm">
                                    @if ($produto->foiRemovidoPorDenuncias())
                                        <span class="inline-flex rounded-full bg-[#7f1d1d] px-3 py-1 text-xs font-semibold text-[#fecaca]">Removido por denúncias</span>
                                    @elseif (! $produto->ativo)
                                        <span class="inline-flex rounded-full bg-[#3A2020] px-3 py-1 text-xs font-semibold text-[#F5A8A8]">Inativo</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#2E6B24] px-3 py-1 text-xs font-semibold text-[#D9F99D]">Ativo</span>
                                    @endif
                                </td>
                                <td class="px-5 py-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('produto.show', $produto) }}" target="_blank"
                                           class="rounded border border-[#666666] px-3 py-1.5 text-xs text-white transition hover:bg-white/10">Visualizar</a>
                                        <button type="button"
                                                class="rounded bg-[#F8B4B4] px-3 py-1.5 text-xs text-[#991B1B] transition hover:bg-[#F5A8A8]"
                                                @click="excluir = { id: {{ $produto->id }}, nome: @js($produto->nome) }">Excluir</button>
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

            <div class="mt-4 shrink-0">
                {{ $produtos->links() }}
            </div>
        </section>

        <div x-show="excluir" x-transition.opacity style="display:none" @click.self="excluir = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4">
            <div class="w-full max-w-md rounded-xl border border-white/20 bg-black p-6 sm:p-8">
                <form method="POST" :action="'{{ url('admin/fiscalizacao/produtos') }}/' + (excluir ? excluir.id : '')">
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
