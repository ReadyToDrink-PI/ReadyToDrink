
<?php

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class CatalogoSeeder extends Seeder
{
    /** Restrições utilizadas pelos filtros. */
    private const RESTRICOES = [
        'zero lactose',
        'light',
        'diet',
    ];

    /** Tags que não devem ser consideradas ingredientes. */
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
    }

    /** Estabelecimento responsável pela venda. */
    private function estabelecimento(Collection $tags): ?string
    {
        return match (true) {
            $tags->contains('distribuidora') => 'Distribuidora Nacional',
            $tags->contains('oficial') => 'Vendedor Central',
            default => null,
        };
    }

    /** Ingredientes utilizados pelos filtros. */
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

    /** Copia imagens para storage/app/public/produtos. */
    private function copiarImagem(string $origem, string $destino): ?string
    {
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

    /**
     * Catálogo com 19 produtos distribuídos nas 6 categorias.
     */
    private function produtos(): array
    {
        return [

            // ==========================================
            // DRINKS - 2 PRODUTOS
            // ==========================================

            [
                'nome' => 'Caipirinha Pronta',
                'descricao' => 'Drink pronto de caipirinha com cachaça e frutas cítricas, nacional e gelado.',
                'preco' => 19.90,
                'categoria' => 'Drinks',
                'tags' => [
                    'nacional',
                    'cachaça',
                    'frutas cítricas',
                    'oficial',
                ],
                'imagem_origem' => 'img/drinks/drink8.png',
                'imagem_destino' => 'produtos/caipirinha-pronta.png',
            ],

            [
                'nome' => 'Gin Tônica Pronta',
                'descricao' => 'Drink pronto com gin, água tônica e notas cítricas de limão. Refrescante e equilibrado.',
                'preco' => 22.90,
                'categoria' => 'Drinks',
                'tags' => [
                    'nacional',
                    'gin',
                    'zimbro',
                    'frutas cítricas',
                    'oficial',
                ],
                'imagem_origem' => 'img/drinks/gin-tonica-pronta.png',
                'imagem_destino' => 'produtos/gin-tonica-pronta.png',
                'destaque' => true,
            ],

            // ==========================================
            // VINHOS - 2 PRODUTOS
            // ==========================================

            [
                'nome' => 'Vinho Tinto Reserva',
                'descricao' => 'Vinho tinto brasileiro de uva, com aromas de frutas vermelhas e taninos macios.',
                'preco' => 89.90,
                'categoria' => 'Vinhos',
                'tags' => [
                    'nacional',
                    'uva',
                    'frutas vermelhas',
                    'oficial',
                ],
                'imagem_origem' => 'img/drinks/drink3.png',
                'imagem_destino' => 'produtos/vinho-tinto-reserva.png',
            ],

            [
                'nome' => 'Vinho Branco Importado',
                'descricao' => 'Vinho branco importado, fresco e cítrico, ideal para acompanhar frutos do mar.',
                'preco' => 74.90,
                'categoria' => 'Vinhos',
                'tags' => [
                    'internacional',
                    'uva',
                    'frutas cítricas',
                    'distribuidora',
                ],
                'imagem_origem' => 'img/drinks/drink4.png',
                'imagem_destino' => 'produtos/vinho-branco-importado.png',
            ],

            // ==========================================
            // DESTILADOS - 3 PRODUTOS
            // ==========================================

            [
                'nome' => 'Gin London Dry',
                'descricao' => 'Gin importado com zimbro, especiarias e toque cítrico.',
                'preco' => 129.90,
                'categoria' => 'Destilados',
                'tags' => [
                    'internacional',
                    'zimbro',
                    'frutas cítricas',
                    'oficial',
                ],
                'imagem_origem' => 'img/drinks/drink5.png',
                'imagem_destino' => 'produtos/gin-london-dry.png',
                'destaque' => true,
            ],

            [
                'nome' => 'Vodka Premium',
                'descricao' => 'Vodka premium importada, destilada a partir de cereais e de sabor suave.',
                'preco' => 99.90,
                'categoria' => 'Destilados',
                'tags' => [
                    'internacional',
                    'cereal',
                    'zero lactose',
                    'distribuidora',
                ],
                'imagem_origem' => 'img/drinks/drink6.png',
                'imagem_destino' => 'produtos/vodka-premium.png',
            ],

            [
                'nome' => 'Whisky 12 Anos',
                'descricao' => 'Whisky importado envelhecido 12 anos em barris de carvalho, com notas de caramelo.',
                'preco' => 249.90,
                'categoria' => 'Destilados',
                'tags' => [
                    'internacional',
                    'cevada',
                    'caramelo',
                    'distribuidora',
                ],
                'imagem_origem' => 'img/drinks/drink7.png',
                'imagem_destino' => 'produtos/whisky-12-anos.png',
                'destaque' => true,
            ],

            // ==========================================
            // CHAMPAGNES - 2 PRODUTOS
            // ==========================================

            [
                'nome' => 'Champagne Brut Premium',
                'descricao' => 'Champagne brut elegante, com borbulhas delicadas e notas de frutas brancas.',
                'preco' => 189.90,
                'categoria' => 'Champagnes',
                'tags' => [
                    'internacional',
                    'uva',
                    'frutas brancas',
                    'oficial',
                ],
                'imagem_origem' => 'img/drinks/champagne-brut.png',
                'imagem_destino' => 'produtos/champagne-brut.png',
                'destaque' => true,
            ],

            [
                'nome' => 'Champagne Rosé',
                'descricao' => 'Champagne rosé sofisticado, com aromas de frutas vermelhas e sabor delicado.',
                'preco' => 219.90,
                'categoria' => 'Champagnes',
                'tags' => [
                    'internacional',
                    'uva',
                    'frutas vermelhas',
                    'distribuidora',
                ],
                'imagem_origem' => 'img/drinks/champagne-rose.png',
                'imagem_destino' => 'produtos/champagne-rose.png',
            ],

            // ==========================================
            // CERVEJAS - 2 PRODUTOS
            // ==========================================

            [
                'nome' => 'Cerveja Pilsen Nacional',
                'descricao' => 'Cerveja pilsen leve e refrescante, produzida no Brasil com cevada selecionada e lúpulo.',
                'preco' => 9.90,
                'categoria' => 'Cervejas',
                'tags' => [
                    'nacional',
                    'cevada',
                    'lúpulo',
                    'gás',
                    'oficial',
                ],
                'imagem_origem' => 'img/drinks/drink1.png',
                'imagem_destino' => 'produtos/cerveja-pilsen-nacional.png',
                'destaque' => true,
            ],

            [
                'nome' => 'Cerveja IPA Importada',
                'descricao' => 'Cerveja IPA importada, com notas intensas de lúpulo e final amargo.',
                'preco' => 24.90,
                'categoria' => 'Cervejas',
                'tags' => [
                    'internacional',
                    'lúpulo',
                    'cevada',
                    'gás',
                    'distribuidora',
                ],
                'imagem_origem' => 'img/drinks/drink2.png',
                'imagem_destino' => 'produtos/cerveja-ipa-importada.png',
            ],

            // ==========================================
            // SEM ÁLCOOL - 8 PRODUTOS
            // ==========================================

            [
                'nome' => 'Água Tônica Artesanal',
                'descricao' => 'Água tônica artesanal nacional com gás e toque de frutas cítricas.',
                'preco' => 8.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'gás',
                    'frutas cítricas',
                    'não alcoólica',
                    'zero lactose',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_1.png',
                'imagem_destino' => 'produtos/agua-tonica-artesanal.png',
            ],

            [
                'nome' => 'Suco de Laranja Integral',
                'descricao' => 'Suco de laranja integral, nacional, sem açúcar adicionado e rico em frutas cítricas.',
                'preco' => 12.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'frutas cítricas',
                    'não alcoólica',
                    'zero lactose',
                    'oficial',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_2.png',
                'imagem_destino' => 'produtos/suco-de-laranja-integral.png',
                'destaque' => true,
            ],

            [
                'nome' => 'Chá Gelado de Limão',
                'descricao' => 'Chá gelado de limão, nacional, leve e refrescante, com baixo teor de açúcar.',
                'preco' => 7.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'chá',
                    'frutas cítricas',
                    'não alcoólica',
                    'light',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_3.png',
                'imagem_destino' => 'produtos/cha-gelado-de-limao.png',
            ],

            [
                'nome' => 'Refrigerante Cola Zero',
                'descricao' => 'Refrigerante de cola zero açúcar, com gás e sabor tradicional.',
                'preco' => 6.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'gás',
                    'não alcoólica',
                    'diet',
                    'zero lactose',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_4.png',
                'imagem_destino' => 'produtos/refrigerante-cola-zero.png',
            ],

            [
                'nome' => 'Energético Tradicional',
                'descricao' => 'Energético nacional com cafeína e gás, para dar energia no dia a dia.',
                'preco' => 10.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'energético',
                    'gás',
                    'não alcoólica',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_5.png',
                'imagem_destino' => 'produtos/energetico-tradicional.png',
            ],

            [
                'nome' => 'Água de Coco Natural',
                'descricao' => 'Água de coco natural, nacional, leve, hidratante e sem lactose.',
                'preco' => 9.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'não alcoólica',
                    'zero lactose',
                    'light',
                    'oficial',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_6.png',
                'imagem_destino' => 'produtos/agua-de-coco-natural.png',
            ],

            [
                'nome' => 'Suco de Uva Integral',
                'descricao' => 'Suco de uva integral e nacional, sem adição de açúcar, com sabor de frutas vermelhas.',
                'preco' => 14.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'uva',
                    'frutas vermelhas',
                    'não alcoólica',
                    'zero lactose',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_7.png',
                'imagem_destino' => 'produtos/suco-de-uva-integral.png',
            ],

            [
                'nome' => 'Kombucha de Frutas Vermelhas',
                'descricao' => 'Kombucha nacional fermentada de chá, com frutas vermelhas e baixa caloria.',
                'preco' => 16.90,
                'categoria' => 'Sem álcool',
                'tags' => [
                    'nacional',
                    'chá',
                    'frutas vermelhas',
                    'não alcoólica',
                    'light',
                ],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_8.png',
                'imagem_destino' => 'produtos/kombucha-frutas-vermelhas.png',
            ],
        ];
    }
}
