<x-app-layout forcar-escuro>
    {{-- Valores vêm do controller: começam em zero e passam a refletir as vendas automaticamente. --}}
    @php
        $resumo = [
            [
                'cor' => '#F59E0B',
                'valor' => 'R$ '.number_format($vendas, 0, ',', '.'),
                'legenda' => 'Total de Vendas',
                'icone' => '<svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.5 20 7v10l-8 4.5L4 17V7l8-4.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m8.5 14 2.5-3 2 2 2.5-4"/></svg>',
            ],
            [
                'cor' => '#5EEAD4',
                'valor' => $totalPedidos,
                'legenda' => 'Total de Pedidos',
                'icone' => '<svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M14 3v1.5h2A2.5 2.5 0 0 1 18.5 7v12A2.5 2.5 0 0 1 16 21.5H8A2.5 2.5 0 0 1 5.5 19V7A2.5 2.5 0 0 1 8 4.5h2V3h4Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m13 9-3 4h2l-1 3 3-4h-2l1-3Z"/></svg>',
            ],
            [
                'cor' => '#F472B6',
                'valor' => $faltando,
                'legenda' => 'Produtos faltando',
                'icone' => '<svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l-1 12H6L5 8Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 8V6a3 3 0 0 1 6 0v2m-3 3v5m0 0-2-2m2 2 2-2"/></svg>',
            ],
            [
                'cor' => '#38BDF8',
                'valor' => $novosClientes,
                'legenda' => 'Novos Cliente',
                'icone' => '<svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="10" cy="8" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 20c0-3 2.7-5 6-5s6 2 6 5m2-12v6m3-3h-6"/></svg>',
            ],
        ];

        $coresTopo = ['#F59E0B', '#5EEAD4', '#38BDF8', '#F9A8D4'];
        $maiorVendido = $top->max('vendidos') ?: 1;
        $totalVendido = $top->sum('vendidos') ?: 1;
    @endphp

    <div class="flex min-h-screen flex-col bg-[#121212] px-4 py-6 text-white sm:px-6 lg:h-screen lg:overflow-hidden lg:py-4">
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
                       class="border-b-2 pb-1 {{ request()->routeIs($rota) ? 'border-[#A61C1C]' : 'border-transparent hover:border-white/50' }}">{{ $texto }}</a>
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

                <a href="{{ route('profile.edit') }}" aria-label="Configurações" class="text-[#8E8E8E] hover:text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="12" cy="12" r="3" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6V21h-4v-.1a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.6-1H3v-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.6V3h4v.1a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1H21v4h-.1a1.7 1.7 0 0 0-1.5 1Z" />
                    </svg>
                </a>

                <a href="{{ route('profile.edit') }}" aria-label="Abrir perfil" class="text-[#8E8E8E] hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                    </svg>
                </a>
            </div>
        </header>

        {{-- CORPO EM DUAS COLUNAS --}}
        <div class="mx-auto mt-4 grid w-full max-w-[1600px] gap-4 lg:min-h-0 lg:flex-1 lg:grid-cols-[220px_minmax(0,1fr)] lg:overflow-hidden">
            {{-- COLUNA ESQUERDA --}}
            <aside class="rounded-xl bg-black p-4 lg:flex lg:min-h-0 lg:flex-col">
                <div class="text-center">
                    <h2 class="font-cinzel text-sm font-bold uppercase">Vendas de Atual</h2>
                    <p class="mt-0.5 text-[10px] text-[#8E8E8E]">Resumo de Vendas</p>
                </div>

                <div class="mt-3 flex flex-1 flex-col gap-3">
                    @foreach ($resumo as $card)
                        <div class="flex flex-1 flex-col justify-center rounded-xl bg-[#181818] p-3 text-center">
                            <div class="flex justify-center [&>svg]:h-5 [&>svg]:w-5" style="color: {{ $card['cor'] }}">
                                {!! $card['icone'] !!}
                            </div>
                            <p class="mt-1.5 font-cinzel text-xl font-bold">{{ $card['valor'] }}</p>
                            <p class="mt-0.5 text-[10px] text-[#8E8E8E]">{{ $card['legenda'] }}</p>
                        </div>
                    @endforeach
                </div>
            </aside>

            {{-- COLUNA DIREITA --}}
            <div class="flex flex-col gap-4 lg:h-full lg:min-h-0 lg:overflow-y-auto">
                {{-- VISÃO GERAL DE DESEMPENHO --}}
                <section class="shrink-0 rounded-xl bg-black p-5">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider">Visão geral de desempenho</h2>

                        <div class="flex items-center gap-2 rounded-md border border-[#444] p-1">
                            <svg class="h-4 w-4 text-[#8E8E8E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path stroke-linecap="round" d="M8 3v4m8-4v4M3 10h18" />
                            </svg>
                            @foreach (['semana' => 'Semana', 'mes' => 'Mês', 'ano' => 'Ano'] as $chave => $nome)
                                <a href="{{ route('admin.dashboard', ['periodo' => $chave]) }}"
                                   class="rounded px-3 py-1 font-cinzel text-xs uppercase {{ $periodo === $chave ? 'bg-[#A61C1C] text-white' : 'text-white hover:bg-white/10' }}">{{ $nome }}</a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        @php
                            $cardsDesempenho = [
                                ['TODOS OS CLIENTES', $clientes],
                                ['PEDIDOS', $totalPedidos],
                                ['VENDAS', 'R$ '.number_format($vendas, 2, ',', '.')],
                                ['GASTOS', 'R$ '.number_format($gastos, 2, ',', '.')],
                            ];
                        @endphp
                        @foreach ($cardsDesempenho as [$rotulo, $valor])
                            <div class="rounded-lg border border-[#555] p-4">
                                <p class="font-cinzel text-xs uppercase tracking-wider">{{ $rotulo }}</p>
                                <p class="mt-2 inline-block border-b-2 border-[#A61C1C] font-cinzel text-2xl font-bold">{{ $valor }}</p>
                                <p class="mt-3 text-[10px] uppercase tracking-wider text-[#8E8E8E]">Ultimos 30 dias</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- TOP PRODUTOS --}}
                <section class="flex min-h-0 flex-1 flex-col rounded-xl bg-black p-5">
                    <h2 class="shrink-0 text-base font-bold">Top Produtos</h2>

                    <div class="mt-4 min-h-0 flex-1 overflow-x-auto lg:overflow-y-auto">
                        <table class="h-full w-full min-w-[640px] border-collapse text-left">
                            <thead>
                                <tr class="border-b border-[#1F1F1F] text-xs uppercase tracking-wider text-[#8E8E8E]">
                                    <th class="w-10 py-3 font-medium">#</th>
                                    <th class="py-3 font-medium">Nome</th>
                                    <th class="w-2/5 py-3 font-medium">Popular</th>
                                    <th class="w-24 py-3 text-right font-medium">Venda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($top as $i => $item)
                                    @php
                                        $cor = $coresTopo[$i % count($coresTopo)];
                                        $popular = round($item->vendidos / $maiorVendido * 100);
                                        $venda = round($item->vendidos / $totalVendido * 100);
                                    @endphp
                                    <tr class="border-b border-[#1F1F1F]">
                                        <td class="py-2.5 text-sm text-[#8E8E8E]">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td class="py-2.5 text-sm">{{ $item->nome }}</td>
                                        <td class="py-2.5">
                                            <div class="h-1.5 w-full rounded-full bg-[#262626]">
                                                <div class="h-1.5 rounded-full" style="width: {{ $popular }}%; background-color: {{ $cor }}"></div>
                                            </div>
                                        </td>
                                        <td class="py-2.5 text-right">
                                            <span class="inline-block rounded border px-3 py-0.5 text-xs font-semibold"
                                                  style="color: {{ $cor }}; border-color: {{ $cor }}; background-color: {{ $cor }}26">{{ $venda }}%</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="h-full py-6 text-center align-middle text-sm text-[#8E8E8E]">Nenhuma venda no período.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
