<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ProdutoSeeder extends Seeder
{
    private const RESTRICOES = [
        'zero lactose',
        'light',
        'diet',
    ];

    private const TAGS_SEM_INGREDIENTE = [
        'nacional',
        'internacional',
        'oficial',
        'distribuidora',
        'não alcoólica',
        'zero lactose',
        'light',
        'diet',
    ];

    public function run(): void
    {
        foreach ($this->produtos() as $dados) {
            $categoria = Categoria::firstOrCreate([
                'nome' => $dados['categoria'],
            ]);

            $imagem = $this->copiarImagem(
                $dados['imagem_origem'],
                $dados['imagem_destino']
            );

            $tags = collect($dados['tags'])
                ->map(fn (string $nome): string => mb_strtolower($nome))
                ->unique()
                ->values();

            $produto = Produto::updateOrCreate(
                ['nome' => $dados['nome']],
                [
                    'descricao' => $dados['descricao'],
                    'preco' => $dados['preco'],
                    'categoria_id' => $categoria->id,
                    'estabelecimento' => $this->estabelecimento($tags),
                    'origem' => $tags->first(
                        fn (string $tag): bool => in_array(
                            $tag,
                            ['nacional', 'internacional'],
                            true
                        )
                    ),
                    'ingredientes' => $this->ingredientes($tags),
                    'restricoes' => $tags
                        ->intersect(self::RESTRICOES)
                        ->values()
                        ->all(),
                    'imagem' => $imagem,
                    'destaque' => $dados['destaque'] ?? false,
                    'ativo' => true,
                ]
            );

            $produto->tags()->sync(
                $tags->map(
                    fn (string $nome): int => Tag::firstOrCreate([
                        'nome' => $nome,
                    ])->id
                )
            );
        }

        $this->command?->info(
            'Catálogo cadastrado/atualizado com sucesso!'
        );
    }

    private function estabelecimento(Collection $tags): ?string
    {
        return match (true) {
            $tags->contains('distribuidora') => 'Distribuidora Nacional',
            $tags->contains('oficial') => 'Vendedor Central',
            default => null,
        };
    }

    private function ingredientes(Collection $tags): array
    {
        return $tags
            ->reject(
                fn (string $tag): bool => in_array(
                    $tag,
                    self::TAGS_SEM_INGREDIENTE,
                    true
                )
            )
            ->take(12)
            ->values()
            ->all();
    }

    private function copiarImagem(
        string $origem,
        string $destino
    ): ?string {
        $caminhoOrigem = public_path($origem);

        if (! is_file($caminhoOrigem)) {
            $this->command?->warn(
                "Imagem não encontrada: public/{$origem}"
            );

            return null;
        }

        Storage::disk('public')->put(
            $destino,
            file_get_contents($caminhoOrigem)
        );

        return $destino;
    }

    private function produtos(): array
    {
        return [
            // COLOQUE AQUI TODO O ARRAY DE PRODUTOS
            // Exatamente como você enviou na mensagem.
        ];
    }
}