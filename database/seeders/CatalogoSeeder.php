<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class CatalogoSeeder extends Seeder
{
    /** Restrições alimentares: também gravadas no campo "restricoes" usado pelo filtro. */
    private const RESTRICOES = ['zero lactose', 'light', 'diet'];

    /** Tags de origem/selo/restrição que não devem entrar na lista de ingredientes. */
    private const TAGS_SEM_INGREDIENTE = [
        'nacional', 'internacional', 'oficial', 'distribuidora',
        'não alcoólica', 'zero lactose', 'light', 'diet',
    ];

    /**
     * Catálogo de demonstração: 8 bebidas alcoólicas e 8 não alcoólicas.
     *
     * As tags alimentam a busca e os selos dos cards; os campos de filtro
     * (estabelecimento, origem, ingredientes e restrições) são derivados delas.
     * Rode com: php artisan db:seed --class=CatalogoSeeder
     */
    public function run(): void
    {
        foreach ($this->produtos() as $dados) {
            $categoria = Categoria::firstOrCreate(['nome' => $dados['categoria']]);

            $imagem = $this->copiarImagem($dados['imagem_origem'], $dados['imagem_destino']);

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
                    'origem' => $tags->first(fn (string $tag): bool => in_array($tag, ['nacional', 'internacional'], true)),
                    'ingredientes' => $this->ingredientes($tags),
                    'restricoes' => $tags->intersect(self::RESTRICOES)->values()->all(),
                    'imagem' => $imagem,
                    'destaque' => $dados['destaque'] ?? false,
                    'ativo' => true,
                ]
            );

            $produto->tags()->sync(
                $tags->map(fn (string $nome): int => Tag::firstOrCreate(['nome' => $nome])->id)
            );
        }
    }

    /** Estabelecimento que vende o produto, de acordo com o selo da tag. */
    private function estabelecimento(Collection $tags): ?string
    {
        return match (true) {
            $tags->contains('distribuidora') => 'Distribuidora Nacional',
            $tags->contains('oficial') => 'Vendedor Central',
            default => null,
        };
    }

    /** @return array<int, string> Ingredientes usados pelo filtro da página de bebidas. */
    private function ingredientes(Collection $tags): array
    {
        return $tags
            ->reject(fn (string $tag): bool => in_array($tag, self::TAGS_SEM_INGREDIENTE, true))
            ->take(12)
            ->values()
            ->all();
    }

    /**
     * Copia a imagem de public/img para storage/app/public/produtos.
     * Retorna o caminho salvo no banco ou null quando o arquivo de origem não existe.
     */
    private function copiarImagem(string $origem, string $destino): ?string
    {
        $caminhoOrigem = public_path($origem);

        if (! is_file($caminhoOrigem)) {
            return null;
        }

        Storage::disk('public')->put($destino, file_get_contents($caminhoOrigem));

        return $destino;
    }

    /**
     * @return array<int, array{
     *     nome: string,
     *     descricao: string,
     *     preco: float,
     *     categoria: string,
     *     tags: array<int, string>,
     *     imagem_origem: string,
     *     imagem_destino: string,
     *     destaque?: bool
     * }>
     */
    private function produtos(): array
    {
        return [
            // ---------- Bebidas alcoólicas ----------
            [
                'nome' => 'Cerveja Pilsen Nacional',
                'descricao' => 'Cerveja pilsen leve e refrescante, produzida no Brasil com cevada selecionada e lúpulo.',
                'preco' => 9.90,
                'categoria' => 'Cervejas',
                'tags' => ['nacional', 'cevada', 'lúpulo', 'gás', 'oficial'],
                'imagem_origem' => 'img/drinks/drink1.png',
                'imagem_destino' => 'produtos/cerveja-pilsen-nacional.png',
                'destaque' => true,
            ],
            [
                'nome' => 'Cerveja IPA Importada',
                'descricao' => 'Cerveja IPA importada, com notas intensas de lúpulo e final amargo.',
                'preco' => 24.90,
                'categoria' => 'Cervejas',
                'tags' => ['internacional', 'lúpulo', 'cevada', 'gás', 'distribuidora'],
                'imagem_origem' => 'img/drinks/drink2.png',
                'imagem_destino' => 'produtos/cerveja-ipa-importada.png',
            ],
            [
                'nome' => 'Vinho Tinto Reserva',
                'descricao' => 'Vinho tinto brasileiro de uva, com aromas de frutas vermelhas e taninos macios.',
                'preco' => 89.90,
                'categoria' => 'Vinhos',
                'tags' => ['nacional', 'uva', 'frutas vermelhas', 'oficial'],
                'imagem_origem' => 'img/drinks/drink3.png',
                'imagem_destino' => 'produtos/vinho-tinto-reserva.png',
            ],
            [
                'nome' => 'Vinho Branco Importado',
                'descricao' => 'Vinho branco importado, fresco e cítrico, ideal para acompanhar frutos do mar.',
                'preco' => 74.90,
                'categoria' => 'Vinhos',
                'tags' => ['internacional', 'uva', 'frutas cítricas', 'distribuidora'],
                'imagem_origem' => 'img/drinks/drink4.png',
                'imagem_destino' => 'produtos/vinho-branco-importado.png',
            ],
            [
                'nome' => 'Gin London Dry',
                'descricao' => 'Gin importado com zimbro, especiarias e toque cítrico.',
                'preco' => 129.90,
                'categoria' => 'Bebidas Destiladas',
                'tags' => ['internacional', 'zimbro', 'frutas cítricas', 'oficial'],
                'imagem_origem' => 'img/drinks/drink5.png',
                'imagem_destino' => 'produtos/gin-london-dry.png',
                'destaque' => true,
            ],
            [
                'nome' => 'Vodka Premium',
                'descricao' => 'Vodka premium importada, destilada a partir de cereais e de sabor suave.',
                'preco' => 99.90,
                'categoria' => 'Bebidas Destiladas',
                'tags' => ['internacional', 'cereal', 'zero lactose', 'distribuidora'],
                'imagem_origem' => 'img/drinks/drink6.png',
                'imagem_destino' => 'produtos/vodka-premium.png',
            ],
            [
                'nome' => 'Whisky 12 Anos',
                'descricao' => 'Whisky importado envelhecido 12 anos em barris de carvalho, com notas de caramelo.',
                'preco' => 249.90,
                'categoria' => 'Bebidas Destiladas',
                'tags' => ['internacional', 'cevada', 'caramelo', 'distribuidora'],
                'imagem_origem' => 'img/drinks/drink7.png',
                'imagem_destino' => 'produtos/whisky-12-anos.png',
                'destaque' => true,
            ],
            [
                'nome' => 'Caipirinha Pronta',
                'descricao' => 'Drink pronto de caipirinha com cachaça e frutas cítricas, nacional e gelado.',
                'preco' => 19.90,
                'categoria' => 'Drinks Prontos',
                'tags' => ['nacional', 'cachaça', 'frutas cítricas', 'oficial'],
                'imagem_origem' => 'img/drinks/drink8.png',
                'imagem_destino' => 'produtos/caipirinha-pronta.png',
            ],

            // ---------- Bebidas não alcoólicas ----------
            [
                'nome' => 'Água Tônica Artesanal',
                'descricao' => 'Água tônica artesanal nacional com gás e toque de frutas cítricas.',
                'preco' => 8.90,
                'categoria' => 'Bebidas Naturais',
                'tags' => ['nacional', 'gás', 'frutas cítricas', 'não alcoólica', 'zero lactose'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_1.png',
                'imagem_destino' => 'produtos/agua-tonica-artesanal.png',
            ],
            [
                'nome' => 'Suco de Laranja Integral',
                'descricao' => 'Suco de laranja integral, nacional, sem açúcar adicionado e rico em frutas cítricas.',
                'preco' => 12.90,
                'categoria' => 'Bebidas Naturais',
                'tags' => ['nacional', 'frutas cítricas', 'não alcoólica', 'zero lactose', 'oficial'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_2.png',
                'imagem_destino' => 'produtos/suco-de-laranja-integral.png',
                'destaque' => true,
            ],
            [
                'nome' => 'Chá Gelado de Limão',
                'descricao' => 'Chá gelado de limão, nacional, leve e refrescante, com baixo teor de açúcar.',
                'preco' => 7.90,
                'categoria' => 'Bebidas Naturais',
                'tags' => ['nacional', 'chá', 'frutas cítricas', 'não alcoólica', 'light'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_3.png',
                'imagem_destino' => 'produtos/cha-gelado-de-limao.png',
            ],
            [
                'nome' => 'Refrigerante Cola Zero',
                'descricao' => 'Refrigerante de cola zero açúcar, com gás e sabor tradicional.',
                'preco' => 6.90,
                'categoria' => 'Drinks Prontos',
                'tags' => ['nacional', 'gás', 'não alcoólica', 'diet', 'zero lactose'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_4.png',
                'imagem_destino' => 'produtos/refrigerante-cola-zero.png',
            ],
            [
                'nome' => 'Energético Tradicional',
                'descricao' => 'Energético nacional com cafeína e gás, para dar energia no dia a dia.',
                'preco' => 10.90,
                'categoria' => 'Drinks Prontos',
                'tags' => ['nacional', 'energético', 'gás', 'não alcoólica'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_5.png',
                'imagem_destino' => 'produtos/energetico-tradicional.png',
            ],
            [
                'nome' => 'Água de Coco Natural',
                'descricao' => 'Água de coco natural, nacional, leve, hidratante e sem lactose.',
                'preco' => 9.90,
                'categoria' => 'Bebidas Naturais',
                'tags' => ['nacional', 'não alcoólica', 'zero lactose', 'light', 'oficial'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_6.png',
                'imagem_destino' => 'produtos/agua-de-coco-natural.png',
            ],
            [
                'nome' => 'Suco de Uva Integral',
                'descricao' => 'Suco de uva integral e nacional, sem adição de açúcar, com sabor de frutas vermelhas.',
                'preco' => 14.90,
                'categoria' => 'Bebidas Naturais',
                'tags' => ['nacional', 'uva', 'frutas vermelhas', 'não alcoólica', 'zero lactose'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_7.png',
                'imagem_destino' => 'produtos/suco-de-uva-integral.png',
            ],
            [
                'nome' => 'Kombucha de Frutas Vermelhas',
                'descricao' => 'Kombucha nacional fermentada de chá, com frutas vermelhas e baixa caloria.',
                'preco' => 16.90,
                'categoria' => 'Bebidas Naturais',
                'tags' => ['nacional', 'chá', 'frutas vermelhas', 'não alcoólica', 'light'],
                'imagem_origem' => 'img/nao-alcoolicas/nao-alcoolica_8.png',
                'imagem_destino' => 'produtos/kombucha-frutas-vermelhas.png',
            ],
        ];
    }
}
