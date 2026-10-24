<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Página inicial: manda direto para o login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Perfil do cliente: Ler (edit), Atualizar (update) e Excluir (destroy) a conta.
// Este é o "RUD" do CRUD - o "C" (Create) é o cadastro em /register.
Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Rotas do Breeze: /register, /login, /forgot-password, /reset-password...
require __DIR__.'/auth.php';