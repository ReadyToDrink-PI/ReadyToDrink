<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** Tipos aceitos no cadastro pÃºblico (valor => rÃ³tulo exibido na tela). */
    public const TIPOS = [
        'cliente' => 'Cliente',
        'distribuidora' => 'Distribuidora',
        'vendedor' => 'Vendedor',
    ];

    protected $fillable = [
        'name',
        'cpf',
        'data_nascimento',
        'tipo',
        'email',
        'password',
        'foto',
        'cep',
        'rua',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'two_factor_code',
        'two_factor_expires_at',
        'two_factor_attempts',
        'two_factor_last_sent_at',
        'two_factor_confirmed_at',
    ];

    protected $hidden = ['password', 'remember_token', 'two_factor_code'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'data_nascimento' => 'date',
            'password' => 'hashed',
            'two_factor_expires_at' => 'datetime',
            'two_factor_last_sent_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_attempts' => 'integer',
        ];
    }

    public function possuiEnderecoCompleto(): bool
    {
        return filled($this->cep)
            && filled($this->rua)
            && filled($this->numero)
            && filled($this->bairro)
            && filled($this->cidade)
            && filled($this->estado);
    }

    public function enderecoFormatado(): ?string
    {
        if (! $this->possuiEnderecoCompleto()) {
            return null;
        }

        $partes = array_filter([
            $this->rua.', '.$this->numero.($this->complemento ? ' - '.$this->complemento : ''),
            $this->bairro,
            $this->cidade.'-'.$this->estado,
            'CEP '.$this->cep,
        ]);

        return implode(', ', $partes);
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

    /** Pode criar e gerenciar produtos (prÃ³prios, exceto ADM que gerencia conforme regras do painel). */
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

    /** Produtos cadastrados por este usuÃ¡rio. */
    public function produtos(): HasMany
    {
        return $this->hasMany(Produto::class);
    }

    /** CPF com mÃ¡scara: 12345678901 -> 123.456.789-01 */
    public function getCpfFormatadoAttribute(): string
    {
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', (string) $this->cpf);
    }

    /** URL pÃºblica da foto (ou null se nÃ£o tiver). Precisa de: php artisan storage:link */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }
}
