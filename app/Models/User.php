<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** Tipos aceitos no cadastro público (valor => rótulo exibido na tela). */
    public const TIPOS = [
        'cliente' => 'Cliente',
        'distribuidora' => 'Distribuidora',
        'vendedor' => 'Vendedor',
    ];

    protected $fillable = ['name', 'cpf', 'data_nascimento', 'tipo', 'email', 'password', 'foto'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'data_nascimento' => 'date',
            'password' => 'hashed',
        ];
    }

    /** Administrador do sistema: acesso total. */
    public function isAdmin(): bool
    {
        return $this->tipo === 'admin';
    }

    public function isCliente(): bool
    {
        return $this->tipo === 'cliente';
    }

    public function isDistribuidora(): bool
    {
        return $this->tipo === 'distribuidora';
    }

    public function isVendedor(): bool
    {
        return $this->tipo === 'vendedor';
    }

    /** Pode acessar o painel administrativo/operacional. */
    public function podeAcessarPainel(): bool
    {
        return in_array($this->tipo, ['admin', 'distribuidora', 'vendedor'], true);
    }

    /** Pode criar e gerenciar produtos (próprios, exceto ADM que gerencia conforme regras do painel). */
    public function podeGerenciarProdutos(): bool
    {
        return $this->podeAcessarPainel();
    }

    /** Pode comprar, adicionar ao carrinho e avaliar como cliente. */
    public function podeComprar(): bool
    {
        return in_array($this->tipo, ['cliente', 'vendedor', 'admin'], true);
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    /** Produtos cadastrados por este usuário. */
    public function produtos(): HasMany
    {
        return $this->hasMany(Produto::class);
    }

    /** CPF com máscara: 12345678901 -> 123.456.789-01 */
    public function getCpfFormatadoAttribute(): string
    {
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', (string) $this->cpf);
    }

    /** URL pública da foto (ou null se não tiver). Precisa de: php artisan storage:link */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }
}
