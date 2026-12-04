<x-app-layout>
    <x-slot name="header">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-3">
            <h1 class="font-cinzel-deco text-3xl uppercase">Notificações</h1>
            <button type="button" id="marcar-todas-lidas" class="rounded-lg border border-branco/40 px-4 py-2 text-xs uppercase tracking-wider text-branco transition hover:bg-white/10">
                Marcar todas como lidas
            </button>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-3 px-4 py-8 sm:px-6">
        @forelse ($notifications as $notification)
            @php($data = $notification->data ?? [])
            <article class="cartao {{ $notification->read_at ? 'opacity-80' : 'border-vermelho/60' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-cinzel font-bold">{{ $data['titulo'] ?? 'Notificação' }}</p>
                        <p class="mt-1 text-sm text-branco/80">{{ $data['mensagem'] ?? '' }}</p>
                        @if (!empty($data['pedido_id']))
                            <p class="mt-2 text-xs text-branco/60">Pedido #{{ $data['pedido_id'] }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-branco/60">{{ $notification->created_at?->format('d/m/Y H:i') }}</p>
                        @if (!empty($data['url']))
                            <a href="{{ $data['url'] }}" class="mt-2 inline-block text-xs text-vermelho underline">Ver detalhes</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="cartao text-center text-branco/70">Você não tem notificações.</div>
        @endforelse

        <x-paginacao :dados="$notifications" />
    </div>

    <script>
        document.getElementById('marcar-todas-lidas')?.addEventListener('click', async () => {
            await fetch(@js(route('notifications.read-all')), {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': @js(csrf_token()),
                    'Accept': 'application/json',
                },
            });
            window.location.reload();
        });
    </script>
</x-app-layout>
