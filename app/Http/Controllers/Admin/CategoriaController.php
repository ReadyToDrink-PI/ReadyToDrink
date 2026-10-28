<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Tag;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /** Tela única de cadastros: categorias e tags */
    public function index()
    {
        return view('admin.categorias.index', [
            'categorias' => Categoria::withCount('produtos')->orderBy('nome')->get(),
            'tags'       => Tag::withCount('produtos')->orderBy('nome')->get(),
        ]);
    }

    /** Cadastrar categoria */
    public function store(Request $request)
    {
        $request->validateWithBag('categoria', [
            'nome' => ['required', 'string', 'max:255', 'unique:categorias,nome'],
        ], [
            'nome.required' => 'Informe o nome da categoria.',
            'nome.unique'   => 'Essa categoria já existe.',
        ]);

        Categoria::create(['nome' => $request->nome]);

        return back()->with('sucesso', 'Categoria cadastrada.');
    }

    /** Excluir categoria (só se nenhum produto usa) */
    public function destroy(Categoria $categoria)
    {
        if ($categoria->produtos()->exists()) {
            return back()->with('erro', 'Essa categoria tem produtos. Troque a categoria deles antes de excluir.');
        }

        $categoria->delete();

        return back()->with('sucesso', 'Categoria excluída.');
    }
}