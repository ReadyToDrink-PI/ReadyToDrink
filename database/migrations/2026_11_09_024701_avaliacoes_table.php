<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('nota');            // 1 a 5 estrelas
            $table->string('comentario', 500)->nullable();
            $table->timestamps();

            $table->unique(['produto_id', 'user_id']);       // cada pessoa avalia um produto uma vez (reenviar atualiza)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};