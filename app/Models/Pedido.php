<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    /** Status do pedido: valor salvo no banco => texto na tela. Todo pedido novo nasce "pendente". */
    public const STATUS = [
        'pendente' => 'Pendente',
        'recebido' => 'Recebido',
        'preparando' => 'Preparando',
        'pronto' => 'Pronto',
        'entregue' => 'Entregue',
        'cancelado' => 'Cancelado',
    ];

    /** Formas de pagamento: valor salvo no banco => texto na tela */
    public const PAGAMENTOS = [
        'pix' => 'Pix',
        'cartao_entrega' => 'Cartão na entrega',
        'dinheiro' => 'Dinheiro na entrega',
    ];

    protected $fillable = [
        'user_id', 'status', 'total', 'endereco', 'frete', 'desconto', 'cupom', 'pagamento', 'pago', 'oculto_cliente_em', 'oculto_distribuidora_em',
    ];

    protected function casts(): array
    {
        return [
            'pago' => 'boolean',
            'oculto_cliente_em' => 'datetime',
            'oculto_distribuidora_em' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function itens(): HasMany
    {
        return $this->hasMany(PedidoItem::class);
    }

    /** "2x Gin Bombay, 1x Red Label" */
    public function getResumoAttribute(): string
    {
        return $this->itens->map(fn ($i) => $i->quantidade.'x '.$i->nome)->implode(', ');
    }

    public function getTotalFormatadoAttribute(): string
    {
        return 'R$ '.number_format((float) $this->total, 2, ',', '.');
    }

    /** "Pix", "Cartão na entrega"... */
    public function getPagamentoNomeAttribute(): string
    {
        return self::PAGAMENTOS[$this->pagamento] ?? '—';
    }
}
