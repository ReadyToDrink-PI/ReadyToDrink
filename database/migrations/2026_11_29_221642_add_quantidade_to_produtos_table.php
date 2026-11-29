<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Quantidade em estoque de cada produto (informada pelo administrador). */
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->unsignedInteger('quantidade')->default(0)->after('preco');
        });
    }

    /** Remove a quantidade do estoque. */
    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn('quantidade');
        });
    }
};
