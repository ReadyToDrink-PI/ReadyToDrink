<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ContaSeeder extends Seeder
{
    /**
     * Contas de demonstração para os perfis do sistema.
     *
     * Podem acessar o painel e cadastrar produtos: vendedor e distribuidora.
     * Somente consulta: cliente. O admin vem do AdminSeeder.
     */
    public function run(): void
    {
        $contas = [
            [
                'name' => 'Cliente Demonstração',
                'email' => 'cliente@readydrink.com',
                'tipo' => 'cliente',
                'password' => 'Cliente@12345',
            ],
            [
                'name' => 'Vendedor Central',
                'email' => 'vendedor@readydrink.com',
                'tipo' => 'vendedor',
                'password' => 'Vendedor@12345',
            ],
            [
                'name' => 'Distribuidora Nacional',
                'email' => 'distribuidora@readydrink.com',
                'tipo' => 'distribuidora',
                'password' => 'Distribuidora@12345',
            ],
        ];

        foreach ($contas as $conta) {
            User::updateOrCreate(
                ['email' => $conta['email']],
                [
                    'name' => $conta['name'],
                    'tipo' => $conta['tipo'],
                    'email_verified_at' => now(),
                    'password' => Hash::make($conta['password']),
                ]
            );
        }
    }
}
