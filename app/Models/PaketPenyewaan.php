<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PaketPenyewaan extends Model
{
    protected $fillable = [
        'nama_paket',
        'harga',
        'lama_sewa',
        'keterangan',
    ];

    public function peralatan(): BelongsToMany
    {
        return $this->BelongsToMany(
            'paket_peralatan',
            'paket_penyewaan_id',
            'peralatan_id',
        )->withPivot('jumlah')->withTimestamps();
    }
}
