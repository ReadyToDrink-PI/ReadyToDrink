<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PedidoController extends Controller
{
    /** Todos os pedidos, com filtro por status (GET /admin/pedidos?status=recebido) */
    public function index(Request $request)
    {
        // Lê o filtro da URL; se não vier nada, mostra todos os status.
        $status = $request->query('status');

        $pedidos = Pedido::with(['user', 'itens']) // evita consultas extras para cliente e itens
            ->when($status && isset(Pedido::STATUS[$status]), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString(); // mantém ?status=... nos links de paginação

        // O admin tem uma tela própria, com dados do cliente e troca de status.
        return view('admin.pedidos.index', compact('pedidos', 'status'));
    }

    /** Muda o status do pedido (Recebido -> Preparando -> Pronto -> Entregue / Cancelado) */
    public function update(Request $request, Pedido $pedido)
    {
        // Rule::in garante que só os status existentes em Pedido::STATUS são aceitos.
        $dados = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pedido::STATUS))],
        ]);

        $pedido->update($dados);

        return back()->with('sucesso', "Pedido #{$pedido->id} agora está: ".Pedido::STATUS[$dados['status']].'.');
    }
}
