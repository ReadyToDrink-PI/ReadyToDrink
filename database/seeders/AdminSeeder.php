<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@readydrink.com'],
            [
                'name' => 'Administrador',
                'cpf' => '99999999999',
                'data_nascimento' => '1995-01-01',
                'tipo' => 'admin',
                'email_verified_at' => now(),
                'password' => 'Admin@12345',
                'cep' => '01001000',
                'rua' => 'Praça da Sé',
                'numero' => '100',
                'complemento' => null,
                'bairro' => 'Sé',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
            ]
        );
    }
}