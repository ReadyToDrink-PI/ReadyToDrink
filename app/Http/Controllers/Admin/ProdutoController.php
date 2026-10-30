<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    /** LISTAR: catálogo com busca (nome ou tag), filtro de categoria e paginação */
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca'));
        $categoria = $request->query('categoria');

        $produtos = Produto::with(['categoria', 'tags'])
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
        return view('admin.produtos.create', [
            'produto' => new Produto(['ativo' => true]),
            'categorias' => Categoria::orderBy('nome')->get(),
            'tags' => Tag::orderBy('nome')->get(),
        ]);
    }

    /** CRIAR (salvar) */
    public function store(ProdutoRequest $request): RedirectResponse
    {
        // dadosDoFormulario() valida os campos e já salva a imagem no disco "public".
        // O nome do campo é "imagem" (definido no ProdutoRequest e no formulário).
        $produto = Produto::create($this->dadosDoFormulario($request));

        // Liga as tags marcadas no formulário (tabela pivot produto_tag).
        $produto->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto criado com sucesso.');
    }

    /** EDITAR (formulário) */
    public function edit(Produto $produto): View
    {
        return view('admin.produtos.edit', [
            'produto' => $produto->load('tags'),
            'categorias' => Categoria::orderBy('nome')->get(),
            'tags' => Tag::orderBy('nome')->get(),
        ]);
    }

    /** EDITAR (salvar) */
    public function update(ProdutoRequest $request, Produto $produto): RedirectResponse
    {
        // O {produto} da URL vira o $produto automaticamente (route model binding).
        // Ao passar $produto, dadosDoFormulario() sabe qual imagem antiga apagar.
        $produto->update($this->dadosDoFormulario($request, $produto));

        // sync() remove as tags desmarcadas e adiciona as novas.
        $produto->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto atualizado com sucesso.');
    }

    /** EXCLUIR: apaga o produto e a imagem dele */
    public function destroy(Produto $produto): RedirectResponse
    {
        // Remove o arquivo da pasta storage/app/public para não deixar lixo.
        if ($produto->imagem) {
            Storage::disk('public')->delete($produto->imagem);
        }

        $produto->delete(); // as ligações com as tags somem sozinhas (cascade)

        return redirect()->route('admin.produtos.index')->with('sucesso', 'Produto excluído.');
    }

    /**
     * Junta os campos do formulário e trata a imagem (enviar nova / remover).
     */
    private function dadosDoFormulario(ProdutoRequest $request, ?Produto $produto = null): array
    {
        $dados = $request->safe()->only(['nome', 'descricao', 'preco', 'categoria_id']);

        // Checkbox desmarcado não é enviado pelo navegador, por isso boolean()
        $dados['destaque'] = $request->boolean('destaque');
        $dados['ativo'] = $request->boolean('ativo');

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
     * Transforma "whisky, importado, 12 anos" em tags e liga ao produto.
     * Tags novas são criadas; as que o produto não tem mais são desligadas.
     */
    private function sincronizarTags(Produto $produto, ?string $texto): void
    {
        $ids = collect(explode(',', (string) $texto))
            ->map(fn ($tag) => mb_substr(mb_strtolower(trim($tag)), 0, 30))
            ->filter()   // tira vazias
            ->unique()
            ->take(10)   // no máximo 10 tags por produto
            ->map(fn ($nome) => Tag::firstOrCreate(['nome' => $nome])->id);

        $produto->tags()->sync($ids);
    }
}
