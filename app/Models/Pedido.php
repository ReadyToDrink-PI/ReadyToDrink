<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    /** Status do pedido: valor salvo no banco => texto na tela */
    public const STATUS = [
        'recebido'   => 'Recebido',
        'preparando' => 'Preparando',
        'pronto'     => 'Pronto',
        'entregue'   => 'Entregue',
        'cancelado'  => 'Cancelado',
    ];

    protected $fillable = ['user_id', 'status', 'total'];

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
        return $this->itens->map(fn ($i) => $i->quantidade . 'x ' . $i->nome)->implode(', ');
    }

    public function getTotalFormatadoAttribute(): string
    {
        return 'R$ ' . number_format((float) $this->total, 2, ',', '.');
    }
}