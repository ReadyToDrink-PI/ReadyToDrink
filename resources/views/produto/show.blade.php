@php
    // Fotos do produto: capa + fotos adicionais enviadas no cadastro
    $fotos = $produto->galeria_urls ?: [asset('img/placeholder.svg')];

    $empresa = $produto->estabelecimento ?: 'Ready To Drink';

    // Abas de informação
    $abas = ['descricao' => 'Descrição', 'ingredientes' => 'Ingredientes', 'localizacao' => 'Localização', 'origem' => 'Origem'];

    // Botões de filtro de nota
    $pilula = 'rounded-full border px-3 py-1 text-xs transition';
@endphp

<x-app-layout>
    @if ($exigeIdade)
        <x-verifica-idade />
    @endif

    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6" x-data="{ aba: 'descricao' }">

        <div class="mb-4 flex items-center justify-between">
            {{-- Voltar --}}
            <a href="{{ route('ecommerce') }}" aria-label="Voltar às bebidas"
               class="inline-flex h-8 w-8 items-center justify-center rounded border border-branco/40 text-lg transition hover:border-vermelho hover:text-vermelho">‹</a>

            @auth
                @if (in_array(auth()->user()->tipo, ['cliente', 'vendedor'], true) && $produto->ativo && ! $produto->foiRemovidoPorDenuncias())
                    <div x-data="{ abrirDenuncia: false }">
                        @if ($jaDenunciou)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded border border-branco/20 text-branco/40" title="Você já denunciou este produto">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V7a2 2 0 0 1 2-2h7l3 3v13M8 11h8M8 15h6" />
                                </svg>
                            </span>
                        @else
                            <button type="button" @click="abrirDenuncia = true" aria-label="Denunciar produto" title="Denunciar produto"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded border border-red-500/60 text-red-300 transition hover:bg-red-500/10">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M4.93 19h14.14c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.2 16c-.77 1.33.19 3 1.73 3Z" />
                                </svg>
                            </button>

                            <div x-show="abrirDenuncia" x-transition.opacity style="display:none" @click.self="abrirDenuncia = false" @keydown.escape.window="abrirDenuncia = false"
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">
                                <div class="w-full max-w-md rounded-xl border border-branco/20 bg-preto p-5">
                                    <h2 class="font-cinzel text-lg font-bold uppercase">Denunciar produto</h2>
                                    <p class="mt-2 text-sm text-branco/70">Informe o motivo da denúncia. Esse texto é apenas para orientação e não será salvo.</p>

                                    <form method="POST" action="{{ route('produto.denunciar', $produto) }}" class="mt-4">
                                        @csrf
                                        <label for="motivo-denuncia" class="mb-1 block text-xs uppercase tracking-wider text-branco/60">Motivo</label>
                                        <textarea id="motivo-denuncia" name="motivo" rows="4" maxlength="500" required
                                                  placeholder="Descreva o motivo da denúncia..."
                                                  class="w-full rounded-lg border border-branco/30 bg-preto px-3 py-2 text-sm text-branco placeholder:text-branco/40 focus:border-vermelho focus:outline-none focus:ring-1 focus:ring-vermelho"></textarea>

                                        <div class="mt-4 flex justify-end gap-3">
                                            <button type="button" @click="abrirDenuncia = false"
                                                    class="rounded-lg border border-branco/40 px-4 py-2 text-xs uppercase tracking-wider text-branco transition hover:bg-white/10">Cancelar</button>
                                            <button type="submit"
                                                    class="rounded-lg bg-vermelho px-4 py-2 text-xs uppercase tracking-wider text-white transition hover:bg-vermelho-escuro">Enviar denúncia</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @endauth
        </div>

        {{-- ================= TOPO: galeria + painel ================= --}}
        <div class="grid gap-6 md:grid-cols-[minmax(0,1fr)_340px]">

            {{-- Galeria --}}
            <div x-data="{ i: 0, fotos: @js($fotos) }">
                <div class="aspect-[4/3] overflow-hidden border border-branco/30 bg-neutral-600">
                    <img :src="fotos[i]" alt="{{ $produto->nome }}" class=" block h-full w-full object-contain">
                </div>

                {{-- Miniaturas e setas (só aparecem quando há mais de uma foto) --}}
                @if (count($fotos) > 1)
                    <div class="mt-3 flex items-center gap-2">
                        <button type="button" @click="i = (i - 1 + fotos.length) % fotos.length" aria-label="Foto anterior"
                                class="flex h-14 w-7 shrink-0 items-center justify-center bg-vermelho text-white transition hover:bg-vermelho-escuro">‹</button>

                        <div class="flex flex-1 gap-2 overflow-x-auto">
                            @foreach ($fotos as $indice => $foto)
                                <button type="button" @click="i = {{ $indice }}" aria-label="Ver foto {{ $indice + 1 }}"
                                        :class="i === {{ $indice }} ? 'border-vermelho' : 'border-branco/30'"
                                        class="h-14 w-24 shrink-0 overflow-hidden border-2 bg-neutral-600">
                                    <img src="{{ $foto }}" alt="" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>

                        <button type="button" @click="i = (i + 1) % fotos.length" aria-label="Próxima foto"
                                class="flex h-14 w-7 shrink-0 items-center justify-center bg-vermelho text-white transition hover:bg-vermelho-escuro">›</button>
                    </div>
                @endif
            </div>

            {{-- Painel: empresa, quantidade e compra --}}
            <aside class="flex flex-col border border-branco/40 p-5">

                @if ($produto->categoria)
                    <a href="{{ route('ecommerce', ['categories' => [$produto->categoria_id]]) }}"
                       class="w-fit font-cinzel text-[11px] uppercase tracking-wider text-vermelho hover:underline">{{ $produto->categoria->nome }}</a>
                @endif

                <h1 class="mt-1 font-cinzel text-2xl font-bold uppercase leading-tight">{{ $produto->nome }}</h1>

                {{-- Nota média (leva para as avaliações) --}}
                <a href="#avaliacoes" class="mt-1 flex w-fit items-center gap-2 text-xs text-branco/70 hover:text-branco">
                    <x-estrelas :nota="$media ?? 0" />
                    <span>{{ $media ? number_format($media, 1, ',', '') : 'Sem avaliações' }}@if ($total) ({{ $total }})@endif</span>
                </a>

                <p class="mt-3 font-cinzel text-3xl font-bold">{{ $produto->preco_formatado }}</p>

                @unless ($produto->ativo)
                    <p class="mt-3 w-fit rounded border border-yellow-500 px-3 py-1 text-xs text-yellow-500">
                        Rascunho: ainda não publicado (só você, admin, vê esta página).
                    </p>
                @endunless

                {{-- Empresa --}}
                <div class="mt-5 border-t border-branco/20 pt-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm">Empresa</p>
                            <p class="truncate text-xs uppercase text-branco/60">{{ $empresa }}</p>
                        </div>

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-branco/15 font-cinzel font-bold">
                            {{ mb_strtoupper(mb_substr($empresa, 0, 1)) }}
                        </span>
                    </div>

                    @if ($produto->descricao)
                        <p class="mt-3 text-[11px] uppercase leading-5 text-branco/70">{{ \Illuminate\Support\Str::limit($produto->descricao, 140) }}</p>
                    @endif

                    <div class="mt-3 border-l border-branco/30 pl-3 text-[11px] leading-5 text-branco/70">
                        @if ($produto->origem)
                            <p>{{ $produto->origem === 'nacional' ? '🇧🇷 Nacional' : '🌎 Internacional' }}</p>
                        @endif
                        <p>Frete grátis a partir de R$ 100,00</p>
                    </div>
                </div>

                {{-- Quantidade + compra --}}
                <div class="mt-auto pt-5">
                    @if ($produto->foiRemovidoPorDenuncias())
                        <div class="mb-3 rounded-xl border border-red-500/50 bg-red-500/10 p-4 text-center">
                            <p class="text-xs leading-5 text-red-200">Este produto foi removido da disponibilidade por excesso de denúncias.</p>
                        </div>
                    @endif

                    @auth
                        @can('update', $produto)
                            <a href="{{ route('admin.produtos.edit', $produto) }}" class="btn-contorno mb-3 block text-center">Editar produto</a>
                        @endcan

                        @if ($produto->ativo && ! $produto->foiRemovidoPorDenuncias() && auth()->user()->podeComprar())
                            <form method="POST" action="{{ route('cart.add') }}" x-data="{ qtd: 1 }">
                                @csrf
                                <input type="hidden" name="produto_id" value="{{ $produto->id }}">
                                <input type="hidden" name="quantidade" :value="qtd">

                                <div class="mb-4 flex items-center justify-between">
                                    <span class="text-xs">Quantidade</span>

                                    <div class="flex items-center border border-branco/40">
                                        <button type="button" @click="qtd = Math.max(1, qtd - 1)" aria-label="Diminuir"
                                                class="h-9 w-9 text-lg transition hover:bg-branco/10">−</button>
                                        <span class="w-10 text-center text-sm font-bold" x-text="qtd"></span>
                                        <button type="button" @click="qtd = Math.min(20, qtd + 1)" aria-label="Aumentar"
                                                class="h-9 w-9 text-lg transition hover:bg-branco/10">+</button>
                                    </div>
                                </div>

                                <div class="flex gap-2">
                                    <button type="submit" name="ir" value="ficar" aria-label="Adicionar ao carrinho"
                                            class="btn-card-icone h-11 w-12 flex items-center justify-center">
                                        <img src="{{ asset('img/carrinho.png') }}" alt="Carrinho" class="h-5 w-5 object-contain">
                                    </button>
                                    <button type="submit" name="ir" value="carrinho" class="btn-card h-11">Comprar</button>
                                </div>
                            </form>
                        @elseif (auth()->user()->isDistribuidora())
                            <div class="rounded-xl border border-vermelho/50 bg-vermelho/10 p-4 text-center">
                                <p class="text-xs leading-5 text-branco/80">
                                    Contas de distribuidora não podem realizar compras de outras distribuidoras.
                                </p>
                            </div>
                        @endif


                    @else
                        <a href="{{ route('login') }}" class="btn-vermelho block text-center">Entrar para comprar</a>
                        <p class="mt-2 text-center text-[11px] text-branco/60">Você precisa de uma conta para comprar.</p>
                    @endauth
                </div>
            </aside>
        </div>


        {{-- ================= ABAS: descrição, ingredientes, localização, origem ================= --}}
        <section class="mt-10 grid gap-6 border-y border-branco/20 py-6 md:grid-cols-[180px_1fr]">

            <ul class="flex gap-4 overflow-x-auto md:flex-col md:gap-1" role="tablist">
                @foreach ($abas as $id => $rotulo)
                    <li>
                        <button type="button" role="tab" @click="aba = '{{ $id }}'"
                                :class="aba === '{{ $id }}' ? 'border-vermelho text-branco' : 'border-transparent text-branco/50 hover:text-branco'"
                                class="whitespace-nowrap border-b-2 pb-0.5 text-sm transition">{{ $rotulo }}</button>
                    </li>
                @endforeach
            </ul>

            <div class="min-h-24 text-sm leading-7 text-branco/80">

                <div x-show="aba === 'descricao'">
                    {{ $produto->descricao ?: 'Este produto ainda não tem descrição.' }}
                </div>

                <div x-show="aba === 'ingredientes'" style="display:none">
                    @if (! empty($produto->ingredientes))
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($produto->ingredientes as $ingrediente)
                                <span class="etiqueta capitalize">{{ $ingrediente }}</span>
                            @endforeach
                        </div>
                    @else
                        <p>Ingredientes não informados.</p>
                    @endif

                    @if (! empty($produto->restricoes))
                        <p class="mb-1 mt-4 font-cinzel text-xs uppercase text-branco/60">Restrições</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($produto->restricoes as $restricao)
                                <span class="selo capitalize">{{ $restricao }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div x-show="aba === 'localizacao'" style="display:none">
                    <p>Vendido por <strong class="text-branco">{{ $empresa }}</strong>.</p>
                    <p>A entrega é feita no endereço que você informar no carrinho.</p>
                </div>

                <div x-show="aba === 'origem'" style="display:none">
                    @if ($produto->origem)
                        <p>{{ $produto->origem === 'nacional' ? '🇧🇷 Produto nacional' : '🌎 Produto internacional' }}.</p>
                    @else
                        <p>Origem não informada.</p>
                    @endif

                    @if ($produto->tags->isNotEmpty())
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($produto->tags as $tag)
                                <a href="{{ route('ecommerce', ['busca' => $tag->nome]) }}" class="etiqueta transition hover:bg-vermelho hover:text-white">#{{ $tag->nome }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>


        {{-- ================= AVALIAÇÕES ================= --}}
        <section id="avaliacoes" class="mt-12 scroll-mt-20">

            <div class="mb-5 flex items-center gap-4">
                <h2 class="font-cinzel text-3xl">Avaliações</h2>
                <div class="h-px flex-1 bg-branco/30"></div>
            </div>

            <div class="grid gap-5 md:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">

                {{-- Resumo da nota --}}
                <div class="flex flex-col items-center justify-center rounded-2xl border border-branco/30 bg-branco/5 p-6 text-center">
                    <p class="font-cinzel text-6xl font-bold">{{ $media ? number_format($media, 1, ',', '') : '—' }}</p>
                    <x-estrelas :nota="$media ?? 0" class="mt-2 text-xl" />
                    <p class="mt-2 text-xs text-branco/60">{{ number_format($total, 0, ',', '.') }} {{ $total === 1 ? 'voto' : 'votos' }}</p>

                    {{-- Filtro por nota --}}
                    <div class="mt-5 flex flex-wrap justify-center gap-2">
                        <a href="{{ route('produto.show', $produto) }}#avaliacoes"
                           class="{{ $pilula }} {{ $filtro === 0 ? 'border-vermelho bg-vermelho text-white' : 'border-branco/40 hover:border-vermelho' }}">Todas</a>

                        @foreach (range(1, 5) as $n)
                            <a href="{{ route('produto.show', ['produto' => $produto, 'nota' => $n]) }}#avaliacoes"
                               class="{{ $pilula }} {{ $filtro === $n ? 'border-vermelho bg-vermelho text-white' : 'border-branco/40 hover:border-vermelho' }}">
                                {{ $n }} ★ <span class="opacity-60">({{ $porNota[$n] ?? 0 }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Comentários + formulário --}}
                <div class="flex flex-col rounded-2xl border border-branco/30 bg-branco/5">

                    <div class="max-h-80 space-y-4 overflow-y-auto p-5">
                        @forelse ($comentarios as $c)
                            <article class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-branco/15 text-xs font-bold">
                                    {{ mb_strtoupper(mb_substr($c->user->name, 0, 1)) }}
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate text-xs font-bold">{{ \Illuminate\Support\Str::before($c->user->name, ' ') }}</p>
                                        <p class="shrink-0 text-[10px] text-branco/50">{{ $c->created_at->format('d/m/Y') }}</p>
                                    </div>

                                    <x-estrelas :nota="$c->nota" class="text-xs" />

                                    @if ($c->comentario)
                                        <p class="mt-1 break-words text-xs leading-5 text-branco/80">{{ $c->comentario }}</p>
                                    @endif

                                    @if (auth()->id() === $c->user_id || auth()->user()?->isAdmin())
                                        <form method="POST" action="{{ route('avaliacao.destroy', $c) }}" class="mt-1"
                                              onsubmit="return confirm('Remover esta avaliação?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[11px] text-branco/50 transition hover:text-vermelho">Excluir</button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <p class="py-6 text-center text-sm text-branco/60">
                                {{ $filtro ? 'Nenhuma avaliação com essa nota.' : 'Ainda não há avaliações. Seja o primeiro!' }}
                            </p>
                        @endforelse
                    </div>

                    {{-- Formulário: estrelas + comentário --}}
                    <div class="border-t border-branco/20 p-4">
                        @auth
                            @if (! auth()->user()->podeComprar())
                                <p class="text-center text-xs text-branco/60">Sua conta não tem permissão para comprar ou avaliar produtos.</p>
                            @else
                                <form method="POST" action="{{ route('produto.avaliar', $produto) }}" class="space-y-3"
                                      x-data="{ nota: {{ (int) old('nota', 0) }}, sobre: 0, enviando: false }"
                                      @submit="enviando = true">
                                    @csrf

                                    <div class="flex items-center gap-1">
                                        @foreach (range(1, 5) as $n)
                                            <button type="button" @click="nota = {{ $n }}" @mouseenter="sobre = {{ $n }}" @mouseleave="sobre = 0"
                                                    :class="(sobre || nota) >= {{ $n }} ? 'text-yellow-400' : 'text-branco/30'"
                                                    class="text-2xl leading-none transition" aria-label="{{ $n }} {{ $n === 1 ? 'estrela' : 'estrelas' }}">★</button>
                                        @endforeach

                                        <input type="hidden" name="nota" :value="nota">
                                        <span class="ml-2 text-xs text-branco/60" x-text="nota ? nota + ' de 5' : 'Escolha uma nota'"></span>
                                    </div>

                                    @error('nota', 'avaliacao') <p class="erro">{{ $message }}</p> @enderror

                                    <div class="flex items-center gap-2">
                                        <input type="text" name="comentario" maxlength="500" placeholder="Deixe um comentário"
                                               value="{{ old('comentario') }}"
                                               class="h-11 w-full rounded-full border border-branco/30 bg-preto px-4 text-sm text-branco placeholder:text-branco/50 focus:border-vermelho focus:ring-1 focus:ring-vermelho">

                                        <button type="submit" aria-label="Enviar avaliação" :disabled="enviando"
                                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-branco text-lg font-bold text-preto transition hover:bg-vermelho hover:text-white disabled:cursor-not-allowed disabled:opacity-50">↑</button>
                                    </div>

                                    @error('comentario', 'avaliacao') <p class="erro">{{ $message }}</p> @enderror
                                </form>
                            @endif
                        @else
                            <p class="text-center text-sm text-branco/70">
                                <a href="{{ route('login') }}" class="link-claro">Entre</a> para deixar a sua avaliação.
                            </p>
                        @endauth
                    </div>
                </div>
            </div>
        </section>


        {{-- ================= SEMELHANTES ================= --}}
        @if ($semelhantes->isNotEmpty())
            <section class="mt-12">
                <div class="mb-5 flex items-center gap-4">
                    <div class="h-px flex-1 bg-branco/30"></div>
                    <h2 class="font-cinzel text-3xl">Semelhantes</h2>
                </div>

                <div class="grid grid-cols-2 gap-3 border border-branco/30 p-4 md:grid-cols-4">
                    @foreach ($semelhantes as $outro)
                        <x-card-produto :produto="$outro" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>