<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /** Cadastrar tag (JSON para o modal do produto, redirect para a tela de tags) */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $dados = $request->validateWithBag('tag', [
            'nome' => ['required', 'string', 'max:30', 'unique:tags,nome'],
        ], [
            'nome.required' => 'Informe o nome da tag.',
            'nome.max' => 'A tag pode ter no máximo 30 letras.',
            'nome.unique' => 'Essa tag já existe.',
        ]);

        $tag = Tag::create(['nome' => mb_strtolower(trim($dados['nome']))]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $tag->id,
                'nome' => $tag->nome,
            ], 201);
        }

        return back()->with('sucesso', 'Tag cadastrada.');
    }

    /** Excluir tag: ela some de todos os produtos (a ligação na tabela produto_tag é apagada junto) */
    public function destroy(Tag $tag)
    {
        $tag->delete();

        return back()->with('sucesso', 'Tag excluída.');
    }
}
