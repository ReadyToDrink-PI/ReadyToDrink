<x-app-layout forcar-escuro>
    @php
        $coresStatus = [
            'pendente'   => 'bg-[#5C5C1A] text-[#EAB308]',
            'recebido'   => 'bg-[#1E3A5C] text-[#93C5FD]',
            'preparando' => 'bg-[#5C5C1A] text-[#EAB308]',
            'pronto'     => 'bg-[#2E6B24] text-[#84CC16]',
            'entregue'   => 'bg-[#22541D] text-[#D9F99D]',
            'cancelado'  => 'bg-[#3A2020] text-[#F5A8A8]',
        ];
    @endphp

    <div class="flex min-h-screen flex-col bg-[#121212] px-4 py-6 text-white sm:px-6 lg:h-screen lg:overflow-hidden lg:py-4">
        {{-- BARRA SUPERIOR --}}
        @include('admin.header')

        {{-- CABEÇALHO DA PÁGINA --}}
        <div class="mx-auto mt-8 mb-6 w-full max-w-[1600px] shrink-0 text-left">
            <h1 class="font-cinzel text-[34px] font-bold uppercase leading-none">Pedidos</h1>
            <p class="mt-2 font-cinzel text-[15px] uppercase tracking-wider text-[#8E8E8E]">Acompanhe e atualize os pedidos</p>
            <div class="mt-2 inline-block min-w-[260px] border-b-[1.5px] border-[#A61C1C]"></div>
        </div>

        {{-- LISTA DE PEDIDOS --}}
        <section class="mx-auto flex min-h-[260px] w-full max-w-[1600px] flex-1 flex-col overflow-hidden rounded-xl bg-black p-6">
            <div class="flex shrink-0 items-center justify-between gap-4 pb-5">
                <h2 class="font-cinzel text-lg font-bold uppercase">Todos os pedidos</h2>

                <form method="GET" action="{{ route('admin.pedidos.index') }}">
                    <div class="relative">
                        <select name="status" class="appearance-none rounded-lg border border-[#666666] bg-black py-2 pl-4 pr-10 font-cinzel text-[11px] uppercase tracking-wider text-white transition hover:border-white/40"
                                onchange="this.form.submit()">
                            <option value="">Todos os status</option>
                            @foreach (\App\Models\Pedido::STATUS as $chave => $nome)
                                <option value="{{ $chave }}" @selected($status === $chave)>{{ $nome }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#B3B3B3]"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </form>
            </div>

            <div class="min-h-0 flex-1 overflow-auto">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="border-y border-[#262626] font-cinzel text-xs uppercase tracking-wider text-[#B3B3B3]">
                        <tr>
                            <th class="px-7 py-3.5 font-medium">#</th>
                            <th class="px-7 py-3.5 font-medium">Cliente</th>
                            <th class="px-7 py-3.5 font-medium">Itens</th>
                            <th class="px-7 py-3.5 font-medium">Valor</th>
                            <th class="px-7 py-3.5 font-medium">Data</th>
                            <th class="px-7 py-3.5 font-medium">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pedidos as $p)
                            <tr>
                                <td class="px-7 py-[18px] align-top text-[13px] text-[#E5E5E5]">
                                    #{{ str_pad((string) $p->id, 2, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="px-7 py-[18px] align-top">
                                    <p class="text-[13px] text-white">{{ $p->user->name }}</p>
                                    <p class="mt-0.5 text-[10px] text-[#737373]">
                                        {{ $p->user->telefone ?? $p->user->email }}
                                    </p>
                                </td>

                                <td class="px-7 py-[18px] align-top text-[13px] leading-[1.4] text-[#E5E5E5]">
                                    @foreach ($p->itens as $item)
                                        <p>{{ $item->quantidade }}x {{ $item->nome }}</p>
                                    @endforeach
                                </td>

                                <td class="px-7 py-[18px] align-top text-[13px] whitespace-nowrap text-white">
                                    {{ $p->total_formatado }}
                                </td>

                                <td class="px-7 py-[18px] align-top text-[13px] whitespace-nowrap text-[#E5E5E5]">
                                    {{ $p->created_at->format('d/m/Y - H:i') }}
                                </td>

                                <td class="px-7 py-[18px] align-top" x-data="{ editando: false }">
                                    <div class="flex items-center gap-2.5">
                                        <span class="inline-flex min-w-[96px] justify-center rounded px-3 py-1 text-[10px] font-semibold uppercase {{ $coresStatus[$p->status] ?? 'bg-[#3A2020] text-[#F5A8A8]' }}">
                                            {{ \App\Models\Pedido::STATUS[$p->status] ?? $p->status }}
                                        </span>

                                        @if (auth()->user()->isAdmin())
                                            <button type="button" @click="editando = ! editando" aria-label="Atualizar status"
                                                    class="text-[#D4D4D4] transition hover:text-white">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 5 4 4M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>

                                    @if (auth()->user()->isAdmin())
                                        <form x-show="editando" style="display:none" method="POST" action="{{ route('admin.pedidos.update', $p) }}"
                                              class="mt-2 flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="campo w-40 py-1 text-xs" onchange="this.form.submit()">
                                                @foreach (\App\Models\Pedido::STATUS as $chave => $nome)
                                                    <option value="{{ $chave }}" @selected($p->status === $chave)>{{ $nome }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit"
                                                    class="rounded border border-[#666666] px-2.5 py-1 font-cinzel text-[10px] uppercase text-white transition hover:bg-white/10">Atualizar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-7 py-10 text-center text-sm text-[#8E8E8E]">Nenhum pedido encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
