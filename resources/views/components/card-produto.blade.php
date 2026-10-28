{{-- Cartão de produto da home. Uso: <x-card-produto :produto="$p" /> --}}
@props(['produto'])

<div class="flex flex-col overflow-hidden rounded-2xl border border-branco/30">
    @if ($produto->imagem_url)
        <img src="{{ $produto->imagem_url }}" alt="{{ $produto->nome }}" class="aspect-square w-full object-cover">
    @else
        <div class="flex aspect-square items-center justify-center text-xs text-branco/40">sem foto</div>
    @endif

    <div class="flex flex-1 flex-col p-4">
        <h3 class="font-cinzel font-bold uppercase">{{ $produto->nome }}</h3>

        <div class="mt-1 flex flex-wrap gap-1">
            @foreach ($produto->tags->take(3) as $tag)
                <span class="etiqueta">{{ $tag->nome }}</span>
            @endforeach
        </div>

        <p class="mt-2 line-clamp-2 text-xs text-branco/60">{{ $produto->descricao }}</p>

        <p class="mt-auto pt-3 font-cinzel text-lg font-bold">{{ $produto->preco_formatado }}</p>

        {{-- Visitante: precisa entrar. Cliente: compra. Admin: não compra. --}}
        @guest
            <a href="{{ route('login') }}" class="btn-vermelho mt-3 text-center">Entrar para comprar</a>
        @else
            @unless (auth()->user()->isAdmin())
                <form method="POST" action="{{ route('pedidos.store') }}" class="mt-3 flex gap-2">
                    @csrf
                    <input type="hidden" name="produto_id" value="{{ $produto->id }}">
                    <input type="number" name="quantidade" value="1" min="1" max="20"
                           class="campo w-20 px-2 text-center" aria-label="Quantidade">
                    <button type="submit" class="btn-vermelho flex-1 px-4">Comprar</button>
                </form>
            @endunless
        @endguest
    </div>
</div>