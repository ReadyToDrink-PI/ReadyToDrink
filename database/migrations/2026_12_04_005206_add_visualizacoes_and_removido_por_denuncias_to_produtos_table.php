<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->unsignedInteger('visualizacoes')->default(0)->after('ativo');
            $table->unsignedInteger('curtidas')->default(0)->after('visualizacoes');
            $table->timestamp('removido_por_denuncias_em')->nullable()->after('curtidas');
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn(['visualizacoes', 'curtidas', 'removido_por_denuncias_em']);
        });
    }
};
