<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;

class HomeController extends Controller
{
    /** Home pública: qualquer pessoa vê (mas só quem tem conta compra) */
    public function index()
    {
        // Produtos publicados e marcados como destaque (a relação tags evita várias consultas).
        $destaques = Produto::with('tags')->where('ativo', true)->where('destaque', true)->latest()->get();

        // Carrega as categorias com os produtos publicados de cada uma...
        $categorias = Categoria::with(['produtos' => fn ($q) => $q->where('ativo', true)->with('tags')])
            ->orderBy('nome')->get()
            // ...e esconde da home as categorias que ficaram sem nenhum produto.
            ->filter(fn ($c) => $c->produtos->isNotEmpty());

        // A view resources/views/home.blade.php recebe $destaques e $categorias.
        return view('home', compact('destaques', 'categorias'));
    }
}
