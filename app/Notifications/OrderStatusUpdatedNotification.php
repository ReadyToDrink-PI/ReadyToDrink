<?php

namespace App\Notifications;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Pedido $pedido, public string $statusAnterior, public string $statusNovo) {}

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
        $statusLabel = Pedido::STATUS[$this->statusNovo] ?? $this->statusNovo;

        return [
            'tipo' => 'status_pedido',
            'pedido_id' => $this->pedido->id,
            'titulo' => 'Atualização do pedido #'.$this->pedido->id,
            'mensagem' => "Seu pedido #{$this->pedido->id} está: {$statusLabel}.",
            'status_anterior' => $this->statusAnterior,
            'status_novo' => $this->statusNovo,
            'data' => now()->toIso8601String(),
            'url' => route('pedidos.index'),
        ];
    }
}
