<?php

namespace App\Notifications;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    /**
     * @param  array<int, array{nome:string,quantidade:int}>  $itens
     */
    public function __construct(public Pedido $pedido, public array $itens) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $primeiro = $this->itens[0] ?? null;
        $quantidadeTotal = collect($this->itens)->sum('quantidade');

        return [
            'tipo' => 'novo_pedido',
            'pedido_id' => $this->pedido->id,
            'titulo' => 'Novo pedido recebido',
            'mensagem' => $primeiro
                ? "{$primeiro['nome']} ({$primeiro['quantidade']} un.)".(count($this->itens) > 1 ? ' e outros itens' : '')
                : 'Você recebeu um novo pedido.',
            'produto_nome' => $primeiro['nome'] ?? null,
            'quantidade' => $quantidadeTotal,
            'itens' => $this->itens,
            'data' => $this->pedido->created_at?->toIso8601String(),
            'url' => route('admin.pedidos.index'),
        ];
    }
}
