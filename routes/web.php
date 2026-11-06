<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PedidoController as AdminPedidoController;
use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\EcommerceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas do site
|--------------------------------------------------------------------------
| Cada Route::get/post/... liga um endereço (URL) a um método de controller
| ou a uma função. O ->name() cria um apelido usado pelo route('nome') nas
| views, assim o link continua funcionando mesmo se a URL mudar.
*/

// ---------- PÚBLICO: qualquer visitante ----------
// GET / -> HomeController@index (home pública, sem exigir login)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/search', [EcommerceController::class, 'index'])->name('ecommerce');
// ---------- Depois do login: cada tipo vai para o seu lugar ----------
// GET /dashboard -> admin vai para o painel; cliente volta para a home.
Route::get('/dashboard', function () {
    // O ?-> evita o aviso de "possível null": o middleware 'auth' garante
    // que existe usuário, mas o editor não sabe disso ao analisar o arquivo.
    return redirect()->route(auth()->user()?->isAdmin() ? 'admin.dashboard' : 'home');
})->middleware('auth')->name('dashboard');

// ---------- LOGADO (cliente ou admin) ----------
// O middleware 'auth' bloqueia quem não está logado (redireciona para /login).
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
// 'auth' exige login e EnsureUserIsAdmin::class retorna 403 para clientes.
// prefix('admin') -> URLs começam com /admin; name('admin.') -> nomes começam com admin.
Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('clientes', [ClienteController::class, 'index'])->name('clientes.index');   // só lista

    // resource cria as rotas index, create, store, edit, update e destroy de uma vez.
    // except('show') remove a rota de visualizar um produto isolado (não usamos).
    Route::resource('produtos', ProdutoController::class)->except('show');

    // Cadastro de categorias e tags (usadas no formulário de produto)
    Route::resource('categorias', CategoriaController::class)->only(['index', 'store', 'destroy']);
    Route::resource('tags', TagController::class)->only(['store', 'destroy']);

    Route::get('pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');
    Route::patch('pedidos/{pedido}', [AdminPedidoController::class, 'update'])->name('pedidos.update');
});

// Rotas do Breeze: /register, /login, /forgot-password...
require __DIR__.'/auth.php';
