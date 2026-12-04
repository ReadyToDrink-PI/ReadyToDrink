<div x-data="notificacoesNav(@js(route('notifications.feed')), @js(route('notifications.read-all')), @js(csrf_token()))" x-init="carregar(); setInterval(carregar, 45000)" class="relative">
    <button type="button" @click="aberto = !aberto; if(aberto) carregar()" aria-label="Notificações" class="relative p-2 hover:text-vermelho">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0" />
        </svg>
        <span x-show="unread > 0" x-text="unread" class="absolute -right-0.5 -top-0.5 min-w-[18px] rounded-full bg-vermelho px-1 text-center text-[10px] font-bold text-white"></span>
    </button>

    <div x-show="aberto" @click.outside="aberto = false" x-transition style="display:none"
         class="absolute right-0 top-full z-50 mt-2 w-80 max-w-[90vw] rounded-xl border border-branco/20 bg-preto p-3 shadow-2xl">
        <div class="mb-2 flex items-center justify-between">
            <p class="font-cinzel text-sm uppercase">Notificações</p>
            <button type="button" @click="marcarTodas()" class="text-[11px] text-branco/70 underline">Marcar lidas</button>
        </div>

        <div class="max-h-80 space-y-2 overflow-auto">
            <template x-if="items.length === 0">
                <p class="py-4 text-center text-xs text-branco/60">Sem notificações.</p>
            </template>
            <template x-for="item in items" :key="item.id">
                <a :href="item.url" @click="marcarLida(item)" class="block rounded-lg border px-3 py-2 text-left transition hover:bg-white/5"
                   :class="item.read_at ? 'border-branco/10 opacity-75' : 'border-vermelho/40'">
                    <p class="text-xs font-semibold" x-text="item.titulo"></p>
                    <p class="mt-1 text-[11px] text-branco/70" x-text="item.mensagem"></p>
                    <p class="mt-1 text-[10px] text-branco/50" x-text="item.data"></p>
                </a>
            </template>
        </div>

        <a href="{{ route('notifications.index') }}" class="mt-3 block text-center text-xs text-vermelho underline">Ver todas</a>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        if (window.__rtdNotificacoesNavRegistered) return;
        window.__rtdNotificacoesNavRegistered = true;
        Alpine.data('notificacoesNav', (feedUrl, readAllUrl, csrf) => ({
            aberto: false,
            unread: 0,
            items: [],
            async carregar() {
                try {
                    const r = await fetch(feedUrl, { headers: { 'Accept': 'application/json' } });
                    if (!r.ok) return;
                    const data = await r.json();
                    this.unread = data.unread_count || 0;
                    this.items = data.notifications || [];
                } catch (e) {}
            },
            async marcarLida(item) {
                if (item.read_at) return;
                await fetch(`/notificacoes/${item.id}/lida`, {
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                item.read_at = new Date().toISOString();
                this.unread = Math.max(0, this.unread - 1);
            },
            async marcarTodas() {
                await fetch(readAllUrl, {
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                await this.carregar();
            },
        }));
    });
</script>
