<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PedidoController extends Controller
{
    /** Todos os pedidos, com filtro por status */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $pedidos = Pedido::with(['user', 'itens'])
            ->when($status && isset(Pedido::STATUS[$status]), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pedidos.index', compact('pedidos', 'status'));
    }

    /** Muda o status do pedido (Recebido -> Preparando -> Pronto -> Entregue / Cancelado) */
    public function update(Request $request, Pedido $pedido)
    {
        $dados = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pedido::STATUS))],
        ]);

        $pedido->update($dados);

        return back()->with('sucesso', "Pedido #{$pedido->id} agora está: " . Pedido::STATUS[$dados['status']] . '.');
    }
}