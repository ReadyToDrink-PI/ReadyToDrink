<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 10 categorias independentes
        $nomesCategorias = [
            'Vinhos Tintos',
            'Vinhos Brancos',
            'Espumantes',
            'Gins',
            'Whiskies',
            'Vodkas',
            'Cervejas',
            'Energéticos',
            'Drinks Prontos',
            'Sem Álcool',
        ];

        $categorias = [];
        foreach ($nomesCategorias as $nomeCategoria) {
            $categorias[$nomeCategoria] = Categoria::firstOrCreate(['nome' => $nomeCategoria]);
        }

        // 2. 10 tags independentes
        $nomesTags = [
            'Reserva',
            'Refrescante',
            'Drinks',
            'Zero Açúcar',
            'Artesanal',
            'Importado',
            'Nacional',
            'Brinde',
            'Leve',
            'Destaque',
        ];

        $tags = [];
        foreach ($nomesTags as $nomeTag) {
            $tags[$nomeTag] = Tag::firstOrCreate(['nome' => $nomeTag]);
        }

        // 3. 10 produtos (associados livremente às categorias e tags)
        $produtos = [
            [
                'nome' => 'Cabernet Sauvignon Reserva',
                'descricao' => 'Vinho tinto seco com notas de frutas negras, especiarias e toque sutil de carvalho.',
                'preco' => 89.90,
                'categoria' => 'Vinhos Tintos',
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
                'categoria' => 'Vinhos Brancos',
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
                'nome' => 'Gin London Dry Botânico',
                'descricao' => 'Destilado cristalino com zimbro marcante e notas botânicas para Gin Tônica e drinks.',
                'preco' => 98.00,
                'categoria' => 'Gins',
                'estabelecimento' => 'Destilaria Paulista',
                'origem' => 'nacional',
                'ingredientes' => ['álcool neutro', 'zimbro', 'coentro', 'limão'],
                'restricoes' => ['sem glúten', 'sem lactose', 'zero açúcar'],
                'imagem' => null,
                'destaque' => true,
                'ativo' => true,
                'tags' => ['Drinks', 'Zero Açúcar', 'Nacional'],
            ],
            [
                'nome' => 'Whisky Blended 8 Anos',
                'descricao' => 'Whisky encorpado com nuances de baunilha, mel e madeira envelhecida.',
                'preco' => 119.90,
                'categoria' => 'Whiskies',
                'estabelecimento' => 'Highland House',
                'origem' => 'internacional',
                'ingredientes' => ['malte envelhecido', 'grãos destilados', 'água'],
                'restricoes' => ['sem lactose'],
                'imagem' => null,
                'destaque' => false,
                'ativo' => true,
                'tags' => ['Reserva', 'Importado'],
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
                'nome' => 'Energy Tropical Sem Açúcar',
                'descricao' => 'Energético zero açúcar com sabor tropical leve e refrescante.',
                'preco' => 10.90,
                'categoria' => 'Energéticos',
                'estabelecimento' => 'Pulse Drinks',
                'origem' => 'nacional',
                'ingredientes' => ['água gaseificada', 'taurina', 'cafeína', 'aroma tropical'],
                'restricoes' => ['sem glúten', 'sem lactose', 'zero açúcar', 'light'],
                'imagem' => null,
                'destaque' => true,
                'ativo' => true,
                'tags' => ['Zero Açúcar', 'Refrescante', 'Leve'],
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
    }
}
