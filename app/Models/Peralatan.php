<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Peralatan extends Model
{
    protected $fillable = [
        'kode_peralatan',
        'nama_peralatan',
        'harga_sewa',
        'kategori',
        'gambar',
        'stok',
        'kondisi',
        'keterangan',
    ];

    public function paketPenyewaan(): BelongsToMany
    {
        return $this->belongsToMany(
            paketPenyewaan::class,
            'paket_peralatan',
            'peralatan_id',
            'paket_penyewaan',
        )->withPivot('jumlah')->withtimestamps();
    }

    // public function kategori(): BelongsTo
    // {
    //     return $this->belongsTo(kategori::class, 'kategori_id');
    // }
}
