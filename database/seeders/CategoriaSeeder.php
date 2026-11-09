<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Categorias iguais aos botões da home.
     * Atenção: a home procura produtos nas categorias "Drinks" e "Sem álcool" (com esses nomes).
     */
    public function run(): void
    {
        foreach (['Drinks', 'Vinhos', 'Destilados', 'Champagnes', 'Cervejas', 'Sem álcool'] as $nome) {
            Categoria::firstOrCreate(['nome' => $nome]);
        }
    }
}