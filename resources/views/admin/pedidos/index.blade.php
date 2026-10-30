{{--
    Pedidos vistos pelo administrador.
    Recebe: $pedidos (paginado) e $status (filtro atual da URL).
    O formulário de cada linha chama admin.pedidos.update (PATCH).
--}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-cinzel-deco text-3xl uppercase">Pedidos</h1>
                <p class="mt-1 text-sm text-branco/60">Acompanhe e atualize o status de cada pedido.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-contorno">← Visão geral</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">

        {{-- Filtro por status. "Todos" limpa o parâmetro da URL. --}}
        <div class="flex flex-wrap gap-2 text-xs">
            <a href="{{ route('admin.pedidos.index') }}"
               class="{{ $status ? 'btn-contorno' : 'btn-vermelho' }} px-4 py-1.5">Todos</a>

            @foreach (\App\Models\Pedido::STATUS as $valor => $texto)
                <a href="{{ route('admin.pedidos.index', ['status' => $valor]) }}"
                   class="{{ $status === $valor ? 'btn-vermelho' : 'btn-contorno' }} px-4 py-1.5">{{ $texto }}</a>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-branco/30">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-branco/30">
                        <tr>
                            <th class="col-titulo">Pedido</th>
                            <th class="col-titulo hidden md:table-cell">Cliente</th>
                            <th class="col-titulo hidden lg:table-cell">Itens</th>
                            <th class="col-titulo">Total</th>
                            <th class="col-titulo hidden sm:table-cell">Data</th>
                            <th class="col-titulo">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pedidos as $pedido)
                            <tr class="border-t border-branco/10 align-top">
                                <td class="col-celula whitespace-nowrap font-cinzel font-bold">#{{ $pedido->id }}</td>

                                <td class="col-celula hidden md:table-cell">
                                    <p>{{ $pedido->user?->name ?? 'Cliente removido' }}</p>
                                    <p class="text-xs text-branco/60">{{ $pedido->user?->email }}</p>
                                </td>

                                <td class="col-celula hidden lg:table-cell text-branco/70">{{ $pedido->resumo }}</td>

                                <td class="col-celula whitespace-nowrap">{{ $pedido->total_formatado }}</td>

                                <td class="col-celula hidden whitespace-nowrap text-branco/60 sm:table-cell">
                                    {{ $pedido->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="col-celula">
                                    {{-- O select envia o novo status para a rota PATCH. --}}
                                    <form method="POST" action="{{ route('admin.pedidos.update', $pedido) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status" class="campo min-w-36 px-2 py-1 text-xs" aria-label="Status do pedido #{{ $pedido->id }}">
                                            @foreach (\App\Models\Pedido::STATUS as $valor => $texto)
                                                <option value="{{ $valor }}" @selected($pedido->status === $valor)>{{ $texto }}</option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="link-claro whitespace-nowrap text-xs">Atualizar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="col-celula py-10 text-center text-branco/60">
                                    Nenhum pedido encontrado para este filtro.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Componente de paginação reutilizado no admin. --}}
        <x-paginacao :dados="$pedidos" />
    </div>
</x-app-layout>
