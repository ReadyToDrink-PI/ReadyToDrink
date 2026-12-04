<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PedidoLimpezaController extends Controller
{
    public function destroy(Request $request, Pedido $pedido): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && $user->podeComprar(), 403);
        abort_unless($pedido->user_id === $user->id, 403);

        if ($pedido->status !== 'entregue') {
            return back()->with('erro', 'Apenas pedidos entregues podem ser limpos do histórico.');
        }

        if ($pedido->oculto_cliente_em === null) {
            $pedido->forceFill(['oculto_cliente_em' => now()])->save();
        }

        return back()->with('sucesso', 'Pedido removido do seu histórico.');
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user && $user->podeComprar(), 403);

        Pedido::query()
            ->where('user_id', $user->id)
            ->where('status', 'entregue')
            ->whereNull('oculto_cliente_em')
            ->update(['oculto_cliente_em' => now()]);

        return back()->with('sucesso', 'Pedidos entregues foram removidos do seu histórico.');
    }
}
