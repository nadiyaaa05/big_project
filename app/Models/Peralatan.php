<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Peralatan extends Model
{
    protected $fillable = [
        'kode_peralatan',
        'nama_peralatan',
        'kategori_id',
        'harga_sewa',
        'gambar',
        'stok',
        'kondisi',
        'keterangan',
    ];


    public function kategori(): BelongsTo
    {
        return $this->belongsTo(kategori::class, 'kategori_id', 'id');
    }
}
