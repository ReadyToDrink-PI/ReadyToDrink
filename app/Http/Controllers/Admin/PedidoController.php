<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PedidoController extends Controller
{
    /** Todos os pedidos, com filtro por status (GET /admin/pedidos?status=recebido) */
    public function index(Request $request)
    {
        $usuario = $request->user();
        $ehAdmin = $usuario->isAdmin();
        $meusProdutos = $usuario->produtos()->pluck('id');

        // LA� o filtro da URL; se nA�o vier nada, mostra todos os status.
        $status = $request->query('status');

        $pedidos = Pedido::with([
            'user',
            'itens' => fn ($q) => $ehAdmin ? $q : $q->whereIn('produto_id', $meusProdutos),
        ])
            ->when(! $ehAdmin, fn ($q) => $q
                ->whereHas('itens', fn ($i) => $i->whereIn('produto_id', $meusProdutos))
                ->whereNull('oculto_distribuidora_em'))
            ->when($status && isset(Pedido::STATUS[$status]), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString(); // mantAcm ?status=... nos links de paginaAA�o

        // O ADM tem uma tela prA3pria, com dados do cliente e troca de status.
        return view('admin.pedidos.index', compact('pedidos', 'status'));
    }

    /** Muda o status do pedido (Recebido -> Preparando -> Pronto -> Entregue / Cancelado) */
    public function update(Request $request, Pedido $pedido)
    {
        abort_unless($request->user()->isAdmin(), 403);

        // Rule::in garante que sA3 os status existentes em Pedido::STATUS sA�o aceitos.
        $dados = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pedido::STATUS))],
        ]);

        $statusAnterior = $pedido->status;
        $statusNovo = $dados['status'];

        if ($statusAnterior !== $statusNovo) {
            $pedido->update($dados);

            $cliente = $pedido->user;
            if ($cliente) {
                $jaNotificado = $cliente->notifications()
                    ->where('type', OrderStatusUpdatedNotification::class)
                    ->where('data->pedido_id', $pedido->id)
                    ->where('data->status_novo', $statusNovo)
                    ->exists();

                if (! $jaNotificado) {
                    $cliente->notify(new OrderStatusUpdatedNotification($pedido, $statusAnterior, $statusNovo));
                }
            }
        }

        return back()->with('sucesso', "Pedido #{$pedido->id} agora está: ".Pedido::STATUS[$statusNovo].'.');
    }
}
