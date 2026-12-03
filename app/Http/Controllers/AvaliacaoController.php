<?php

namespace App\Http\Controllers;

use App\Models\Avaliacao;
use App\Models\Produto;
use Illuminate\Http\Request;

class AvaliacaoController extends Controller
{
    /** Publica um novo comentário/avaliação do usuário logado: nota de 1 a 5 e comentário opcional */
    public function store(Request $request, Produto $produto)
    {
        abort_if(! $request->user()->podeComprar(), 403);
        abort_if(! $produto->ativo, 404);

        $dados = $request->validateWithBag('avaliacao', [
            'nota' => ['required', 'integer', 'between:1,5'],
            'comentario' => ['nullable', 'string', 'max:500'],
        ], [
            'nota.required' => 'Escolha de 1 a 5 estrelas.',
            'nota.between' => 'A nota precisa ser de 1 a 5.',
            'comentario.max' => 'O comentário pode ter no máximo 500 letras.',
        ]);

        $comentario = $dados['comentario'] ?? null;

        // Clique duplo no botão envia o mesmo formulário duas vezes: ignora a repetição
        // idêntica feita há poucos segundos, mas permite novos comentários normalmente.
        $repetido = $produto->avaliacoes()
            ->where('user_id', $request->user()->id)
            ->where('nota', $dados['nota'])
            ->where('comentario', $comentario)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();

        if (! $repetido) {
            Avaliacao::create([
                'produto_id' => $produto->id,
                'user_id' => $request->user()->id,
                'nota' => $dados['nota'],
                'comentario' => $comentario,
            ]);
        }

        return redirect(route('produto.show', $produto).'#avaliacoes')->with('sucesso', 'Obrigado pela sua avaliação!');
    }

    /** Apagar: só o autor (ou quem gerencia a loja) */
    public function destroy(Request $request, Avaliacao $avaliacao)
    {
        abort_if($avaliacao->user_id !== $request->user()->id && ! $request->user()->isAdmin(), 403);

        $produtoId = $avaliacao->produto_id;
        $avaliacao->delete();

        return redirect(route('produto.show', $produtoId).'#avaliacoes')->with('sucesso', 'Avaliação removida.');
    }
}
