<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PedidoController as AdminPedidoController;
use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// ---------- PÚBLICO: qualquer visitante ----------
Route::get('/', [HomeController::class, 'index'])->name('home');

// ---------- Depois do login: cada tipo vai para o seu lugar ----------
Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'home');
})->middleware('auth')->name('dashboard');

// ---------- LOGADO (cliente ou admin) ----------
Route::middleware('auth')->group(function () {
    // Perfil: o próprio usuário edita os seus dados
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Compras do cliente
    Route::get('/meus-pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
});

// ---------- ADMIN ----------
Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('clientes', [ClienteController::class, 'index'])->name('clientes.index');   // só lista

    Route::resource('produtos', ProdutoController::class)->except('show');                 // criar, editar, excluir, publicar

    // Cadastro de categorias e tags (usadas no formulário de produto)
    Route::resource('categorias', CategoriaController::class)->only(['index', 'store', 'destroy']);
    Route::resource('tags', TagController::class)->only(['store', 'destroy']);

    Route::get('pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');
    Route::patch('pedidos/{pedido}', [AdminPedidoController::class, 'update'])->name('pedidos.update');
});

// Rotas do Breeze: /register, /login, /forgot-password...
require __DIR__.'/auth.php';