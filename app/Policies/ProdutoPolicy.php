<?php

namespace App\Policies;

use App\Models\Produto;
use App\Models\User;

class ProdutoPolicy
{
    /** Quem pode acessar a listagem de produtos do painel. */
    public function viewAny(User $user): bool
    {
        return $user->podeAcessarPainel();
    }

    /** ADM vê qualquer produto; os demais veem os próprios. */
    public function view(User $user, Produto $produto): bool
    {
        return $user->isAdmin()
            || ($user->podeAcessarPainel() && $produto->user_id === $user->id);
    }

    /** Cliente não cadastra produto. */
    public function create(User $user): bool
    {
        return $user->podeGerenciarProdutos();
    }

    /** ADM edita qualquer produto; distribuidora/vendedor só editam os próprios. */
    public function update(User $user, Produto $produto): bool
    {
        return $user->isAdmin()
            || ($user->podeGerenciarProdutos() && $produto->user_id === $user->id);
    }

    /** ADM exclui qualquer produto; distribuidora/vendedor só excluem os próprios. */
    public function delete(User $user, Produto $produto): bool
    {
        return $user->isAdmin()
            || ($user->podeGerenciarProdutos() && $produto->user_id === $user->id);
    }
}
