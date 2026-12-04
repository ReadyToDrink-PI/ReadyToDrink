<x-app-layout>
    <x-slot name="header">
        <div class="mx-auto flex max-w-3xl flex-wrap items-center justify-between gap-3">
            <h1 class="font-cinzel-deco text-3xl uppercase">Meus pedidos</h1>
            @if ($temEntregues)
                <form method="POST" action="{{ route('pedidos.limpar-entregues') }}"
                      onsubmit="return confirm('Remover todos os pedidos entregues da sua lista?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-branco/40 px-4 py-2 text-xs uppercase tracking-wider text-branco transition hover:bg-white/10">
                        Limpar entregues
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-4 px-4 py-8 sm:px-6">
        @forelse ($pedidos as $pedido)
            <div class="cartao">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="font-cinzel font-bold">Pedido #{{ $pedido->id }}</p>
                    <x-status-pedido :status="$pedido->status" />
                </div>

                @if ($pedido->status === 'pendente')
                    <p class="mt-2 text-xs text-yellow-500">Aguardando a loja confirmar o seu pedido.</p>
                @endif

                <p class="mt-3 text-sm">{{ $pedido->resumo }}</p>

                @if ($pedido->endereco)
                    <p class="mt-2 text-xs text-branco/60">📍 {{ $pedido->endereco }}</p>
                @endif

                <p class="mt-1 text-xs text-branco/60">
                    💳 {{ $pedido->pagamento_nome }} · {{ $pedido->pago ? 'Pago' : 'Pagar na entrega' }}
                </p>

                <div class="mt-3 flex items-center justify-between gap-3 text-xs text-branco/60">
                    <span>{{ $pedido->created_at->format('d/m/Y H:i') }}</span>
                    <span class="font-cinzel text-base font-bold text-branco">{{ $pedido->total_formatado }}</span>
                </div>

                @if ($pedido->status === 'entregue')
                    <form method="POST" action="{{ route('pedidos.limpar', $pedido) }}" class="mt-4"
                          onsubmit="return confirm('Remover este pedido do seu histórico?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-500/60 px-4 py-2 text-xs uppercase tracking-wider text-red-300 transition hover:bg-red-500/10">
                            Limpar pedido
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="cartao text-center">
                <p class="text-branco/70">Você ainda não fez nenhum pedido.</p>
                <a href="{{ route('ecommerce') }}" class="btn-vermelho mt-4 inline-block">Ver bebidas</a>
            </div>
        @endforelse

        <x-paginacao :dados="$pedidos" />
    </div>
</x-app-layout>