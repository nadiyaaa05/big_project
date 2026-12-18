<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPenyewaan extends Model
{
    protected $table = 'transaksi_penyewaans';

    protected $fillable = [
        'nama_pelanggan',
        'nama_paket',
        'tanggal_sewa',
        'tanggal_kembali',
        'harga_per_hari',
        'lama_sewa',
        'total_biaya',
        'status',
    ];
}
