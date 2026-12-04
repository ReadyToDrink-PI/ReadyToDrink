<?php

namespace App\Http\Controllers;

use App\Models\CarrinhoItem;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CarrinhoController extends Controller
{
    // Regras da loja: troque os valores aqui
    private const FRETE = 10.00;

    private const FRETE_GRATIS_ACIMA = 60.00;

    private const CUPONS = ['DRINKS10' => 10];

    private function garantirQuePodeComprar(Request $request): void
    {
        abort_if(! $request->user()->podeComprar(), 403);
    }

    private function itens(Request $request)
    {
        return CarrinhoItem::with('produto.categoria', 'produto.user')
            ->where('user_id', $request->user()->id)
            ->whereHas('produto', fn ($q) => $q->where('ativo', true))
            ->oldest()
            ->get();
    }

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

    public function index(Request $request)
    {
        $this->garantirQuePodeComprar($request);

        $itens = $this->itens($request);
        $cupom = session('cupom');

        return view('cart', ['itens' => $itens, 'cupom' => $cupom] + $this->resumo($itens, $cupom));
    }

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

        if ($request->expectsJson()) {
            return response()->json([
                'mensagem' => "{$produto->nome} foi para o carrinho.",
                'quantidade' => CarrinhoItem::where('user_id', $request->user()->id)->sum('quantidade'),
            ]);
        }

        if ($request->input('ir') === 'carrinho') {
            return redirect()->route('cart');
        }

        return back()->with('sucesso', "{$produto->nome} foi para o carrinho.");
    }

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

    public function remove(Request $request, CarrinhoItem $item)
    {
        $this->garantirQuePodeComprar($request);
        abort_if($item->user_id !== $request->user()->id, 403);

        $item->delete();

        return back()->with('sucesso', 'Item removido do carrinho.');
    }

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

        $pedido = DB::transaction(function () use ($request, $itens, $cupom, $conta, $entrega, $dados) {
            $pedido = Pedido::create([
                'user_id' => $request->user()->id,
                'status' => 'pendente',
                'total' => $conta['total'],
                'endereco' => $entrega,
                'frete' => $conta['frete'],
                'desconto' => $conta['desconto'],
                'cupom' => $cupom,
                'pagamento' => $dados['metodo'],
                'pago' => $dados['metodo'] === 'pix',
            ]);

            foreach ($itens as $item) {
                $pedido->itens()->create([
                    'produto_id' => $item->produto_id,
                    'nome' => $item->produto->nome,
                    'quantidade' => $item->quantidade,
                    'preco' => $item->produto->preco,
                ]);
            }

            CarrinhoItem::where('user_id', $request->user()->id)->delete();

            return $pedido->load('itens');
        });

        $this->notificarDonosDosProdutos($pedido, $itens);

        session()->forget(['cupom', 'entrega', 'pix_codigo']);

        return redirect()->route('pedidos.index')->with('sucesso', 'Pedido enviado! A loja vai confirmar em instantes.');
    }

    private function notificarDonosDosProdutos(Pedido $pedido, $itens): void
    {
        $agrupados = collect($itens)
            ->filter(fn ($item) => $item->produto && $item->produto->user_id)
            ->groupBy(fn ($item) => $item->produto->user_id);

        foreach ($agrupados as $donoId => $itensDono) {
            $dono = User::query()->find($donoId);
            if (! $dono) {
                continue;
            }

            $jaNotificado = $dono->notifications()
                ->where('type', NewOrderNotification::class)
                ->where('data->pedido_id', $pedido->id)
                ->exists();

            if ($jaNotificado) {
                continue;
            }

            $payloadItens = $itensDono->map(fn ($item) => [
                'nome' => $item->produto->nome,
                'quantidade' => (int) $item->quantidade,
            ])->values()->all();

            $dono->notify(new NewOrderNotification($pedido, $payloadItens));
        }
    }
}
