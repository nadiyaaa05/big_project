<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class kategori extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function peralatan(): HasMany
    {
        return $this->hasMany(Peralatan::class, 'kategori_id');
    }
}
