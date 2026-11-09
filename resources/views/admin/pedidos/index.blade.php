<x-app-layout>
    <x-slot name="header">
        <h1 class="font-cinzel-deco text-3xl uppercase text-center">Pedidos</h1>
        <p class="mt-1 text-sm text-branco/60 text-center">Acompanhe e atualize o status das entregas.</p>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">

        {{-- Filtro por status (envia sozinho ao escolher) --}}
        <form method="GET" action="{{ route('admin.pedidos.index') }}" class="flex gap-3">
            <select name="status" class="campo sm:w-64" onchange="this.form.submit()">
                <option value="">Todos os status</option>
                @foreach (\App\Models\Pedido::STATUS as $chave => $nome)
                    <option value="{{ $chave }}" @selected($status === $chave)>{{ $nome }}</option>
                @endforeach
            </select>
        </form>

        <div class="overflow-hidden rounded-2xl border border-branco/30">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-branco/30">
                        <tr>
                            <th class="col-titulo">#</th>
                            <th class="col-titulo">Cliente</th>
                            <th class="col-titulo hidden md:table-cell">Itens</th>
                            <th class="col-titulo">Valor</th>
                            <th class="col-titulo hidden lg:table-cell">Data</th>
                            <th class="col-titulo">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pedidos as $p)
                            <tr class="border-t border-branco/10 {{ $p->status === 'pendente' ? 'bg-yellow-500/10' : '' }}">
                                <td class="col-celula">{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="col-celula">
                                    <p class="font-semibold">{{ $p->user->name }}</p>
                                    <p class="text-xs text-branco/60">{{ $p->user->email }}</p>
                                    @if ($p->endereco)
                                        <p class="mt-1 text-xs text-branco/60">📍 {{ $p->endereco }}</p>
                                    @endif
                                </td>
                                <td class="col-celula hidden md:table-cell">{{ $p->resumo }}</td>
                                <td class="col-celula whitespace-nowrap">
                                    <p>{{ $p->total_formatado }}</p>
                                    <p class="text-xs text-branco/60">{{ $p->pagamento_nome }} · {{ $p->pago ? 'Pago' : 'A pagar' }}</p>
                                </td>
                                <td class="col-celula hidden whitespace-nowrap lg:table-cell">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                <td class="col-celula">
                                    {{-- Trocar o select já salva o novo status --}}
                                    <x-status-pedido :status="$p->status" class="mb-1" />
                                    <form method="POST" action="{{ route('admin.pedidos.update', $p) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="campo w-36 py-1 text-xs" onchange="this.form.submit()">
                                            @foreach (\App\Models\Pedido::STATUS as $chave => $nome)
                                                <option value="{{ $chave }}" @selected($p->status === $chave)>{{ $nome }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="col-celula py-10 text-center text-branco/60">Nenhum pedido encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-paginacao :dados="$pedidos" />
    </div>
</x-app-layout>