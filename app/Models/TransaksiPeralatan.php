<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPeralatan extends Model
{
    protected $fillable = [
        'user_id',
        'peralatan_id',
        'nama_pelanggan',
        'tanggal_sewa',
        'tanggal_kembali',
        'lama_sewa',
        'jumlah',
        'harga_perhari',
        'total_biaya',
        'metode_pembayaran',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peralatan()
    {
        return $this->belongsTo(Peralatan::class);
    }
}
