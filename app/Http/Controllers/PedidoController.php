<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Produto;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    /** Meus pedidos (só os do usuário logado) */
    public function index(Request $request)
    {
        $pedidos = $request->user()->pedidos()->with('itens')->latest()->get();

        return view('pedidos.index', compact('pedidos'));
    }

    /** Comprar: cria um pedido com 1 produto (rota protegida por "auth") */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'produto_id' => ['required', 'exists:produtos,id'],
            'quantidade' => ['required', 'integer', 'between:1,20'],
        ]);

        abort_if($request->user()->isAdmin(), 403); // admin gerencia, não compra

        $produto = Produto::where('ativo', true)->findOrFail($dados['produto_id']);

        $pedido = Pedido::create([
            'user_id' => $request->user()->id,
            'status'  => 'recebido',
            'total'   => $produto->preco * $dados['quantidade'],
        ]);

        $pedido->itens()->create([
            'produto_id' => $produto->id,
            'nome'       => $produto->nome,
            'quantidade' => $dados['quantidade'],
            'preco'      => $produto->preco,
        ]);

        return redirect()->route('pedidos.index')->with('sucesso', 'Pedido realizado! Acompanhe o status abaixo.');
    }
}