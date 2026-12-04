<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdutoImagem extends Model
{
    protected $table = 'produto_imagens';

    protected $fillable = [
        'produto_id',
        'caminho',
        'posicao',
    ];

    protected function casts(): array
    {
        return [
            'posicao' => 'integer',
        ];
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    /** URL pública da imagem (precisa de: php artisan storage:link) */
    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->caminho);
    }
}
