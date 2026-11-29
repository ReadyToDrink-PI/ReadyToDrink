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

    /** Pode acessar o painel e cadastrar produtos? */
    public function isAdmin(): bool
    {
        return in_array($this->tipo, ['admin', 'distribuidora', 'vendedor'], true);
    }

    /** Pode comprar e avaliar? Quem gerencia a loja também compra; só o admin não. */
    public function podeComprar(): bool
    {
        return $this->tipo !== 'admin';
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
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
