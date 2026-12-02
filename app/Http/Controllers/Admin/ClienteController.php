<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /** Lista de usuários cadastrados: SÓ LEITURA. Cada um edita os próprios dados no perfil. */
    public function index(Request $request)
    {
        $busca = trim((string) $request->query('busca'));

        $clientes = User::query()
            ->when($busca !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$busca}%")->orWhere('email', 'like', "%{$busca}%")))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.clientes.index', compact('clientes', 'busca'));
    }
}
