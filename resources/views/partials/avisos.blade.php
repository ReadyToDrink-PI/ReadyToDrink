{{-- Aviso flutuante (some sozinho). Mostra session('sucesso') e session('erro') --}}
@foreach (['sucesso' => 'border-branco/40', 'erro' => 'border-vermelho text-red-400'] as $tipo => $cor)
    @if (session($tipo))
        <div x-data="{ aberto: true }" x-init="setTimeout(() => aberto = false, 4500)" x-show="aberto" x-transition
             class="fixed right-4 top-20 z-50 max-w-sm rounded-xl border bg-preto px-4 py-3 text-sm text-branco shadow-xl {{ $cor }}">
            {{ session($tipo) }}
        </div>
    @endif
@endforeach