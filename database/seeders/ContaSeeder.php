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
                'cpf' => '11111111111',
                'data_nascimento' => '1998-05-15',
                'email' => 'cliente@readydrink.com',
                'tipo' => 'cliente',
                'password' => 'Cliente@12345',
                'cep' => '01310100',
                'rua' => 'Avenida Paulista',
                'numero' => '1000',
                'complemento' => 'Apto 12',
                'bairro' => 'Bela Vista',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
            ],
            [
                'name' => 'Vendedor Central',
                'cpf' => '22222222222',
                'data_nascimento' => '1992-08-20',
                'email' => 'vendedor@readydrink.com',
                'tipo' => 'vendedor',
                'password' => 'Vendedor@12345',
                'cep' => '04538132',
                'rua' => 'Avenida Brigadeiro Faria Lima',
                'numero' => '2000',
                'complemento' => 'Sala 4',
                'bairro' => 'Jardim Paulistano',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
            ],
            [
                'name' => 'Distribuidora Nacional',
                'cpf' => '33333333333',
                'data_nascimento' => '1990-03-10',
                'email' => 'distribuidora@readydrink.com',
                'tipo' => 'distribuidora',
                'password' => 'Distribuidora@12345',
                'cep' => '05001000',
                'rua' => 'Rua Guaicurus',
                'numero' => '500',
                'complemento' => 'Galpão B',
                'bairro' => 'Lapa',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
            ],
        ];

        foreach ($contas as $conta) {
            User::updateOrCreate(
                ['email' => $conta['email']],
                [
                    'name' => $conta['name'],
                    'cpf' => $conta['cpf'],
                    'data_nascimento' => $conta['data_nascimento'],
                    'tipo' => $conta['tipo'],
                    'email_verified_at' => now(),
                    'password' => Hash::make($conta['password']),
                    'cep' => $conta['cep'],
                    'rua' => $conta['rua'],
                    'numero' => $conta['numero'],
                    'complemento' => $conta['complemento'],
                    'bairro' => $conta['bairro'],
                    'cidade' => $conta['cidade'],
                    'estado' => $conta['estado'],
                ]
            );
        }
    }
}