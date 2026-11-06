<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EcommerceController extends Controller
{
    /** Opções fixas de ingredientes (valor enviado => texto exibido). */
    public const INGREDIENTES_FIXOS = [
        'frutas cítricas' => 'Frutas Cítricas',
        'frutas vermelhas' => 'Frutas Vermelhas',
        'energético' => 'Energético',
        'chá' => 'Chá',
        'gás' => 'Gás',
    ];

    /**
     * Vitrine pública: pesquisa e filtros usam os produtos, categorias e tags do banco.
     */
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca', ''));
        $estabelecimento = trim((string) $request->query('establishment', ''));

        $categoriasSelecionadas = collect((array) $request->query('categories', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $origem = $request->query('origin');
        $origemSelecionada = is_string($origem) && in_array($origem, ['nacional', 'internacional'], true)
            ? $origem
            : null;

        $ingredientesSelecionados = $this->listaNormalizada($request->query('ingredients', []));
        $restricoesSelecionadas = $this->listaNormalizada($request->query('restrictions', []));

        $precoMin = $this->valorNumerico($request->query('price_min'));
        $precoMax = $this->valorNumerico($request->query('price_max'));

        if ($precoMin !== null && $precoMax !== null && $precoMin > $precoMax) {
            [$precoMin, $precoMax] = [$precoMax, $precoMin];
        }

        $faixa = Produto::query()
            ->where('ativo', true)
            ->selectRaw('MIN(preco) AS minimo, MAX(preco) AS maximo')
            ->first();

        $precoMinBanco = (float) ($faixa?->minimo ?? 0);
        $precoMaxBanco = (float) ($faixa?->maximo ?? 1000);

        if ($precoMaxBanco <= $precoMinBanco) {
            $precoMaxBanco = $precoMinBanco + 1;
        }

        $precoMinSelecionado = max($precoMinBanco, min($precoMaxBanco, $precoMin ?? $precoMinBanco));
        $precoMaxSelecionado = max($precoMinSelecionado, min($precoMaxBanco, $precoMax ?? $precoMaxBanco));

        $intervaloPreco = $precoMaxBanco - $precoMinBanco;
        $percentualMin = $intervaloPreco > 0
            ? (($precoMinSelecionado - $precoMinBanco) / $intervaloPreco) * 100
            : 0;
        $percentualMax = $intervaloPreco > 0
            ? (($precoMaxSelecionado - $precoMinBanco) / $intervaloPreco) * 100
            : 100;

        $produtos = Produto::query()
            ->with(['categoria', 'tags'])
            ->where('ativo', true)
            ->when($busca !== '', fn (Builder $query) => $this->aplicarBusca($query, $busca))
            ->when($categoriasSelecionadas !== [], fn (Builder $query) => $query->whereIn('categoria_id', $categoriasSelecionadas))
            ->when($precoMin !== null, fn (Builder $query) => $query->where('preco', '>=', $precoMin))
            ->when($precoMax !== null, fn (Builder $query) => $query->where('preco', '<=', $precoMax))
            ->when($estabelecimento !== '', fn (Builder $query) => $this->aplicarBusca($query, $estabelecimento))
            ->when($origemSelecionada !== null, fn (Builder $query) => $this->aplicarOrigem($query, $origemSelecionada))
            ->when(
                $ingredientesSelecionados !== [],
                fn (Builder $query) => $query->whereHas(
                    'tags',
                    fn (Builder $tag) => $tag->whereIn('nome', $ingredientesSelecionados)
                )
            )
            ->when(
                $restricoesSelecionadas !== [],
                fn (Builder $query) => $query->whereHas(
                    'tags',
                    fn (Builder $tag) => $tag->whereIn('nome', $restricoesSelecionadas)
                )
            )
            ->orderByDesc('destaque')
            ->orderBy('nome')
            ->paginate(9)
            ->withQueryString();

        $temFiltros = $busca !== ''
            || $estabelecimento !== ''
            || $categoriasSelecionadas !== []
            || $origemSelecionada !== null
            || $ingredientesSelecionados !== []
            || $restricoesSelecionadas !== []
            || $precoMin !== null
            || $precoMax !== null;

        // Diferencia "catálogo ainda vazio" de "nenhum resultado para os filtros".
        $catalogoVazio = Produto::query()->where('ativo', true)->doesntExist();

        return view('ecommerce', [
            'produtos' => $produtos,
            'catalogoVazio' => $catalogoVazio,
            'busca' => $busca,
            'estabelecimento' => $estabelecimento,
            'categorias' => Categoria::query()
                ->withCount(['produtos' => fn (Builder $query) => $query->where('ativo', true)])
                ->orderBy('nome')
                ->get(),
            'categoriasSelecionadas' => $categoriasSelecionadas,
            'origemSelecionada' => $origemSelecionada,
            'ingredientesFixos' => self::INGREDIENTES_FIXOS,
            'ingredientesSelecionados' => $ingredientesSelecionados,
            'ingredientesDinamicos' => array_values(array_diff(
                $ingredientesSelecionados,
                array_keys(self::INGREDIENTES_FIXOS)
            )),
            'restricoesSelecionadas' => $restricoesSelecionadas,
            'sugestoesIngredientes' => Tag::query()->orderBy('nome')->pluck('nome')->all(),
            'precoMinBanco' => $precoMinBanco,
            'precoMaxBanco' => $precoMaxBanco,
            'precoMinSelecionado' => $precoMinSelecionado,
            'precoMaxSelecionado' => $precoMaxSelecionado,
            'percentualMin' => $percentualMin,
            'percentualMax' => $percentualMax,
            'temFiltros' => $temFiltros,
        ]);
    }

    /** Pesquisa livre no nome, descrição, categoria e tags do produto. */
    private function aplicarBusca(Builder $query, string $termo): void
    {
        $partes = preg_split('/\s+/', trim($termo), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($partes === []) {
            return;
        }

        $query->where(function (Builder $consulta) use ($partes): void {
            foreach ($partes as $parte) {
                $consulta->where(function (Builder $busca) use ($parte): void {
                    $busca->where('nome', 'like', "%{$parte}%")
                        ->orWhere('descricao', 'like', "%{$parte}%")
                        ->orWhereHas('tags', fn (Builder $tag) => $tag->where('nome', 'like', "%{$parte}%"))
                        ->orWhereHas('categoria', fn (Builder $categoria) => $categoria->where('nome', 'like', "%{$parte}%"));
                });
            }
        });
    }

    /** Origem é identificada pelas tags salvas no banco (nacional, Brasil, importado...). */
    private function aplicarOrigem(Builder $query, string $origem): void
    {
        $termos = $origem === 'nacional'
            ? ['nacional', 'brasil', 'brasileir']
            : ['internacional', 'importad', 'estrangeir'];

        $query->whereHas('tags', function (Builder $tag) use ($termos): void {
            $tag->where(function (Builder $consulta) use ($termos): void {
                foreach ($termos as $termo) {
                    $consulta->orWhere('nome', 'like', "%{$termo}%");
                }
            });
        });
    }

    /**
     * @return array<int, string>
     */
    private function listaNormalizada(mixed $valor): array
    {
        return collect((array) $valor)
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->map(fn ($item) => mb_strtolower(trim($item)))
            ->unique()
            ->values()
            ->all();
    }

    private function valorNumerico(mixed $valor): ?float
    {
        return is_numeric($valor) ? (float) $valor : null;
    }
}
