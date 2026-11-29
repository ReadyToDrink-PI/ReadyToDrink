<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /** Tela única de cadastros: categorias e tags */
    public function index()
    {
        return view('admin.categorias.index', [
            'categorias' => Categoria::withCount('produtos')->orderBy('nome')->get(),
            'tags' => Tag::withCount('produtos')->orderBy('nome')->get(),
        ]);
    }

    /** Cadastrar categoria (JSON para o modal do produto, redirect para a tela de categorias) */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $dados = $request->validateWithBag('categoria', [
            'nome' => ['required', 'string', 'max:255', 'unique:categorias,nome'],
        ], [
            'nome.required' => 'Informe o nome da categoria.',
            'nome.unique' => 'Essa categoria já existe.',
        ]);

        $categoria = Categoria::create(['nome' => $dados['nome']]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $categoria->id,
                'nome' => $categoria->nome,
            ], 201);
        }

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
