<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 4 categorias
        $nomesCategorias = [
            'Vinhos',
            'Cervejas',
            'Drinks Prontos',
            'Sem Álcool',
        ];

        $categorias = [];
        foreach ($nomesCategorias as $nomeCategoria) {
            $categorias[$nomeCategoria] = Categoria::firstOrCreate(['nome' => $nomeCategoria]);
        }

        // 2. 9 tags (só as que os produtos usam)
        $nomesTags = [
            'Reserva',
            'Refrescante',
            'Drinks',
            'Zero Açúcar',
            'Artesanal',
            'Importado',
            'Nacional',
            'Leve',
            'Destaque',
        ];

        $tags = [];
        foreach ($nomesTags as $nomeTag) {
            $tags[$nomeTag] = Tag::firstOrCreate(['nome' => $nomeTag]);
        }

        // 3. 8 produtos (2 por categoria)
        $produtos = [
            [
                'nome' => 'Cabernet Sauvignon Reserva',
                'descricao' => 'Vinho tinto seco com notas de frutas negras, especiarias e toque sutil de carvalho.',
                'preco' => 89.90,
                'categoria' => 'Vinhos',
                'estabelecimento' => 'Loja Imperial',
                'origem' => 'internacional',
                'ingredientes' => ['uva cabernet sauvignon', 'sulfitos'],
                'restricoes' => ['sem glúten', 'sem lactose'],
                'imagem' => null,
                'destaque' => true,
                'ativo' => true,
                'tags' => ['Reserva', 'Importado', 'Destaque'],
            ],
            [
                'nome' => 'Sauvignon Blanc Serra Gaúcha',
                'descricao' => 'Vinho branco leve e aromático, com acidez refrescante e notas cítricas.',
                'preco' => 62.00,
                'categoria' => 'Vinhos',
                'estabelecimento' => 'Vinícola Vale Verde',
                'origem' => 'nacional',
                'ingredientes' => ['uva sauvignon blanc', 'sulfitos'],
                'restricoes' => ['sem glúten', 'sem lactose', 'light'],
                'imagem' => null,
                'destaque' => false,
                'ativo' => true,
                'tags' => ['Refrescante', 'Nacional', 'Leve'],
            ],
            [
                'nome' => 'IPA Cítrica Artesanal',
                'descricao' => 'India Pale Ale de aroma cítrico intenso de lúpulo e amargor equilibrado.',
                'preco' => 18.90,
                'categoria' => 'Cervejas',
                'estabelecimento' => 'Cervejaria Central',
                'origem' => 'nacional',
                'ingredientes' => ['água', 'malte de cevada', 'lúpulos cítricos', 'levedura'],
                'restricoes' => ['sem lactose'],
                'imagem' => null,
                'destaque' => false,
                'ativo' => true,
                'tags' => ['Artesanal', 'Nacional'],
            ],
            [
                'nome' => 'Pilsen Puro Malte',
                'descricao' => 'Cerveja puro malte leve, dourada e refrescante para o dia a dia.',
                'preco' => 9.50,
                'categoria' => 'Cervejas',
                'estabelecimento' => 'Cervejaria Central',
                'origem' => 'nacional',
                'ingredientes' => ['água', 'malte de cevada', 'lúpulo', 'levedura'],
                'restricoes' => ['sem lactose'],
                'imagem' => null,
                'destaque' => false,
                'ativo' => true,
                'tags' => ['Refrescante', 'Nacional', 'Leve'],
            ],
            [
                'nome' => 'Gin Tônica Pronto 269ml',
                'descricao' => 'Drink pronto para beber com toque cítrico e borbulhas equilibradas.',
                'preco' => 14.90,
                'categoria' => 'Drinks Prontos',
                'estabelecimento' => 'Mix & Go',
                'origem' => 'nacional',
                'ingredientes' => ['água gaseificada', 'gin', 'extrato de quinino', 'limão'],
                'restricoes' => ['sem glúten', 'sem lactose'],
                'imagem' => null,
                'destaque' => true,
                'ativo' => true,
                'tags' => ['Drinks', 'Refrescante', 'Destaque'],
            ],
            [
                'nome' => 'Mule Cítrico Engarrafado',
                'descricao' => 'Drink pronto refrescante com toque cítrico e gengibre.',
                'preco' => 15.90,
                'categoria' => 'Drinks Prontos',
                'estabelecimento' => 'Mix & Go',
                'origem' => 'nacional',
                'ingredientes' => ['água gaseificada', 'destilado', 'gengibre', 'limão'],
                'restricoes' => ['sem glúten', 'sem lactose'],
                'imagem' => null,
                'destaque' => false,
                'ativo' => true,
                'tags' => ['Drinks', 'Destaque'],
            ],
            [
                'nome' => 'Botânico Spritz Zero Álcool',
                'descricao' => 'Alternativa sem álcool aromática e refrescante com notas cítricas e ervas.',
                'preco' => 16.90,
                'categoria' => 'Sem Álcool',
                'estabelecimento' => 'Botânica Sem Álcool',
                'origem' => 'nacional',
                'ingredientes' => ['água gaseificada', 'infusão botânica', 'laranja', 'ervas'],
                'restricoes' => ['sem álcool', 'sem glúten', 'sem lactose', 'light'],
                'imagem' => null,
                'destaque' => false,
                'ativo' => true,
                'tags' => ['Refrescante', 'Leve', 'Nacional'],
            ],
            [
                'nome' => 'Energy Tropical Sem Açúcar',
                'descricao' => 'Energético zero açúcar com sabor tropical leve e refrescante.',
                'preco' => 10.90,
                'categoria' => 'Sem Álcool',
                'estabelecimento' => 'Pulse Drinks',
                'origem' => 'nacional',
                'ingredientes' => ['água gaseificada', 'taurina', 'cafeína', 'aroma tropical'],
                'restricoes' => ['sem glúten', 'sem lactose', 'zero açúcar', 'light'],
                'imagem' => null,
                'destaque' => true,
                'ativo' => true,
                'tags' => ['Zero Açúcar', 'Refrescante', 'Leve'],
            ],
        ];

        foreach ($produtos as $item) {
            $categoriaId = isset($item['categoria']) && isset($categorias[$item['categoria']])
                ? $categorias[$item['categoria']]->id
                : null;

            $produto = Produto::updateOrCreate(
                ['nome' => $item['nome']],
                [
                    'descricao' => $item['descricao'],
                    'preco' => $item['preco'],
                    'categoria_id' => $categoriaId,
                    'estabelecimento' => $item['estabelecimento'],
                    'origem' => $item['origem'],
                    'ingredientes' => $item['ingredientes'],
                    'restricoes' => $item['restricoes'],
                    'imagem' => $item['imagem'],
                    'destaque' => $item['destaque'],
                    'ativo' => $item['ativo'],
                ]
            );

            $tagIds = collect($item['tags'] ?? [])
                ->filter(fn ($nomeTag) => isset($tags[$nomeTag]))
                ->map(fn ($nomeTag) => $tags[$nomeTag]->id)
                ->all();

            $produto->tags()->sync($tagIds);
        }

        // 4. Limpeza: se você já rodou a versão antiga (10 produtos), remove só o que sobrou dela.
        //    Só mexe nos nomes abaixo; o que você criou no admin não é tocado.
        Produto::whereIn('nome', [
            'Gin London Dry Botânico',
            'Whisky Blended 8 Anos',
        ])->delete();

        // Categorias antigas que ficaram sem nenhum produto
        $categoriasEmUso = Produto::whereNotNull('categoria_id')->pluck('categoria_id');

        Categoria::whereIn('nome', [
            'Vinhos Tintos', 'Vinhos Brancos', 'Espumantes', 'Gins', 'Whiskies', 'Vodkas', 'Energéticos',
        ])->whereNotIn('id', $categoriasEmUso)->delete();

        // Tags antigas que ficaram sem nenhum produto
        $tagsEmUso = DB::table('produto_tag')->pluck('tag_id');

        Tag::whereIn('nome', ['Brinde'])->whereNotIn('id', $tagsEmUso)->delete();
    }
}