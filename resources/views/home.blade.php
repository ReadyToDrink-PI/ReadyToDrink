<x-app-layout>
    {{-- Topo --}}
    <section class="border-b border-branco/20">
        <div class="mx-auto max-w-5xl px-4 py-16 text-center sm:px-6 sm:py-24">
            <h1 class="font-cinzel-deco text-4xl uppercase sm:text-6xl">Ready to <span class="text-vermelho">Drink</span>?</h1>

            <p class="mx-auto mt-4 max-w-xl text-branco/70">
                Escolha sua bebida favorita e receba onde estiver. Para comprar, é só entrar na sua conta.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="#catalogo" class="btn-vermelho">Ver bebidas</a>
                @guest
                    <a href="{{ route('register') }}" class="btn-contorno">Criar conta</a>
                @endguest
            </div>
        </div>
    </section>

    <div id="catalogo" class="mx-auto max-w-5xl space-y-12 px-4 py-12 sm:px-6">

        {{-- Destaques --}}
        @if ($destaques->isNotEmpty())
            <section>
                <h2 class="mb-6 font-cinzel-deco text-3xl uppercase">Destaques</h2>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($destaques as $produto)
                        <x-card-produto :produto="$produto" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Uma seção por categoria --}}
        @forelse ($categorias as $categoria)
            <section>
                <h2 class="mb-6 font-cinzel-deco text-3xl uppercase">{{ $categoria->nome }}</h2>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($categoria->produtos as $produto)
                        <x-card-produto :produto="$produto" />
                    @endforeach
                </div>
            </section>
        @empty
            <p class="py-10 text-center text-branco/60">Nenhuma bebida publicada ainda. Volte em breve!</p>
        @endforelse
    </div>

    {{-- Sobre --}}
    <section class="border-t border-branco/20">
        <div class="mx-auto max-w-3xl px-4 py-14 text-center sm:px-6">
            <h2 class="font-cinzel-deco text-3xl uppercase">Sobre</h2>
            <p class="mt-4 text-branco/70">
                O Ready Drink conecta quem compra a quem vende: mais praticidade para quem compra
                e mais controle para quem vende.
            </p>
        </div>
    </section>
</x-app-layout>