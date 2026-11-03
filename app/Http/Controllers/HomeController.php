<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * Home pública: qualquer visitante acessa, sem login e sem confirmação de idade.
     * O menu da página (layouts.navigation) mostra as opções certas
     * para visitantes e para usuários logados.
     *
     * O conteúdo desta página é estático por enquanto. Quando os produtos
     * vindos do banco forem usados aqui, basta voltar a consultar os models.
     */
    public function index()
    {
        return view('home');
    }
}
