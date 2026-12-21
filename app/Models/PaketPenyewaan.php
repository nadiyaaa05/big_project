<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaketPenyewaan extends Model
{
    protected $fillable = [
        'nama_paket',
        'peralatan_id',
        'harga',
        'lama_sewa',
        'keterangan',

    ];

    protected $casts = [
        'peralatan_id' => 'array',
    ];

     public function getDaftarPeralatanAttribute()
    {
        return Peralatan::whereIn('id', $this->peralatan_id ?? [])
            ->get();
    }
    
}
