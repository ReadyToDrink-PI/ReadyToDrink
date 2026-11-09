<x-app-layout>
    <x-slot name="header">
        <h1 class="font-cinzel-deco text-3xl text-center uppercase">Meus pedidos</h1>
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

                <div class="mt-3 flex justify-between text-xs text-branco/60">
                    <span>{{ $pedido->created_at->format('d/m/Y H:i') }}</span>
                    <span class="font-cinzel text-base font-bold text-branco">{{ $pedido->total_formatado }}</span>
                </div>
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