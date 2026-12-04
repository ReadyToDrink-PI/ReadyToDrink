<?php

namespace App\Console\Commands;

use App\Models\Pedido;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('pedidos:limpar-entregues-distribuidora')]
#[Description('Oculta pedidos entregues da listagem da distribuidora sem apagar histórico')]
class LimparPedidosEntreguesDistribuidora extends Command
{
    public function handle(): int
    {
        $atualizados = Pedido::query()
            ->where('status', 'entregue')
            ->whereNull('oculto_distribuidora_em')
            ->update(['oculto_distribuidora_em' => now()]);

        $this->info("Pedidos entregues ocultados da listagem da distribuidora: {$atualizados}");

        return self::SUCCESS;
    }
}
