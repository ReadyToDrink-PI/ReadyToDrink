<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PedidoController as AdminPedidoController;
use App\Http\Controllers\Admin\ProdutoController;
use App\Http\Controllers\Admin\ProdutoFiscalizacaoController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\EcommerceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PedidoLimpezaController;
use App\Http\Controllers\ProdutoDenunciaController;
use App\Http\Controllers\ProdutoDetalheController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserCanAccessPanel;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// ---------- PÃšBLICO: qualquer visitante ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bebidas', [EcommerceController::class, 'index'])->name('ecommerce');
Route::get('/produto/{produto}', ProdutoDetalheController::class)->name('produto.show');
Route::view('/faq', 'faq')->name('faq');
Route::post('/contato', [ContatoController::class, 'enviar'])->middleware('throttle:5,1')->name('contato.enviar');

// ---------- Depois do login: cada tipo vai para o seu lugar ----------
Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->podeAcessarPainel() ? 'admin.dashboard' : 'home');
})->middleware(['auth', 'two-factor'])->name('dashboard');

// ---------- LOGADO (cliente ou admin) ----------
Route::middleware(['auth', 'two-factor'])->group(function () {
    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.address.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // AvaliaÃ§Ãµes e denÃºncias de produtos
    Route::post('/produto/{produto}/avaliar', [AvaliacaoController::class, 'store'])->name('produto.avaliar');
    Route::post('/produto/{produto}/denunciar', [ProdutoDenunciaController::class, 'store'])->name('produto.denunciar');
    Route::delete('/avaliacoes/{avaliacao}', [AvaliacaoController::class, 'destroy'])->name('avaliacao.destroy');

    // Meus pedidos
    Route::get('/meus-pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::delete('/meus-pedidos/entregues', [PedidoLimpezaController::class, 'destroyAll'])->name('pedidos.limpar-entregues');
    Route::delete('/meus-pedidos/{pedido}', [PedidoLimpezaController::class, 'destroy'])->name('pedidos.limpar');

    // Notificações
    Route::get('/notificacoes', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notificacoes/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::patch('/notificacoes/{notification}/lida', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notificacoes/lidas', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Carrinho e Checkout (Unificados e sem duplicatas)
    Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('cart');
    Route::post('/carrinho/adicionar', [CarrinhoController::class, 'add'])->name('cart.add');
    Route::post('/carrinho/cupom', [CarrinhoController::class, 'cupom'])->name('cart.coupon');

    // Envia o carrinho (com o endereÃ§o) e abre a tela de pagamento (POST)
    Route::post('/carrinho/finalizar', [CarrinhoController::class, 'checkout'])->name('cart.checkout');

    // Tela de pagamento (GET) e confirmaÃ§Ã£o do pedido (POST)
    Route::get('/carrinho/finalizar-pagamento', [CarrinhoController::class, 'pagamento'])->name('payment');
    Route::post('/carrinho/finalizar-pagamento', [CarrinhoController::class, 'confirmar'])->name('payment.confirm');

    Route::patch('/carrinho/{item}', [CarrinhoController::class, 'update'])->name('cart.update');
    Route::delete('/carrinho/{item}', [CarrinhoController::class, 'remove'])->name('cart.remove');
});

// ---------- PAINEL: distribuidora, vendedor e ADM ----------
Route::middleware(['auth', 'two-factor', EnsureUserCanAccessPanel::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    // Produtos: cada um gerencia os prÃ³prios; o ADM gerencia todos (ver ProdutoPolicy).
    Route::resource('produtos', ProdutoController::class)->except('show');

    // Categorias e tags podem ser criadas no formulÃ¡rio de produto por quem tem painel.
    Route::post('categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::post('tags', [TagController::class, 'store'])->name('tags.store');

    // Pedidos: a listagem Ã© filtrada pelos produtos do usuÃ¡rio; sÃ³ o ADM altera status.
    Route::get('pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');

    Route::middleware(EnsureUserIsAdmin::class)->group(function () {
        Route::get('clientes', [ClienteController::class, 'index'])->name('clientes.index');
        Route::get('fiscalizacao/produtos', [ProdutoFiscalizacaoController::class, 'index'])->name('fiscalizacao.produtos.index');
        Route::delete('fiscalizacao/produtos/{produto}', [ProdutoFiscalizacaoController::class, 'destroy'])->name('fiscalizacao.produtos.destroy');

        Route::get('categorias', [CategoriaController::class, 'index'])->name('categorias.index');
        Route::delete('categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
        Route::delete('tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');

        Route::patch('pedidos/{pedido}', [AdminPedidoController::class, 'update'])->name('pedidos.update');
    });
});

// Rotas do Breeze: /register, /login, /forgot-password...
require __DIR__.'/auth.php';
