<?php

namespace App\Http\Controllers;

use App\Models\CarrinhoItem;
use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CarrinhoController extends Controller
{
    // Regras da loja: troque os valores aqui
    private const FRETE = 10.00;               // frete cobrado...

    private const FRETE_GRATIS_ACIMA = 60.00; // ...a não ser que o subtotal chegue a este valor

    private const CUPONS = ['DRINKS10' => 10]; // código => % de desconto

    /** Só cliente, vendedor e ADM compram; distribuidora gerencia produtos. */
    private function garantirQuePodeComprar(Request $request): void
    {
        abort_if(! $request->user()->podeComprar(), 403);
    }

    /** Itens do carrinho do usuário (só de produtos ainda publicados) */
    private function itens(Request $request)
    {
        return CarrinhoItem::with('produto.categoria')
            ->where('user_id', $request->user()->id)
            ->whereHas('produto', fn ($q) => $q->where('ativo', true))
            ->oldest()
            ->get();
    }

    /** Faz as contas: subtotal, desconto do cupom, frete e total */
    private function resumo($itens, ?string $cupom): array
    {
        $subtotal = $itens->sum(fn ($i) => $i->produto->preco * $i->quantidade);
        $desconto = round($subtotal * (self::CUPONS[$cupom] ?? 0) / 100, 2);
        $frete = ($subtotal == 0 || $subtotal >= self::FRETE_GRATIS_ACIMA) ? 0 : self::FRETE;

        return [
            'subtotal' => $subtotal,
            'desconto' => $desconto,
            'frete' => $frete,
            'total' => $subtotal - $desconto + $frete,
        ];
    }

    /** Tela do carrinho */
    public function index(Request $request)
    {
        $this->garantirQuePodeComprar($request);

        $itens = $this->itens($request);
        $cupom = session('cupom');

        return view('cart', ['itens' => $itens, 'cupom' => $cupom] + $this->resumo($itens, $cupom));
    }

    /** Adicionar produto ("Comprar" do card e botões da página do produto) */
    public function add(Request $request)
    {
        $this->garantirQuePodeComprar($request);

        $dados = $request->validate([
            'produto_id' => ['required', 'exists:produtos,id'],
            'quantidade' => ['nullable', 'integer', 'between:1,20'],
        ]);

        $produto = Produto::where('ativo', true)->findOrFail($dados['produto_id']);

        $item = CarrinhoItem::firstOrNew(['user_id' => $request->user()->id, 'produto_id' => $produto->id]);
        $item->quantidade = min(20, ($item->quantidade ?? 0) + ($dados['quantidade'] ?? 1));
        $item->save();

        // Adição pelo card: responde em JSON para atualizar o contador sem sair da página.
        if ($request->expectsJson()) {
            return response()->json([
                'mensagem' => "{$produto->nome} foi para o carrinho.",
                'quantidade' => CarrinhoItem::where('user_id', $request->user()->id)->sum('quantidade'),
            ]);
        }

        // ir=carrinho abre o carrinho; qualquer outro valor só adiciona e continua na página
        if ($request->input('ir') === 'carrinho') {
            return redirect()->route('cart');
        }

        return back()->with('sucesso', "{$produto->nome} foi para o carrinho.");
    }

    /** Mudar a quantidade (botões + e -). Quantidade 0 remove o item. */
    public function update(Request $request, CarrinhoItem $item)
    {
        $this->garantirQuePodeComprar($request);
        abort_if($item->user_id !== $request->user()->id, 403);

        $dados = $request->validate(['quantidade' => ['required', 'integer', 'between:0,20']]);

        if ($dados['quantidade'] < 1) {
            $item->delete();

            return back()->with('sucesso', 'Item removido do carrinho.');
        }

        $item->update($dados);

        return back();
    }

    /** Botão "Remover" */
    public function remove(Request $request, CarrinhoItem $item)
    {
        $this->garantirQuePodeComprar($request);
        abort_if($item->user_id !== $request->user()->id, 403);

        $item->delete();

        return back()->with('sucesso', 'Item removido do carrinho.');
    }

    /** Aplicar ou tirar cupom (campo vazio = tirar) */
    public function cupom(Request $request)
    {
        $this->garantirQuePodeComprar($request);

        $codigo = strtoupper(trim((string) $request->cupom));

        if ($codigo === '') {
            session()->forget('cupom');

            return back()->with('sucesso', 'Cupom removido.');
        }

        if (! isset(self::CUPONS[$codigo])) {
            return back()->with('erro', 'Cupom inválido.');
        }

        session(['cupom' => $codigo]);

        return back()->with('sucesso', "Cupom {$codigo} aplicado!");
    }

    /** Botão "Comprar" do carrinho: guarda o endereço e segue para a tela de pagamento */
    public function checkout(Request $request)
    {
        $this->garantirQuePodeComprar($request);

        $request->validate([
            'endereco' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'endereco.required' => 'Informe o endereço da entrega.',
            'endereco.min' => 'Informe o endereço completo (rua, número, bairro e cidade).',
        ]);

        if ($this->itens($request)->isEmpty()) {
            return redirect()->route('cart')->with('erro', 'Seu carrinho está vazio.');
        }

        session(['entrega' => $request->endereco]);

        return redirect()->route('payment');
    }

    /** Tela de pagamento (GET /pagamento) */
    public function pagamento(Request $request)
    {
        $this->garantirQuePodeComprar($request);

        $itens = $this->itens($request);
        $entrega = session('entrega');

        if ($itens->isEmpty()) {
            return redirect()->route('cart')->with('erro', 'Seu carrinho está vazio.');
        }

        if (! $entrega) {
            return redirect()->route('cart')->with('erro', 'Informe o endereço da entrega.');
        }

        $cupom = session('cupom');

        // Código Pix de DEMONSTRAÇÃO (não é um Pix de verdade). Fica guardado para não mudar a cada visita.
        if (! session()->has('pix_codigo')) {
            session(['pix_codigo' => 'PIX-DEMO-'.strtoupper(Str::random(28))]);
        }

        return view('pagamento', [
            'itens' => $itens,
            'entrega' => $entrega,
            'cupom' => $cupom,
            'pixCodigo' => session('pix_codigo'),
        ] + $this->resumo($itens, $cupom));
    }

    /** Botão "Confirmar pedido" da tela de pagamento: cria o pedido como PENDENTE para o admin analisar */
    public function confirmar(Request $request)
    {
        $this->garantirQuePodeComprar($request);

        $dados = $request->validate([
            'metodo' => ['required', Rule::in(array_keys(Pedido::PAGAMENTOS))],
        ], [
            'metodo.required' => 'Escolha a forma de pagamento.',
            'metodo.in' => 'Forma de pagamento inválida.',
        ]);

        $itens = $this->itens($request);
        $entrega = session('entrega');

        if ($itens->isEmpty() || ! $entrega) {
            return redirect()->route('cart')->with('erro', 'Revise o carrinho e o endereço antes de pagar.');
        }

        $cupom = session('cupom');
        $conta = $this->resumo($itens, $cupom);

        DB::transaction(function () use ($request, $itens, $cupom, $conta, $entrega, $dados) {
            $pedido = Pedido::create([
                'user_id' => $request->user()->id,
                'status' => 'pendente',            // acabou de ser feito: o admin ainda vai analisar
                'total' => $conta['total'],
                'endereco' => $entrega,
                'frete' => $conta['frete'],
                'desconto' => $conta['desconto'],
                'cupom' => $cupom,
                'pagamento' => $dados['metodo'],
                'pago' => $dados['metodo'] === 'pix', // Pix de demonstração conta como pago
            ]);

            foreach ($itens as $item) {
                $pedido->itens()->create([
                    'produto_id' => $item->produto_id,
                    'nome' => $item->produto->nome,
                    'quantidade' => $item->quantidade,
                    'preco' => $item->produto->preco,
                ]);
            }

            CarrinhoItem::where('user_id', $request->user()->id)->delete(); // esvazia o carrinho
        });

        session()->forget(['cupom', 'entrega', 'pix_codigo']);

        return redirect()->route('pedidos.index')->with('sucesso', 'Pedido enviado! A loja vai confirmar em instantes.');
    }
}
