<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = ['nome'];

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class);
    }
}