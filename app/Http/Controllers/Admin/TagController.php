<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /** Cadastrar tag */
    public function store(Request $request)
    {
        $request->validateWithBag('tag', [
            'nome' => ['required', 'string', 'max:30', 'unique:tags,nome'],
        ], [
            'nome.required' => 'Informe o nome da tag.',
            'nome.max'      => 'A tag pode ter no máximo 30 letras.',
            'nome.unique'   => 'Essa tag já existe.',
        ]);

        Tag::create(['nome' => mb_strtolower(trim($request->nome))]);

        return back()->with('sucesso', 'Tag cadastrada.');
    }

    /** Excluir tag: ela some de todos os produtos (a ligação na tabela produto_tag é apagada junto) */
    public function destroy(Tag $tag)
    {
        $tag->delete();

        return back()->with('sucesso', 'Tag excluída.');
    }
}