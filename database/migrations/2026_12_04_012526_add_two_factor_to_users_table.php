<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('two_factor_code')->nullable()->after('remember_token');
            $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code');
            $table->unsignedTinyInteger('two_factor_attempts')->default(0)->after('two_factor_expires_at');
            $table->timestamp('two_factor_last_sent_at')->nullable()->after('two_factor_attempts');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_last_sent_at');
        });

        // Usuários já existentes são considerados confirmados para não bloquear acessos legados.
        // Novos logins/cadastros passarão pelo fluxo de 2FA.
        DB::table('users')->whereNull('two_factor_confirmed_at')->update([
            'two_factor_confirmed_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_code',
                'two_factor_expires_at',
                'two_factor_attempts',
                'two_factor_last_sent_at',
                'two_factor_confirmed_at',
            ]);
        });
    }
};
