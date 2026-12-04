<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoDetalheController extends Controller
{
    /** Página do produto (GET /produto/{produto}?nota=4): detalhes, avaliações e bebidas semelhantes */
    public function __invoke(Request $request, Produto $produto)
    {
        // Produto não publicado só aparece para o ADM ou para quem o cadastrou.
        $podeVerNaoPublicado = $produto->ativo
            || auth()->user()?->isAdmin()
            || (auth()->check() && $produto->user_id === auth()->id());

        abort_unless($podeVerNaoPublicado, 404);

        $produto->load(['categoria', 'tags', 'user:id,name,tipo']);
        $produto->loadCount('denuncias');

        if ($produto->ativo) {
            $produto->incrementQuietly('visualizacoes');
        }

        // Visitantes só veem bebida alcoólica depois de confirmar a idade.
        $respostaIdade = $request->cookie('maior18');
        $exigeIdade = ! auth()->check() && $produto->isAlcoolica() && $respostaIdade !== 'sim';

        if ($exigeIdade && $respostaIdade === 'nao') {
            return back();
        }

        // ---------- Avaliações ----------
        $total = $produto->avaliacoes()->count();
        $media = $total ? round($produto->avaliacoes()->avg('nota'), 1) : null;
        $porNota = $produto->avaliacoes()->selectRaw('nota, count(*) as qtd')->groupBy('nota')->pluck('qtd', 'nota'); // [5 => 12, 4 => 3...]

        $filtro = (int) $request->query('nota');   // ?nota=4 mostra só os comentários de 4 estrelas
        $filtro = ($filtro >= 1 && $filtro <= 5) ? $filtro : 0;

        $comentarios = $produto->avaliacoes()
            ->with('user')
            ->when($filtro, fn ($q) => $q->where('nota', $filtro))
            ->latest()
            ->take(20)
            ->get();

        $jaDenunciou = auth()->check()
            ? $produto->denuncias()->where('user_id', auth()->id())->exists()
            : false;

        return view('produto.show', [
            'produto' => $produto,
            'semelhantes' => $this->semelhantes($produto),
            'total' => $total,
            'media' => $media,
            'porNota' => $porNota,
            'filtro' => $filtro,
            'comentarios' => $comentarios,
            'exigeIdade' => $exigeIdade,
            'jaDenunciou' => $jaDenunciou,
        ]);
    }

    /**
     * Bebidas parecidas com a que está aberta. Cada produto ganha pontos:
     * mesma categoria (+3), cada tag em comum (+2), cada ingrediente em comum (+1),
     * mesma origem (+1) e preço até 30% parecido (+1). Aparecem os 4 com mais pontos.
     */
    private function semelhantes(Produto $produto)
    {
        $tagsDele = $produto->tags->pluck('id');
        $ingredientesDele = $produto->ingredientes ?? [];

        return Produto::with('tags')
            ->where('ativo', true)
            ->whereKeyNot($produto->id)
            ->get()
            ->map(function ($outro) use ($produto, $tagsDele, $ingredientesDele) {
                $pontos = 0;

                if ($outro->categoria_id === $produto->categoria_id) {
                    $pontos += 3;
                }

                $pontos += 2 * $outro->tags->pluck('id')->intersect($tagsDele)->count();
                $pontos += count(array_intersect($outro->ingredientes ?? [], $ingredientesDele));

                if ($produto->origem && $outro->origem === $produto->origem) {
                    $pontos += 1;
                }

                if ($produto->preco > 0 && abs($outro->preco - $produto->preco) / $produto->preco <= 0.3) {
                    $pontos += 1;
                }

                $outro->pontos = $pontos;

                return $outro;
            })
            ->filter(fn ($outro) => $outro->pontos > 0)   // só o que tem alguma semelhança
            ->sortByDesc('pontos')
            ->take(4)
            ->values();
    }
}
