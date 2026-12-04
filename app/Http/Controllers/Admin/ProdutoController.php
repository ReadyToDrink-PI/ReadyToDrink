<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\ProdutoImagem;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    /** LISTAR: catálogo com busca (nome ou tag), filtro de categoria e paginação */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Produto::class);

        $busca = trim((string) $request->query('busca'));
        $categoria = $request->query('categoria');

        $produtos = Produto::with(['categoria', 'tags'])
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->where('user_id', $request->user()->id))
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {
                    $q->where('nome', 'like', "%{$busca}%")
                        ->orWhereHas('tags', fn ($t) => $t->where('nome', 'like', "%{$busca}%"));
                });
            })
            ->when($categoria, fn ($query) => $query->where('categoria_id', $categoria))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.produtos.index', [
            'produtos' => $produtos,
            'categorias' => Categoria::orderBy('nome')->get(),
            'busca' => $busca,
            'categoria' => $categoria,
        ]);
    }

    /** CRIAR (formulário) */
    public function create(): View
    {
        Gate::authorize('create', Produto::class);

        return view('admin.produtos.create', [
            'produto' => new Produto(['ativo' => true]),
            'categorias' => Categoria::orderBy('nome')->get(),
            'tags' => Tag::orderBy('nome')->get(),
        ]);
    }

    /** CRIAR (salvar) */
    public function store(ProdutoRequest $request): RedirectResponse
    {
        Gate::authorize('create', Produto::class);

        $dados = $this->dadosDoFormulario($request);
        $dados['user_id'] = $request->user()->id;
        $dados['oficial'] = $request->user()->isAdmin(); // produto criado pelo ADM já nasce oficial

        $produto = Produto::create($dados);

        $this->sincronizarTags($request, $produto); // grava na tabela pivot produto_tag
        $this->sincronizarImagensAdicionais($request, $produto);

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto criado com sucesso.');
    }

    /** EDITAR (formulário) */
    public function edit(Produto $produto): View
    {
        Gate::authorize('update', $produto);

        return view('admin.produtos.edit', [
            'produto' => $produto->load('tags', 'imagens'),
            'categorias' => Categoria::orderBy('nome')->get(),
            'tags' => Tag::orderBy('nome')->get(),
        ]);
    }

    /** EDITAR (salvar) */
    public function update(ProdutoRequest $request, Produto $produto): RedirectResponse
    {
        Gate::authorize('update', $produto);

        $produto->update($this->dadosDoFormulario($request, $produto));

        $this->sincronizarTags($request, $produto); // grava na tabela pivot produto_tag
        $this->sincronizarImagensAdicionais($request, $produto);

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto atualizado com sucesso.');
    }

    /** EXCLUIR: apaga o produto e a imagem dele */
    public function destroy(Produto $produto): RedirectResponse
    {
        Gate::authorize('delete', $produto);

        if ($produto->imagem) {
            Storage::disk('public')->delete($produto->imagem);
        }

        $produto->imagens->each(function (ProdutoImagem $imagem): void {
            Storage::disk('public')->delete($imagem->caminho);
        });

        $produto->delete(); // as ligações com as tags e imagens somem sozinhas (cascade)

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto excluído.');
    }

    /**
     * Junta os campos do formulário e trata a imagem (enviar nova / remover).
     */
    private function dadosDoFormulario(ProdutoRequest $request, ?Produto $produto = null): array
    {
        $ehAdmin = $request->user()->isAdmin();

        $this->impedirCategoriaOficialDeNaoAdmin($request, $produto);

        $dados = $request->safe()->only(['nome', 'descricao', 'preco', 'quantidade', 'categoria_id', 'estabelecimento', 'origem']);

        // Destaque e selo oficial são classificações exclusivas do ADM. Quem não é
        // ADM mantém o que já estava definido, sem conseguir alterar pelo formulário.
        $dados['destaque'] = $ehAdmin
            ? $request->boolean('destaque')
            : (bool) ($produto?->destaque ?? false);

        if ($ehAdmin) {
            $dados['oficial'] = $request->boolean('oficial', (bool) ($produto?->oficial ?? false));
        }

        // Checkbox desmarcado não é enviado pelo navegador, por isso boolean()
        $dados['ativo'] = $request->boolean('ativo');

        // Listas usadas nos filtros: "gin, limão" vira ["gin", "limão"]
        $dados['ingredientes'] = collect(explode(',', (string) $request->ingredientes))
            ->map(fn ($i) => mb_substr(mb_strtolower(trim($i)), 0, 40))
            ->filter()->unique()->take(12)->values()->all();

        $dados['restricoes'] = array_values((array) $request->input('restricoes', []));

        if ($request->hasFile('imagem')) {
            if ($produto?->imagem) {
                Storage::disk('public')->delete($produto->imagem); // apaga a imagem antiga
            }
            $dados['imagem'] = $request->file('imagem')->store('produtos', 'public');
        } elseif ($produto && $request->boolean('remover_imagem')) {
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }
            $dados['imagem'] = null;
        }

        return $dados;
    }

    /**
     * Sincroniza as tags do produto. Distribuidora/vendedor não podem adicionar
     * tags que criam o selo OFICIAL, mas mantêm as que o ADM já atribuiu.
     */
    private function sincronizarTags(ProdutoRequest $request, Produto $produto): void
    {
        $ids = collect($request->input('tags', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique();

        if (! $request->user()->isAdmin()) {
            $idsOficiais = Tag::whereIn('id', $ids)
                ->get()
                ->filter(fn (Tag $tag) => $this->nomeIndicaOficial($tag->nome))
                ->pluck('id');

            $idsOficiaisJaAtribuidos = $produto->tags()
                ->whereIn('id', $idsOficiais)
                ->pluck('id');

            $ids = $ids
                ->diff($idsOficiais->diff($idsOficiaisJaAtribuidos))
                ->merge($idsOficiaisJaAtribuidos)
                ->unique();
        }

        $produto->tags()->sync($ids->all());
    }

    /**
     * Sincroniza as fotos adicionais do produto (até 4, além da principal).
     */
    private function sincronizarImagensAdicionais(ProdutoRequest $request, Produto $produto): void
    {
        $remover = collect((array) $request->input('remover_imagens', []))
            ->map(fn ($id) => (int) $id)
            ->filter();

        if ($remover->isNotEmpty()) {
            $produto->imagens()
                ->whereIn('id', $remover)
                ->get()
                ->each(function (ProdutoImagem $imagem): void {
                    Storage::disk('public')->delete($imagem->caminho);
                    $imagem->delete();
                });
        }

        $posicao = (int) $produto->imagens()->max('posicao');

        foreach ($request->file('imagens', []) as $arquivo) {
            $produto->imagens()->create([
                'caminho' => $arquivo->store('produtos', 'public'),
                'posicao' => ++$posicao,
            ]);
        }
    }

    /** Categoria com nome de "oficial/verificada" só pode ser usada pelo ADM. */
    private function impedirCategoriaOficialDeNaoAdmin(ProdutoRequest $request, ?Produto $produto): void
    {
        if ($request->user()->isAdmin()) {
            return;
        }

        $categoria = Categoria::find($request->input('categoria_id'));

        if (
            $categoria
            && $this->nomeIndicaOficial($categoria->nome)
            && (int) $categoria->id !== (int) ($produto?->categoria_id ?? 0)
        ) {
            throw ValidationException::withMessages([
                'categoria_id' => 'Somente o ADM pode usar categorias oficiais.',
            ]);
        }
    }

    /** Nomes de tag/categoria que ativam o selo OFICIAL do produto. */
    private function nomeIndicaOficial(string $nome): bool
    {
        return Str::contains(Str::ascii(mb_strtolower($nome)), ['oficial', 'oficiais', 'verificad']);
    }
}
