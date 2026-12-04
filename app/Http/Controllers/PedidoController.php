<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    /** Meus pedidos: só os do usuário logado, 10 por página (a compra acontece no CarrinhoController) */
    public function index(Request $request)
    {
        // Distribuidora não compra, então não tem "Meus pedidos". Ela usa a tela
        // de pedidos recebidos dentro do painel administrativo.
        abort_unless($request->user()->podeComprar(), 403);

        $pedidos = Pedido::with('itens')
            ->where('user_id', $request->user()->id)
            ->whereNull('oculto_cliente_em')
            ->latest()
            ->paginate(10);

        $temEntregues = Pedido::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'entregue')
            ->whereNull('oculto_cliente_em')
            ->exists();

        return view('pedidos.index', compact('pedidos', 'temEntregues'));
    }
}
