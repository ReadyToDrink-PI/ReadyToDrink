<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use App\Models\ProdutoImagem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdutoFiscalizacaoController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $busca = trim((string) $request->query('busca'));
        $ordenar = (string) $request->query('ordenar', 'recentes');

        $ordenacoes = [
            'recentes' => ['created_at', 'desc'],
            'curtidas' => ['curtidas', 'desc'],
            'visualizacoes' => ['visualizacoes', 'desc'],
            'denuncias' => ['denuncias_count', 'desc'],
        ];

        [$coluna, $direcao] = $ordenacoes[$ordenar] ?? $ordenacoes['recentes'];

        $produtos = Produto::query()
            ->with(['user:id,name,tipo'])
            ->withCount('denuncias')
            ->when($busca !== '', fn ($query) => $query->where('nome', 'like', '%'.$busca.'%'))
            ->when($ordenar === 'recentes', fn ($query) => $query->latest(), fn ($query) => $query->orderBy($coluna, $direcao)->orderByDesc('id'))
            ->paginate(15)
            ->withQueryString();

        return view('admin.produtos.fiscalizacao', [
            'produtos' => $produtos,
            'busca' => $busca,
            'ordenar' => $ordenar,
        ]);
    }

    public function destroy(Request $request, Produto $produto): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $nome = $produto->nome;

        if ($produto->imagem) {
            Storage::disk('public')->delete($produto->imagem);
        }

        $produto->imagens->each(function (ProdutoImagem $imagem): void {
            Storage::disk('public')->delete($imagem->caminho);
        });

        $produto->delete();

        return redirect()
            ->route('admin.fiscalizacao.produtos.index')
            ->with('sucesso', "Produto \"{$nome}\" excluído com sucesso.");
    }
}
