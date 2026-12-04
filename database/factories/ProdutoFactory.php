<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produto>
 */
class ProdutoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nome' => fake()->words(3, true),
            'descricao' => fake()->sentence(),
            'preco' => fake()->randomFloat(2, 10, 300),
            'quantidade' => fake()->numberBetween(1, 50),
            'categoria_id' => Categoria::query()->create(['nome' => fake()->unique()->word()])->id,
            'estabelecimento' => fake()->company(),
            'origem' => fake()->randomElement(['nacional', 'internacional']),
            'ingredientes' => [fake()->word(), fake()->word()],
            'restricoes' => [],
            'imagem' => null,
            'destaque' => false,
            'ativo' => true,
            'oficial' => false,
            'visualizacoes' => 0,
            'curtidas' => 0,
            'removido_por_denuncias_em' => null,
        ];
    }
}
