<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peralatan extends Model
{
    protected $fillable = [
        'kode_peralatan',
        'nama_peralatan',
        'harga_sewa',
        'kategori',
        'stok',
        'kondisi',
        'keterangan',
    ];

    // public function kategori(): BelongsTo
    // {
    //     return $this->belongsTo(kategori::class, 'kategori_id');
    // }
}
