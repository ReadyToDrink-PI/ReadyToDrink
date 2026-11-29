<x-app-layout forcar-escuro>
    <div class="flex min-h-screen flex-col bg-[#121212] px-4 py-6 text-white sm:px-6 lg:h-screen lg:overflow-hidden lg:py-4"
         x-data="{ excluir: null }" @keydown.escape.window="excluir = null">

        {{-- BARRA SUPERIOR --}}
        <header class="mx-auto flex w-full max-w-[1600px] shrink-0 flex-wrap items-center justify-between gap-5 rounded-xl bg-black px-6 py-3 sm:px-8">
            <a href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="logo-tema h-10 w-auto object-contain">
            </a>

            <nav class="order-3 flex w-full items-center justify-center gap-10 border-t border-white/10 pt-4 font-cinzel text-xs uppercase tracking-widest sm:order-none sm:w-auto sm:border-0 sm:pt-0"
                 aria-label="Menu do administrador">
                @foreach ([
                    ['Início', 'admin.dashboard'],
                    ['Pedidos', 'admin.pedidos.index'],
                    ['Estoque', 'admin.produtos.index'],
                ] as [$texto, $rota])
                    <a href="{{ route($rota) }}"
                       class="border-b-2 pb-1 {{ request()->routeIs($rota) ? 'border-[#A61C1C]' : 'border-[#333333] hover:border-white/50' }}">{{ $texto }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-4">
                <a href="{{ route('admin.pedidos.index') }}" aria-label="Notificações" class="relative">
                    <svg class="h-6 w-6 text-[#8E8E8E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0" />
                    </svg>
                    <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-[#A61C1C] ring-2 ring-black"></span>
                </a>

                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#A61C1C] font-cinzel text-sm font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>

                <a href="{{ route('profile.edit') }}" aria-label="Abrir perfil" class="text-[#8E8E8E] hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                    </svg>
                </a>
            </div>
        </header>

        {{-- CABEÇALHO DA PÁGINA --}}
        <div class="mx-auto mt-8 mb-6 w-full max-w-[1600px] shrink-0 text-left">
            <h1 class="font-cinzel text-[34px] font-bold uppercase leading-none">Produtos</h1>
            <p class="mt-2 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">Cadastre e edite o estoque</p>
            <div class="mt-2 inline-block min-w-[260px] border-b-[1.5px] border-[#A61C1C]"></div>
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
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="border-y border-[#262626] font-cinzel text-xs uppercase tracking-wider text-[#B3B3B3]">
                        <tr>
                            <th class="w-24 px-7 py-3.5 text-center font-medium">Produto</th>
                            <th class="px-7 py-3.5 font-medium">Nome</th>
                            <th class="px-7 py-3.5 font-medium">Categoria</th>
                            <th class="px-7 py-3.5 font-medium">Valor</th>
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
                                                 class="h-12 w-12 rounded-lg bg-white object-contain">
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-white text-[9px] text-[#737373]">—</div>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-7 py-6 align-middle">
                                    <p class="text-sm text-white">{{ $p->nome }}</p>
                                    @if ($p->descricao)
                                        <p class="mt-1 max-w-[320px] text-[10px] leading-[1.3] text-[#737373]">{{ $p->descricao }}</p>
                                    @endif
                                </td>

                                <td class="px-7 py-6 align-middle text-xs text-[#E5E5E5]">
                                    {{ $p->categoria?->nome ?? '—' }}
                                </td>

                                <td class="px-7 py-6 align-middle text-[13px] whitespace-nowrap text-white">
                                    {{ $p->preco_formatado }}
                                </td>

                                <td class="px-7 py-6 align-middle">
                                    <span class="inline-block rounded px-[18px] py-1 text-[11px] {{ $p->ativo ? 'bg-[#2E6B24] text-[#D9F99D]' : 'bg-[#3A2020] text-[#F5A8A8]' }}">
                                        {{ $p->ativo ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>

                                <td class="px-7 py-6 align-middle">
                                    <div class="flex items-center justify-center gap-2.5">
                                        <a href="{{ route('admin.produtos.edit', $p) }}"
                                           class="rounded border border-[#666666] bg-transparent px-4 py-1 text-[11px] text-white transition hover:bg-white/10">Editar</a>
                                        <button type="button"
                                                class="rounded bg-[#F8B4B4] px-4 py-1 text-[11px] text-[#991B1B] transition hover:bg-[#F5A8A8]"
                                                @click="excluir = { id: {{ $p->id }}, nome: @js($p->nome) }">Excluir</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-7 py-10 text-center text-sm text-[#8E8E8E]">Nenhum produto encontrado.</td>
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
