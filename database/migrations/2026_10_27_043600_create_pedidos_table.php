<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('recebido'); // recebido, preparando, pronto, entregue, cancelado
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });

        Schema::create('pedido_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produto_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nome');                       // cópia do nome (continua certo se o produto for excluído)
            $table->unsignedSmallInteger('quantidade');
            $table->decimal('preco', 10, 2);              // preço unitário na hora da compra
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_itens');
        Schema::dropIfExists('pedidos');
    }
};
