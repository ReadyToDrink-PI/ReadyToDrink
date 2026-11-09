<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="font-cinzel-deco text-3xl uppercase text-center">Visão geral</h1>

            {{-- Filtro de período --}}
            <div class="flex gap-2 text-xs">
                @foreach (['semana' => 'Semana', 'mes' => 'Mês', 'ano' => 'Ano'] as $chave => $nome)
                    <a href="{{ route('admin.dashboard', ['periodo' => $chave]) }}"
                       class="{{ $periodo === $chave ? 'btn-vermelho px-4 py-1.5' : 'btn-contorno px-4 py-1.5' }}">{{ $nome }}</a>
                @endforeach
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">

        {{-- Números --}}
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Pedidos', $totalPedidos, 'no período'],
                ['Vendas', 'R$ ' . number_format($vendas, 2, ',', '.'), 'no período'],
                ['Clientes', $clientes, 'cadastrados'],
                ['Produtos', $publicados, 'publicados'],
            ] as [$titulo, $valor, $legenda])
                <div class="rounded-2xl border border-branco/30 p-4">
                    <p class="font-cinzel text-xs uppercase tracking-wider text-branco/70">{{ $titulo }}</p>
                    <p class="mt-1 font-cinzel text-2xl font-bold">{{ $valor }}</p>
                    <p class="mt-1 text-xs text-branco/60">{{ $legenda }}</p>
                </div>
            @endforeach
        </div>

        {{-- Aviso de pedidos novos --}}
        @if ($novos > 0)
            <a href="{{ route('admin.pedidos.index', ['status' => 'pendente']) }}"
               class="block rounded-2xl border border-vermelho px-4 py-3 text-sm hover:bg-vermelho hover:text-white">
                Você tem <strong>{{ $novos }}</strong> {{ $novos == 1 ? 'pedido pendente' : 'pedidos pendentes' }} aguardando confirmação. Ver agora →
            </a>
        @endif

        {{-- Top produtos --}}
        <div class="cartao">
            <h2 class="titulo-cartao">Top produtos</h2>

            @php $maior = $top->max('vendidos') ?: 1; @endphp

            <ul class="mt-4 space-y-4">
                @forelse ($top as $i => $item)
                    <li>
                        <div class="flex justify-between text-sm">
                            <span>{{ $i + 1 }}. {{ $item->nome }}</span>
                            <span class="text-branco/70">{{ $item->vendidos }} un.</span>
                        </div>
                        <div class="mt-1 h-2 rounded-full bg-branco/10">
                            <div class="h-2 rounded-full bg-vermelho" style="width:{{ round($item->vendidos / $maior * 100) }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-branco/60">Nenhuma venda neste período.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>