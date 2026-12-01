<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;

class HomeController extends Controller
{
    /** Home pública: mostra TODOS os produtos publicados, agrupados por categoria */
    public function index()
    {
        // Todos os produtos publicados (do mais novo para o mais antigo), separados por categoria
        $porCategoria = Produto::with(['categoria', 'tags'])
            ->where('ativo', true)
            ->latest()
            ->get()
            ->groupBy('categoria_id');

        $categorias = Categoria::orderBy('nome')->get();

        // Uma seção por categoria que tenha produto (até 8 por seção). "Drinks" vem primeiro.
        $secoes = $categorias
            ->filter(fn ($c) => $porCategoria->has($c->id))
            ->sortBy(fn ($c) => $c->nome === 'Drinks' ? '' : $c->nome)
            ->map(fn ($c) => ['categoria' => $c, 'produtos' => $porCategoria[$c->id]->take(8)])
            ->values();

        return view('home', [
            'categorias' => $categorias,   // botões "Opções"
            'secoes' => $secoes,
        ]);
    }
}
