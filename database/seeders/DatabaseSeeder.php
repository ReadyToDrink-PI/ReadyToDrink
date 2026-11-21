<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Popula o banco com administrador, contas de demonstração, categorias e catálogo.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            ContaSeeder::class,
            CategoriaSeeder::class,
            CatalogoSeeder::class,
            ProdutoSeeder::class,
        ]);
    }

    
}
