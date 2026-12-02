<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Visão geral de desempenho (GET /admin?periodo=semana|mes|ano) */
    public function __invoke(Request $request)
    {
        $periodo = $request->query('periodo', 'mes');
        $usuario = $request->user();
        $ehAdmin = $usuario->isAdmin();
        $meusProdutos = $usuario->produtos()->pluck('id');

        $inicio = match ($periodo) {
            'semana' => now()->subWeek(),
            'ano' => now()->subYear(),
            default => now()->subMonth(),
        };

        // Pedidos do período, sem os cancelados. O ADM vê tudo; os demais só pedidos com produtos próprios.
        $pedidos = Pedido::where('created_at', '>=', $inicio)
            ->where('status', '!=', 'cancelado')
            ->when(! $ehAdmin, fn ($q) => $q->whereHas('itens', fn ($i) => $i->whereIn('produto_id', $meusProdutos)));

        // Produtos mais vendidos no período
        $top = PedidoItem::whereHas('pedido', fn ($q) => $q->where('status', '!=', 'cancelado')->where('created_at', '>=', $inicio))
            ->when(! $ehAdmin, fn ($q) => $q->whereIn('produto_id', $meusProdutos))
            ->selectRaw('produto_id, max(nome) as nome, sum(quantidade) as vendidos')
            ->groupBy('produto_id')
            ->orderByDesc('vendidos')
            ->take(5)
            ->get();

        // Produtos inativos e clientes cadastrados no período
        $faltando = Produto::where('ativo', false)
            ->when(! $ehAdmin, fn ($q) => $q->where('user_id', $usuario->id))
            ->count();

        $clientes = $ehAdmin
            ? User::where('tipo', 'cliente')
            : User::whereHas('pedidos', fn ($pedido) => $pedido
                ->whereHas('itens', fn ($item) => $item->whereIn('produto_id', $meusProdutos)));

        $novosClientes = (clone $clientes)->where('created_at', '>=', $inicio)->count();

        // Gastos considerados: frete e desconto concedidos nos pedidos do período
        $gastos = $pedidos->sum('frete') + $pedidos->sum('desconto');

        return view('admin.dashboard', [
            'periodo' => $periodo,
            'totalPedidos' => $pedidos->count(),
            'vendas' => $pedidos->sum('total'),
            'gastos' => $gastos,
            'novos' => Pedido::where('status', 'pendente')
                ->when(! $ehAdmin, fn ($q) => $q->whereHas('itens', fn ($i) => $i->whereIn('produto_id', $meusProdutos)))
                ->count(),
            'clientes' => $clientes->count(),
            'novosClientes' => $novosClientes,
            'publicados' => Produto::where('ativo', true)
                ->when(! $ehAdmin, fn ($q) => $q->where('user_id', $usuario->id))
                ->count(),
            'faltando' => $faltando,
            'top' => $top,
        ]);
    }
}
