<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'quantidade',
        'categoria_id',
        'estabelecimento',
        'origem',
        'ingredientes',
        'restricoes',
        'imagem',
        'destaque',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'quantidade' => 'integer',
            'ingredientes' => 'array',
            'restricoes' => 'array',
            'destaque' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class);
    }

    /** Só não exige idade quem estiver marcado como sem álcool (tag ou categoria). */
    public function isAlcoolica(): bool
    {
        $this->loadMissing(['categoria', 'tags']);

        $semAlcool = $this->tags->contains(
            fn ($tag): bool => Str::slug($tag->nome) === 'nao-alcoolica'
        ) || ($this->categoria && Str::slug($this->categoria->nome) === 'sem-alcool');

        return ! $semAlcool;
    }

    /** URL pública da imagem (ou null se não tiver). Precisa de: php artisan storage:link */
    public function getImagemUrlAttribute(): ?string
    {
        return $this->imagem ? asset('storage/'.$this->imagem) : null;
    }

    /** Preço para exibir: 149.9 -> "R$ 149,90" */
    public function getPrecoFormatadoAttribute(): string
    {
        return 'R$ '.number_format((float) $this->preco, 2, ',', '.');
    }

    /** Valor total em estoque deste produto: preço unitário × quantidade. */
    public function getValorTotalAttribute(): float
    {
        return (float) $this->preco * $this->quantidade;
    }

    /** Valor total em estoque formatado: 149.9 × 2 -> "R$ 299,80" */
    public function getValorTotalFormatadoAttribute(): string
    {
        return 'R$ '.number_format($this->valor_total, 2, ',', '.');
    }
}
