<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class EcommerceController extends Controller
{
    /** Ingredientes que aparecem como caixinhas fixas no filtro: valor => texto na tela */
    private const INGREDIENTES_FIXOS = [
        'frutas cítricas'  => 'Frutas Cítricas',
        'frutas vermelhas' => 'Frutas Vermelhas',
        'energético'       => 'Energético',
        'gin'              => 'Gin',
        'vodka'            => 'Vodka',
        'rum'              => 'Rum',
    ];

    private const RESTRICOES = ['zero lactose', 'light', 'diet'];

    /** Catálogo com busca e todos os filtros (categorias, preço, estabelecimento, origem, ingredientes, restrições) */
    public function index(Request $request)
    {
        // ---------- O que a pessoa escolheu ----------
        $busca           = trim((string) $request->query('busca'));
        $estabelecimento = trim((string) $request->query('establishment'));
        $origem          = in_array($request->query('origin'), ['nacional', 'internacional'], true) ? $request->query('origin') : null;

        $categoriasSelecionadas   = array_map('intval', array_filter((array) $request->query('categories')));
        $ingredientesSelecionados = $this->lista($request->query('ingredients'));
        $restricoesSelecionadas   = array_values(array_intersect($this->lista($request->query('restrictions')), self::RESTRICOES));

        // ---------- Faixa de preço (menor e maior preço publicados) ----------
        $precoMinBanco = (float) Produto::where('ativo', true)->min('preco');
        $precoMaxBanco = (float) Produto::where('ativo', true)->max('preco');

        $precoMin = $this->preco($request->query('price_min'), $precoMinBanco, $precoMinBanco, $precoMaxBanco);
        $precoMax = $this->preco($request->query('price_max'), $precoMaxBanco, $precoMinBanco, $precoMaxBanco);

        if ($precoMin > $precoMax) {
            [$precoMin, $precoMax] = [$precoMax, $precoMin];
        }

        // Posição (em %) das bolinhas do slider
        $faixa         = max($precoMaxBanco - $precoMinBanco, 0.01);
        $percentualMin = round(($precoMin - $precoMinBanco) / $faixa * 100, 2);
        $percentualMax = round(($precoMax - $precoMinBanco) / $faixa * 100, 2);

        // ---------- Consulta ----------
        $query = Produto::with(['categoria', 'tags'])
            ->where('ativo', true)
            ->when($busca !== '', function ($q) use ($busca) {
                $q->where(function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                      ->orWhereHas('tags', fn ($t) => $t->where('nome', 'like', "%{$busca}%"));
                });
            })
            ->when($categoriasSelecionadas, fn ($q) => $q->whereIn('categoria_id', $categoriasSelecionadas))
            ->when($precoMin > $precoMinBanco, fn ($q) => $q->where('preco', '>=', $precoMin))
            ->when($precoMax < $precoMaxBanco, fn ($q) => $q->where('preco', '<=', $precoMax))
            ->when($estabelecimento !== '', fn ($q) => $q->where('estabelecimento', 'like', "%{$estabelecimento}%"))
            ->when($origem, fn ($q) => $q->where('origem', $origem));

        // O produto precisa ter TODOS os ingredientes e restrições marcados
        foreach ($ingredientesSelecionados as $ingrediente) {
            $query->whereJsonContains('ingredientes', $ingrediente);
        }
        foreach ($restricoesSelecionadas as $restricao) {
            $query->whereJsonContains('restricoes', $restricao);
        }

        $produtos = $query->latest()->paginate(9)->withQueryString();

        // Sugestões do campo "Pesquisar ingredientes": todos os ingredientes já cadastrados
        $sugestoes = Produto::where('ativo', true)->whereNotNull('ingredientes')
            ->pluck('ingredientes')->flatten()
            ->map(fn ($i) => mb_strtolower($i))->unique()->sort()->values();

        return view('ecommerce', [
            'produtos'      => $produtos,
            'busca'         => $busca,
            'catalogoVazio' => ! Produto::where('ativo', true)->exists(),
            'temFiltros'    => $busca !== '' || $estabelecimento !== '' || $origem !== null
                               || $categoriasSelecionadas || $ingredientesSelecionados || $restricoesSelecionadas
                               || $precoMin > $precoMinBanco || $precoMax < $precoMaxBanco,

            // usadas pelo layouts.filter
            'categorias'                => Categoria::orderBy('nome')->get(),
            'categoriasSelecionadas'    => $categoriasSelecionadas,
            'precoMinBanco'             => $precoMinBanco,
            'precoMaxBanco'             => $precoMaxBanco,
            'precoMinSelecionado'       => $precoMin,
            'precoMaxSelecionado'       => $precoMax,
            'percentualMin'             => max(0, min(100, $percentualMin)),
            'percentualMax'             => max(0, min(100, $percentualMax)),
            'estabelecimento'           => $estabelecimento,
            'origemSelecionada'         => $origem,
            'sugestoesIngredientes'     => $sugestoes,
            'ingredientesFixos'         => self::INGREDIENTES_FIXOS,
            'ingredientesSelecionados'  => $ingredientesSelecionados,
            'ingredientesDinamicos'     => array_values(array_diff($ingredientesSelecionados, array_keys(self::INGREDIENTES_FIXOS))),
            'restricoesSelecionadas'    => $restricoesSelecionadas,
        ]);
    }

    /** Página de um produto (GET /bebidas/{produto}): detalhes, ingredientes e produtos parecidos */
    public function show(Produto $produto)
    {
        // Produto despublicado só o admin enxerga
        abort_if(! $produto->ativo && ! auth()->user()?->isAdmin(), 404);

        $produto->load(['categoria', 'tags']);

        $relacionados = Produto::with('tags')
            ->where('ativo', true)
            ->where('categoria_id', $produto->categoria_id)
            ->whereKeyNot($produto->id)
            ->latest()
            ->take(4)
            ->get();

        return view('produto.show', compact('produto', 'relacionados'));
    }

    /** Transforma o que veio da URL em lista de textos minúsculos, sem repetir e sem vazios */
    private function lista(mixed $valor): array
    {
        return collect((array) $valor)
            ->map(fn ($v) => mb_strtolower(trim((string) $v)))
            ->filter()->unique()->values()->all();
    }

    /** Preço vindo da URL, dentro do mínimo e do máximo (se não for número, usa o padrão) */
    private function preco(mixed $valor, float $padrao, float $min, float $max): float
    {
        if (! is_numeric($valor)) {
            return $padrao;
        }

        return max($min, min($max, (float) $valor));
    }
}