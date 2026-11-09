<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Dados que o filtro da página de bebidas usa: estabelecimento, origem, ingredientes e restrições */
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->string('estabelecimento')->nullable()->after('categoria_id');
            $table->string('origem', 20)->nullable()->after('estabelecimento'); // nacional | internacional
            $table->json('ingredientes')->nullable()->after('origem');          // ["gin", "limão"]
            $table->json('restricoes')->nullable()->after('ingredientes');      // ["zero lactose", "light"]
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn(['estabelecimento', 'origem', 'ingredientes', 'restricoes']);
        });
    }
};