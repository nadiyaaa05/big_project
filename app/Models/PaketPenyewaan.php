<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function peralatan(): belongsTo
    {
        return $this->belongsTo(Peralatan::class, 'peralatan_id', 'id');
    }
}
