<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $fillable = ['nome'];

    public function produtos(): HasMany
    {
        // A coluna na tabela produtos se chama categoria_id (padrão do Laravel)
        return $this->hasMany(Produto::class);
    }
}