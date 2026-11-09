<?php

namespace App\Http\Controllers;

use App\Models\Avaliacao;
use App\Models\Produto;
use Illuminate\Http\Request;

class AvaliacaoController extends Controller
{
    /** Enviar (ou atualizar) a avaliação do usuário logado: nota de 1 a 5 e comentário opcional */
    public function store(Request $request, Produto $produto)
    {
        abort_if($request->user()->isAdmin(), 403); // quem gerencia a loja não avalia
        abort_if(! $produto->ativo, 404);

        $dados = $request->validateWithBag('avaliacao', [
            'nota'       => ['required', 'integer', 'between:1,5'],
            'comentario' => ['nullable', 'string', 'max:500'],
        ], [
            'nota.required'    => 'Escolha de 1 a 5 estrelas.',
            'nota.between'     => 'A nota precisa ser de 1 a 5.',
            'comentario.max'   => 'O comentário pode ter no máximo 500 letras.',
        ]);

        // updateOrCreate: se a pessoa já avaliou, atualiza; se não, cria
        Avaliacao::updateOrCreate(
            ['produto_id' => $produto->id, 'user_id' => $request->user()->id],
            ['nota' => $dados['nota'], 'comentario' => $dados['comentario'] ?? null]
        );

        return redirect(route('produto.show', $produto) . '#avaliacoes')->with('sucesso', 'Obrigado pela sua avaliação!');
    }

    /** Apagar: só o autor (ou quem gerencia a loja) */
    public function destroy(Request $request, Avaliacao $avaliacao)
    {
        abort_if($avaliacao->user_id !== $request->user()->id && ! $request->user()->isAdmin(), 403);

        $produtoId = $avaliacao->produto_id;
        $avaliacao->delete();

        return redirect(route('produto.show', $produtoId) . '#avaliacoes')->with('sucesso', 'Avaliação removida.');
    }
}