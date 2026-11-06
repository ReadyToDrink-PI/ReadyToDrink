<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'categoria_id',
        'imagem',
        'destaque',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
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

    /**
     * Selos exibidos no canto do card, definidos pelas tags e pela categoria.
     *
     * @return array<int, array{imagem: string, titulo: string}>
     */
    public function getSelosAttribute(): array
    {
        $tags = $this->tags
            ->pluck('nome')
            ->map(fn (string $nome): string => Str::ascii(mb_strtolower($nome)));

        $categoria = Str::ascii(mb_strtolower((string) $this->categoria?->nome));

        $temTag = fn (array $termos): bool => $tags->contains(
            fn (string $tag): bool => Str::contains($tag, $termos)
        );

        $selos = [];

        if ($temTag(['oficial', 'oficiais', 'verificad']) || Str::contains($categoria, ['oficial', 'verificad'])) {
            $selos[] = [
                'imagem' => 'img/selos/selos-drinks/Verificado.svg',
                'titulo' => 'Bebida Oficial',
            ];
        }

        if ($temTag(['distribuidor']) || Str::contains($categoria, ['distribuidor'])) {
            $selos[] = [
                'imagem' => 'img/selos/selos-drinks/Distribuidora.svg',
                'titulo' => 'Distribuidora',
            ];
        }

        if (
            $temTag(['nao alcoolic', 'sem alcool', 'zero alcool'])
            || Str::contains($categoria, ['nao alcoolic', 'sem alcool', 'zero alcool'])
        ) {
            $selos[] = [
                'imagem' => 'img/selos/selos-drinks/Nao-alcoolica.svg',
                'titulo' => 'Não Alcoólica',
            ];
        }

        return $selos;
    }
}
