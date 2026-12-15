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

    ];

    public function paketPenyewaans()
    {
        return $this->hasMany(PaketPenyewaan::class);
    }
}
