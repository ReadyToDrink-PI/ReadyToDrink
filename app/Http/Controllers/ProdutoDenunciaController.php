<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\ProdutoDenuncia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdutoDenunciaController extends Controller
{
    public function store(Request $request, Produto $produto): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && in_array($user->tipo, ['cliente', 'vendedor'], true), 403);
        abort_unless($produto->ativo && $produto->removido_por_denuncias_em === null, 404);

        $jaDenunciou = ProdutoDenuncia::query()
            ->where('produto_id', $produto->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($jaDenunciou) {
            return back()->with('erro', 'Denúncia já registrada para este produto.');
        }

        DB::transaction(function () use ($produto, $user): void {
            $denuncia = ProdutoDenuncia::query()->firstOrCreate([
                'produto_id' => $produto->id,
                'user_id' => $user->id,
            ]);

            if (! $denuncia->wasRecentlyCreated) {
                return;
            }

            $total = ProdutoDenuncia::query()->where('produto_id', $produto->id)->count();

            if ($total >= ProdutoDenuncia::LIMITE_REMOCAO && $produto->removido_por_denuncias_em === null) {
                $produto->forceFill([
                    'ativo' => false,
                    'removido_por_denuncias_em' => now(),
                ])->save();
            }
        });

        $mensagem = $produto->fresh()->foiRemovidoPorDenuncias()
            ? 'Denúncia registrada. Este produto atingiu o limite de denúncias e foi removido da disponibilidade.'
            : 'Denúncia registrada.';

        return back()->with('sucesso', $mensagem);
    }
}
