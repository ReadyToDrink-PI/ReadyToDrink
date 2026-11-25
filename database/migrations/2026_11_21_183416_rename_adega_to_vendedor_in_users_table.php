<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Adega passou a se chamar Vendedor. */
    public function up(): void
    {
        DB::table('users')->where('tipo', 'adega')->update(['tipo' => 'vendedor']);
    }

    /** Reversão aproximada: cadastros feitos como vendedor não são distinguíveis dos antigos adegas. */
    public function down(): void
    {
        DB::table('users')->where('tipo', 'vendedor')->update(['tipo' => 'adega']);
    }
};
