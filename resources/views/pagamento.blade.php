@php
// Formata dinheiro: 20 -> "R$ 20,00"
$moeda = fn ($valor) => 'R$ ' . number_format((float) $valor, 2, ',', '.');

// Textos de cada forma de pagamento
$descricoes = [
'pix' => 'Pagamento na hora, pelo código Pix.',
'cartao_entrega' => 'Você paga com cartão quando receber o pedido.',
'dinheiro' => 'Você paga em dinheiro quando receber o pedido.',
];
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl px-4 py-6">

        <div class="mb-5 border border-branco/40 text-center">
            <h1 class="p-2 text-xl font-bold">Pagamento</h1>
        </div>

        {{-- x-data: metodo = opção escolhida; copiado = aviso do botão "Copiar" --}}
        <form method="POST" action="{{ route('payment.confirm') }}" class="space-y-6"
            x-data="{ metodo: '{{ old('metodo', 'pix') }}', copiado: false }">
            @csrf

            {{-- ===== Resumo do pedido ===== --}}
            <section class="cartao">
                <h2 class="titulo-cartao">Resumo do pedido</h2>

                <ul class="mt-4 divide-y divide-branco/10 text-sm">
                    @foreach ($itens as $item)
                    <li class="flex items-center justify-between gap-3 py-2">
                        <span>{{ $item->quantidade }}x {{ $item->produto->nome }}</span>
                        <span>{{ $moeda($item->produto->preco * $item->quantidade) }}</span>
                    </li>
                    @endforeach
                </ul>

                <div class="mt-4 space-y-1 border-t border-dashed border-branco/40 pt-4 text-sm">
                    <div class="flex justify-between"><span>Sub.total</span><span>{{ $moeda($subtotal) }}</span></div>
                    <div class="flex justify-between"><span>Frete</span><span>{{ $frete > 0 ? $moeda($frete) : 'Grátis' }}</span></div>
                    @if ($desconto > 0)
                    <div class="flex justify-between"><span>Cupom {{ $cupom }}</span><span>- {{ $moeda($desconto) }}</span></div>
                    @endif
                    <div class="flex justify-between pt-2 text-lg font-semibold"><span>Total</span><span>{{ $moeda($total) }}</span></div>
                </div>

                <div class="mt-4 border-t border-dashed border-branco/40 pt-4 text-sm">
                    <p class="rotulo">Entrega em</p>
                    <p class="text-branco/80 flex items-center gap-2">
                        <img src="{{ asset('img/localizacao.png') }}"
                            class="w-4 h-4 object-contain"
                            alt="Localização">
                        {{ $entrega }}
                    </p>
                    <a href="{{ route('cart') }}" class="link-claro mt-1 inline-block text-xs">Alterar no carrinho</a>
                </div>
            </section>

            {{-- ===== Forma de pagamento ===== --}}
            <section class="cartao">
                <h2 class="titulo-cartao">Forma de pagamento</h2>

                <div class="mt-4 space-y-3">
                    @foreach (\App\Models\Pedido::PAGAMENTOS as $valor => $nome)
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-branco/30 p-4 transition has-[:checked]:border-vermelho has-[:checked]:bg-vermelho/10">
                        <input type="radio" name="metodo" value="{{ $valor }}" x-model="metodo"
                            class="mt-1 border-branco bg-preto text-vermelho focus:ring-vermelho">
                        <span>
                            <span class="block font-cinzel font-bold">{{ $nome }}</span>
                            <span class="block text-xs text-branco/60">{{ $descricoes[$valor] }}</span>
                        </span>
                    </label>
                    @endforeach
                </div>

                @error('metodo')
                <p class="erro">{{ $message }}</p>
                @enderror

                {{-- Caixa do Pix (aparece só quando o Pix está escolhido) --}}
                <div x-show="metodo === 'pix'" x-transition style="display:none" class="mt-5 rounded-lg border border-dashed border-branco/40 p-4">
                    <p class="rotulo">Código Pix (copia e cola)</p>

                    <div class="flex flex-col gap-2 sm:flex-row">
                        <input type="text" readonly value="{{ $pixCodigo }}" aria-label="Código Pix"
                            class="campo flex-1 text-xs normal-case">

                        <button type="button" class="btn-contorno"
                            @click="navigator.clipboard.writeText('{{ $pixCodigo }}'); copiado = true; setTimeout(() => copiado = false, 2000)">
                            <span x-show="! copiado">Copiar</span>
                            <span x-show="copiado" style="display:none">Copiado!</span>
                        </button>
                    </div>

                    <p class="mt-3 text-xs text-yellow-500">
                        este código é de teste e nenhum pagamento real é feito.
                    </p>
                </div>
            </section>

            <div class="flex flex-col gap-2">
                <button type="submit"
                    class="min-h-14 w-full border border-branco/30 bg-neutral-300 text-xl font-bold text-black transition hover:bg-white">Confirmar pedido</button>

                <a href="{{ route('cart') }}"
                    class="flex min-h-9 items-center justify-center border border-branco/40 text-[11px] transition hover:bg-branco/10">Voltar ao carrinho</a>
            </div>
        </form>
    </div>
</x-app-layout>