<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrinho_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produto_id')->constrained()->cascadeOnDelete(); // produto excluído sai do carrinho
            $table->unsignedSmallInteger('quantidade')->default(1);
            $table->timestamps();

            $table->unique(['user_id', 'produto_id']); // o mesmo produto não aparece duas vezes: só aumenta a quantidade
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrinho_itens');
    }
};