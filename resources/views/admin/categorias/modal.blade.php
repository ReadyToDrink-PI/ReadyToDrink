{{-- Modal aninhado: abre por cima do formulário de produto sem perder o que já foi digitado --}}
<div x-show="tagsAbertas" x-transition.opacity style="display:none"
     @click.self="tagsAbertas = false"
     class="fixed inset-0 z-[60] overflow-y-auto bg-black/80 p-4 backdrop-blur-sm">

    <div class="modal-produto mx-auto my-8 w-full max-w-3xl"
         x-data="{
             categorias: @js($categorias->map(fn ($c) => ['id' => $c->id, 'nome' => $c->nome])->values()),
             tags: @js($tags->map(fn ($t) => ['id' => $t->id, 'nome' => $t->nome])->values()),
             novaCategoria: '',
             novaTag: '',
             erroCategoria: '',
             erroTag: '',
             async adicionarCategoria() {
                 this.erroCategoria = '';
                 const resposta = await fetch('{{ route('admin.categorias.store') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept': 'application/json'
                     },
                     body: JSON.stringify({ nome: this.novaCategoria })
                 });
                 if (resposta.status === 422) {
                     const dados = await resposta.json();
                     this.erroCategoria = dados.errors?.nome?.[0]
                         ?? dados.errors?.categoria?.nome?.[0]
                         ?? 'Não foi possível adicionar.';
                     return;
                 }
                 if (! resposta.ok) {
                     this.erroCategoria = 'Não foi possível adicionar.';
                     return;
                 }
                 const categoria = await resposta.json();
                 this.categorias.push({ id: categoria.id, nome: categoria.nome });
                 this.adicionarCategoriaAoFormulario(categoria);
                 this.novaCategoria = '';
             },
             adicionarCategoriaAoFormulario(categoria) {
                 const select = document.getElementById('categoria_id');
                 if (! select) {
                     return;
                 }
                 const existente = Array.from(select.options)
                     .find((item) => item.value === String(categoria.id));
                 if (existente) {
                     select.value = String(categoria.id);
                     return;
                 }
                 const option = document.createElement('option');
                 option.value = String(categoria.id);
                 option.textContent = categoria.nome;
                 select.appendChild(option);
                 select.value = String(categoria.id);
             },
             async adicionarTag() {
                 this.erroTag = '';
                 const resposta = await fetch('{{ route('admin.tags.store') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept': 'application/json'
                     },
                     body: JSON.stringify({ nome: this.novaTag })
                 });
                 if (resposta.status === 422) {
                     const dados = await resposta.json();
                     this.erroTag = dados.errors?.nome?.[0]
                         ?? dados.errors?.tag?.nome?.[0]
                         ?? 'Não foi possível adicionar.';
                     return;
                 }
                 if (! resposta.ok) {
                     this.erroTag = 'Não foi possível adicionar.';
                     return;
                 }
                 const tag = await resposta.json();
                 this.tags.push({ id: tag.id, nome: tag.nome });
                 this.adicionarTagAoFormulario(tag);
                 this.novaTag = '';
             },
             adicionarTagAoFormulario(tag) {
                 const lista = document.getElementById('tags-list');
                 if (! lista) {
                     return;
                 }
                 const vazio = document.getElementById('tags-vazio');
                 if (vazio) {
                     vazio.remove();
                 }
                 const existente = Array.from(lista.querySelectorAll('input'))
                     .find((item) => item.name === 'tags[]' && item.value === String(tag.id));
                 if (existente) {
                     existente.checked = true;
                     return;
                 }
                 const label = document.createElement('label');
                 label.className = 'flex cursor-pointer items-center gap-2 rounded-full border border-branco/40 px-3 py-1 text-xs';
                 const checkbox = document.createElement('input');
                 checkbox.type = 'checkbox';
                 checkbox.name = 'tags[]';
                 checkbox.value = String(tag.id);
                 checkbox.checked = true;
                 checkbox.className = 'h-4 w-4 rounded border-branco bg-preto text-vermelho focus:ring-vermelho';
                 label.appendChild(checkbox);
                 label.appendChild(document.createTextNode(' ' + tag.nome));
                 lista.appendChild(label);
             }
         }">

        <div class="flex items-start justify-between gap-4 border-b border-[#A61C1C]/40 px-6 py-4 sm:px-8">
            <div>
                <h2 class="flex items-center gap-2 font-cinzel text-lg font-bold uppercase tracking-wider text-white">
                    <span class="inline-block h-4 w-1 rounded-sm bg-[#A61C1C]" aria-hidden="true"></span>
                    Categorias e tags
                </h2>
                <p class="mt-1 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">
                    Cadastre e volte ao produto sem perder os dados
                </p>
            </div>

            <button type="button" @click="tagsAbertas = false" aria-label="Voltar ao produto"
                    class="rounded-lg border border-white/20 px-3 py-1.5 font-cinzel text-[11px] uppercase tracking-wider text-white transition hover:bg-white/10">
                &larr; Voltar ao produto
            </button>
        </div>

        <div class="grid gap-4 px-6 py-5 sm:grid-cols-2 sm:px-8">
            <section class="rounded-lg border border-white/10 bg-[#2A2A2A] p-5">
                <h3 class="font-cinzel text-sm font-bold uppercase tracking-wider text-white">Categorias</h3>

                <form class="mt-4 flex gap-2" @submit.prevent="adicionarCategoria()">
                    <input type="text" x-model="novaCategoria" placeholder="Nova categoria" class="campo" required>
                    <button type="submit" class="btn-vermelho shrink-0 px-4 py-2">Adicionar</button>
                </form>
                <p x-show="erroCategoria" x-text="erroCategoria" class="erro" style="display:none"></p>

                <ul class="mt-4 divide-y divide-white/10">
                    <template x-for="c in categorias" :key="c.id">
                        <li class="py-2 text-sm text-[#E5E5E5]" x-text="c.nome"></li>
                    </template>
                </ul>
            </section>

            <section class="rounded-lg border border-white/10 bg-[#2A2A2A] p-5">
                <h3 class="font-cinzel text-sm font-bold uppercase tracking-wider text-white">Tags</h3>

                <form class="mt-4 flex gap-2" @submit.prevent="adicionarTag()">
                    <input type="text" x-model="novaTag" placeholder="Nova tag" maxlength="30" class="campo" required>
                    <button type="submit" class="btn-vermelho shrink-0 px-4 py-2">Adicionar</button>
                </form>
                <p x-show="erroTag" x-text="erroTag" class="erro" style="display:none"></p>

                <ul class="mt-4 divide-y divide-white/10">
                    <template x-for="t in tags" :key="t.id">
                        <li class="py-2 text-sm text-[#E5E5E5]" x-text="t.nome"></li>
                    </template>
                </ul>
            </section>
        </div>
    </div>
</div>
