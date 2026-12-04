<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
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
        'oficial',
        'visualizacoes',
        'curtidas',
        'removido_por_denuncias_em',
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
            'oficial' => 'boolean',
            'visualizacoes' => 'integer',
            'curtidas' => 'integer',
            'removido_por_denuncias_em' => 'datetime',
        ];
    }

    /** Usuário que cadastrou o produto (ADM, distribuidora ou vendedor). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Selos exibidos no canto do card, definidos pelas tags e pela categoria.
     *
     * @return array<int, array{imagem: string, titulo: string}>
     */
    public function getSelosAttribute(): array
    {
        $this->loadMissing(['categoria', 'tags']);

        $tags = $this->tags
            ->pluck('nome')
            ->map(fn (string $nome): string => Str::ascii(mb_strtolower($nome)));

        $categoria = Str::ascii(mb_strtolower((string) $this->categoria?->nome));

        $temTag = fn (array $termos): bool => $tags->contains(
            fn (string $tag): bool => Str::contains($tag, $termos)
        );

        $selos = [];

        if (
            $this->oficial
            || $temTag(['oficial', 'oficiais', 'verificad'])
            || Str::contains($categoria, ['oficial', 'verificad'])
        ) {
            $selos[] = [
                'imagem' => 'img/selos/selos-drinks/verificado_banner.svg',
                'titulo' => 'Bebida Oficial',
            ];
        }

        if ($temTag(['distribuidor']) || Str::contains($categoria, ['distribuidor'])) {
            $selos[] = [
                'imagem' => 'img/selos/selos-drinks/Distribuidora_banner.svg',
                'titulo' => 'Distribuidora',
            ];
        }

        if (
            $temTag(['nao alcoolic', 'sem alcool', 'zero alcool'])
            || Str::contains($categoria, ['nao alcoolic', 'sem alcool', 'zero alcool'])
        ) {
            $selos[] = [
                'imagem' => 'img/selos/selos-drinks/naoalcoolicas_banner.svg',
                'titulo' => 'Não Alcoólica',
            ];
        }

        return $selos;
    }

    /** Fotos adicionais enviadas no cadastro (a capa fica em produtos.imagem). */
    public function imagens(): HasMany
    {
        return $this->hasMany(ProdutoImagem::class)->orderBy('posicao')->orderBy('id');
    }

    /** @return array<int, string> todas as fotos da galeria: capa + adicionais */
    public function getGaleriaUrlsAttribute(): array
    {
        $urls = $this->imagens->pluck('url')->all();

        if ($this->imagem_url) {
            array_unshift($urls, $this->imagem_url);
        }

        return $urls;
    }

    public function avaliacoes(): HasMany
    {
        return $this->hasMany(Avaliacao::class);
    }

    public function denuncias(): HasMany
    {
        return $this->hasMany(ProdutoDenuncia::class);
    }

    public function foiRemovidoPorDenuncias(): bool
    {
        return $this->removido_por_denuncias_em !== null;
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
