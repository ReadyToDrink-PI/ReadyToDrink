{{-- Etiqueta colorida do status do pedido. Uso: <x-status-pedido :status="$pedido->status" /> --}}
@props(['status'])

@php
    $cores = [
        'pendente'   => 'border-yellow-500 text-yellow-500',
        'recebido'   => 'border-sky-500 text-sky-500',
        'preparando' => 'border-orange-500 text-orange-500',
        'pronto'     => 'border-violet-500 text-violet-500',
        'entregue'   => 'border-green-600 text-green-600',
        'cancelado'  => 'border-red-500 text-red-500',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'selo ' . ($cores[$status] ?? '')]) }}>
    {{ \App\Models\Pedido::STATUS[$status] ?? $status }}
</span>