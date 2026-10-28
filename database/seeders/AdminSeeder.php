<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Cria (ou atualiza) o primeiro administrador.
     * Rode com: php artisan db:seed --class=AdminSeeder
     * TROQUE a senha depois do primeiro acesso!
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@readydrink.com'],
            [
                'name'     => 'Administrador',
                'tipo'     => 'admin',
                'password' => Hash::make('Admin@12345'),
            ]
        );
    }
}