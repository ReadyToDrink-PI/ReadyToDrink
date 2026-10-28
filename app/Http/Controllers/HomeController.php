<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;

class HomeController extends Controller
{
    /** Home pública: qualquer pessoa vê (mas só quem tem conta compra) */
    public function index()
    {
        $destaques = Produto::with('tags')->where('ativo', true)->where('destaque', true)->latest()->get();

        // Só categorias que têm produto publicado
        $categorias = Categoria::with(['produtos' => fn ($q) => $q->where('ativo', true)->with('tags')])
            ->orderBy('nome')->get()
            ->filter(fn ($c) => $c->produtos->isNotEmpty());

        return view('home', compact('destaques', 'categorias'));
    }
}