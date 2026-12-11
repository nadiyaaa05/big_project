<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    protected $fillable = [
        'kode_peralatan',
        'nama_peralatan',
        'kategori',
        'harga sewa',
        'stok',
        'kondisi',
        'keterangan',
    ];
}
