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

        $inicio = match ($periodo) {
            'semana' => now()->subWeek(),
            'ano'    => now()->subYear(),
            default  => now()->subMonth(),
        };

        // Pedidos do período, sem os cancelados
        $pedidos = Pedido::where('created_at', '>=', $inicio)->where('status', '!=', 'cancelado');

        // Produtos mais vendidos no período
        $top = PedidoItem::whereHas('pedido', fn ($q) => $q->where('status', '!=', 'cancelado')->where('created_at', '>=', $inicio))
            ->selectRaw('produto_id, max(nome) as nome, sum(quantidade) as vendidos')
            ->groupBy('produto_id')
            ->orderByDesc('vendidos')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'periodo'      => $periodo,
            'totalPedidos' => $pedidos->count(),
            'vendas'       => $pedidos->sum('total'),
            'novos'        => Pedido::where('status', 'recebido')->count(),
            'clientes'     => User::where('tipo', 'cliente')->count(),
            'publicados'   => Produto::where('ativo', true)->count(),
            'top'          => $top,
        ]);
    }
}