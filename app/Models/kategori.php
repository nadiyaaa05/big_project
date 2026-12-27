<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $fillable = [
        'name',
        'description',
    ];

    public function peralatans(): HasMany
    {
        return $this->hasMany(Peralatan::class, 'kategori_id', 'id');
    }
}
