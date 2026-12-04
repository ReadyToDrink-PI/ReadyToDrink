<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Drinks',
            'Vinhos',
            'Destilados',
            'Champagnes',
            'Cervejas',
            'Sem álcool',
        ];

        foreach ($categorias as $nome) {
            Categoria::firstOrCreate([
                'nome' => $nome,
            ]);
        }
    }
}