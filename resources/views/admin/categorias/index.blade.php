<x-app-layout forcar-escuro>
    @php
        $voltar = request('voltar');
        $destino = $voltar && str_starts_with($voltar, url('/')) && ! str_contains($voltar, route('admin.categorias.index'))
            ? $voltar
            : route('admin.produtos.index');
        $rotuloVolta = str_contains($destino, '/edit')
            ? 'Voltar à edição'
            : (str_contains($destino, '/create') ? 'Voltar ao cadastro' : 'Voltar aos produtos');
    @endphp

    <div class="fixed inset-0 z-50 overflow-y-auto bg-black/80 p-4 backdrop-blur-sm">
        <div class="modal-produto mx-auto my-8 w-full max-w-3xl">
            <div class="flex items-start justify-between gap-4 border-b border-[#A61C1C]/40 px-6 py-4 sm:px-8">
                <div>
                    <h1 class="flex items-center gap-2 font-cinzel text-lg font-bold uppercase tracking-wider text-white">
                        <span class="inline-block h-4 w-1 rounded-sm bg-[#A61C1C]" aria-hidden="true"></span>
                        Categorias e tags
                    </h1>
                    <p class="mt-1 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">
                        Cadastre aqui e depois escolha no formulário do produto
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ $destino }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-white/20 px-3 py-1.5 font-cinzel text-[11px] uppercase tracking-wider text-white transition hover:bg-white/10">
                        <span aria-hidden="true">&larr;</span>
                        {{ $rotuloVolta }}
                    </a>

                    <a href="{{ route('admin.produtos.index') }}" aria-label="Fechar"
                       class="rounded-lg border border-white/20 px-2.5 py-1 text-lg leading-none text-[#B3B3B3] transition hover:bg-white/10 hover:text-white">
                        &times;
                    </a>
                </div>
            </div>

            <div class="grid gap-4 px-6 py-5 sm:grid-cols-2 sm:px-8">
                {{-- ================= CATEGORIAS ================= --}}
                <section class="rounded-lg border border-white/10 bg-[#2A2A2A] p-5">
                    <h2 class="font-cinzel text-sm font-bold uppercase tracking-wider text-white">Categorias</h2>

                    <form method="POST" action="{{ route('admin.categorias.store') }}" class="mt-4 flex gap-2">
                        @csrf
                        <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Nova categoria" class="campo" required>
                        <button type="submit" class="btn-vermelho shrink-0 px-4 py-2">Adicionar</button>
                    </form>
                    @error('nome', 'categoria') <p class="erro">{{ $message }}</p> @enderror

                    <ul class="mt-4 divide-y divide-white/10">
                        @forelse ($categorias as $c)
                            <li class="flex items-center justify-between gap-3 py-2 text-sm text-[#E5E5E5]">
                                <span>{{ $c->nome }} <span class="text-xs text-[#8E8E8E]">({{ $c->produtos_count }})</span></span>

                                <form method="POST" action="{{ route('admin.categorias.destroy', $c) }}"
                                      onsubmit="return confirm('Excluir a categoria {{ addslashes($c->nome) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded border border-white/20 px-2.5 py-1 text-[11px] text-[#F5A8A8] no-underline transition hover:bg-white/10">Excluir</button>
                                </form>
                            </li>
                        @empty
                            <li class="py-4 text-center text-sm text-[#8E8E8E]">Nenhuma categoria ainda.</li>
                        @endforelse
                    </ul>
                </section>

                {{-- ================= TAGS ================= --}}
                <section class="rounded-lg border border-white/10 bg-[#2A2A2A] p-5">
                    <h2 class="font-cinzel text-sm font-bold uppercase tracking-wider text-white">Tags</h2>

                    <form method="POST" action="{{ route('admin.tags.store') }}" class="mt-4 flex gap-2">
                        @csrf
                        <input type="text" name="nome" value="{{ old('nome') }}" placeholder="Nova tag" maxlength="30" class="campo" required>
                        <button type="submit" class="btn-vermelho shrink-0 px-4 py-2">Adicionar</button>
                    </form>
                    @error('nome', 'tag') <p class="erro">{{ $message }}</p> @enderror

                    <ul class="mt-4 divide-y divide-white/10">
                        @forelse ($tags as $t)
                            <li class="flex items-center justify-between gap-3 py-2 text-sm text-[#E5E5E5]">
                                <span>{{ $t->nome }} <span class="text-xs text-[#8E8E8E]">({{ $t->produtos_count }})</span></span>

                                <form method="POST" action="{{ route('admin.tags.destroy', $t) }}"
                                      onsubmit="return confirm('Excluir a tag {{ addslashes($t->nome) }}? Ela sai de todos os produtos.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded border border-white/20 px-2.5 py-1 text-[11px] text-[#F5A8A8] no-underline transition hover:bg-white/10">Excluir</button>
                                </form>
                            </li>
                        @empty
                            <li class="py-4 text-center text-sm text-[#8E8E8E]">Nenhuma tag ainda.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
