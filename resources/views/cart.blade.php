@php
    // Formata dinheiro: 20 -> "R$ 20,00"
    $moeda = fn ($valor) => 'R$ ' . number_format((float) $valor, 2, ',', '.');
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl px-4 py-6">

        <div class="mb-5 border border-branco/40 text-center">
            <h1 class="p-2 text-xl font-bold">Check</h1>
        </div>

        @if ($itens->isEmpty())

            {{-- ===== Carrinho vazio ===== --}}
            <section class="flex min-h-56 flex-col items-center justify-center p-5 text-center">
                <h2 class="mb-3 font-cinzel text-2xl">Seu carrinho estÃ¡ vazio!</h2>
                <p class="mb-5 text-branco/60">NÃ£o hÃ¡ pedidos no carrinho.</p>
                <a href="{{ route('ecommerce') }}" class="btn-vermelho">Explorar bebidas</a>
            </section>

        @else

            {{-- ===== Itens ===== --}}
            <section class="mb-4">
                @foreach ($itens as $item)
                    @php $produto = $item->produto; @endphp

                    <article class="mb-4 border-b border-dashed border-branco/40 pb-4">
                        <div class="grid grid-cols-[40px_70px_minmax(0,1fr)] items-center gap-3 bg-neutral-200 p-2 text-black sm:grid-cols-[40px_90px_minmax(0,1fr)_auto]">

                            {{-- + quantidade - --}}
                            <div class="flex flex-col items-center gap-1">
                                <form method="POST" action="{{ route('cart.update', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantidade" value="{{ $item->quantidade + 1 }}">
                                    <button type="submit" aria-label="Aumentar quantidade"
                                            class="h-6 w-7 border border-neutral-400 bg-white text-sm leading-none transition hover:border-vermelho hover:bg-vermelho hover:text-white">+</button>
                                </form>

                                <span class="text-sm font-bold">{{ $item->quantidade }}</span>

                                <form method="POST" action="{{ route('cart.update', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="quantidade" value="{{ $item->quantidade - 1 }}">
                                    <button type="submit" aria-label="Diminuir quantidade"
                                            class="h-6 w-7 border border-neutral-400 bg-white text-sm leading-none transition hover:border-vermelho hover:bg-vermelho hover:text-white">-</button>
                                </form>
                            </div>

                            <img src="{{ $produto->imagem_url ?? asset('img/placeholder.svg') }}" alt="{{ $produto->nome }}"
                                 class="h-16 w-full bg-neutral-500 object-cover sm:h-[70px]">

                            <div class="min-w-0">
                                <h3 class="font-cinzel text-sm font-bold">{{ $produto->nome }}</h3>
                                <p class="text-[11px] text-neutral-600">{{ $produto->categoria?->nome }}</p>
                                <p class="mt-1 text-xs text-neutral-700">{{ \Illuminate\Support\Str::limit($produto->descricao, 90) }}</p>
                            </div>

                            <div class="col-span-full flex items-center justify-between gap-3 text-xs sm:col-span-1 sm:flex-col sm:items-end sm:justify-center">
                                <span>{{ $moeda($produto->preco) }} un.</span>
                                <strong class="text-base">{{ $moeda($produto->preco * $item->quantidade) }}</strong>

                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="border border-vermelho bg-white px-3 py-1 text-[11px] text-vermelho transition hover:bg-vermelho hover:text-white">Remover</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            {{-- ===== Resumo ===== --}}
            <section>

                <div class="border-b border-dashed border-branco/40 py-4">
                    <h2 class="text-lg">EndereÃ§o da entrega</h2>

                    {{-- form="finalizar": o campo pertence ao formulÃ¡rio do botÃ£o Comprar (lÃ¡ embaixo) --}}
                    <textarea name="endereco" form="finalizar" rows="2" required
                              placeholder="Rua, número, bairro, cidade e CEP"
                              class="campo mt-3 normal-case">{{ old('endereco', session('entrega', auth()->user()?->enderecoFormatado())) }}</textarea>

                    @error('endereco')
                        <p class="erro">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2 border-b border-dashed border-branco/40 py-4">
                    <div class="flex justify-between"><span>Sub.total</span><span>{{ $moeda($subtotal) }}</span></div>
                    <div class="flex justify-between"><span>Frete</span><span>{{ $frete > 0 ? $moeda($frete) : 'GrÃ¡tis' }}</span></div>
                    <div class="flex justify-between"><span>Cupons</span><span>{{ $cupom ?? '---' }}</span></div>

                    @if ($desconto > 0)
                        <div class="flex justify-between"><span>Desconto</span><span>- {{ $moeda($desconto) }}</span></div>
                    @endif
                </div>

                <form method="POST" action="{{ route('cart.coupon') }}" class="flex gap-2 border-b border-dashed border-branco/40 py-4">
                    @csrf
                    <input type="text" name="cupom" value="{{ $cupom }}" placeholder="CÃ³digo do cupom"
                           aria-label="CÃ³digo do cupom" class="campo">
                    <button type="submit" class="btn-vermelho px-5">{{ $cupom ? 'Trocar' : 'Aplicar' }}</button>
                </form>

                <div class="flex justify-between py-4 text-lg font-semibold">
                    <span>Total</span>
                    <span>{{ $moeda($total) }}</span>
                </div>
            </section>

            <form id="finalizar" method="POST" action="{{ route('cart.checkout') }}">
                @csrf
            </form>

            {{-- ===== BotÃµes ===== --}}
            <div class="flex flex-col gap-2">
                <button type="submit" form="finalizar"
                        class="min-h-14 w-full border border-branco/30 bg-neutral-300 text-xl font-bold text-black transition hover:bg-white">Comprar</button>

                <a href="{{ route('ecommerce') }}"
                   class="flex min-h-9 items-center justify-center border border-branco/40 text-[15px] transition hover:bg-branco/10">Continuar comprando</a>
            </div>

        @endif
    </div>
</x-app-layout>
