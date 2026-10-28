<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /** Rode com: php artisan db:seed --class=CategoriaSeeder (pode editar a lista à vontade) */
    public function run(): void
    {
        foreach ([
            'Bebidas Destiladas',
            'Vinhos',
            'Cervejas',
            'Drinks Prontos',
            'Bebidas Naturais',
            'Acessórios',
        ] as $nome) {
            Categoria::firstOrCreate(['nome' => $nome]);
        }
    }
}