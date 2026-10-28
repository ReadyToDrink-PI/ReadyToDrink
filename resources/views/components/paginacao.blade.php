{{-- Rodapé de paginação. Uso: <x-paginacao :dados="$produtos" /> --}}
@props(['dados'])

@if ($dados->total() > 0)
    <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
        <p class="text-branco/70">Mostrando {{ $dados->firstItem() }} a {{ $dados->lastItem() }} de {{ $dados->total() }}</p>

        <div class="flex gap-3">
            @if ($dados->previousPageUrl())
                <a href="{{ $dados->previousPageUrl() }}" class="btn-contorno">Anterior</a>
            @endif
            @if ($dados->nextPageUrl())
                <a href="{{ $dados->nextPageUrl() }}" class="btn-contorno">Próxima</a>
            @endif
        </div>
    </div>
@endif