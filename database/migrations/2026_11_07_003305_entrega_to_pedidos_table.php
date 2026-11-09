<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Guarda no pedido o endereço, o frete e o cupom usados na compra */
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->text('endereco')->nullable()->after('total');
            $table->decimal('frete', 10, 2)->default(0)->after('endereco');
            $table->decimal('desconto', 10, 2)->default(0)->after('frete');
            $table->string('cupom', 30)->nullable()->after('desconto');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['endereco', 'frete', 'desconto', 'cupom']);
        });
    }
};